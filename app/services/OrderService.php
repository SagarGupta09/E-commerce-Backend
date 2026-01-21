<?php

// app/Services/OrderService.php
namespace App\Services;

use App\Interfaces\OrderInterface;
use App\Interfaces\ProductInterface;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $orderRepository;
    protected $productRepository;

    public function __construct(
        OrderInterface $orderRepository,
        ProductInterface $productRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
    }

    public function getAllOrders()
    {
        return $this->orderRepository->getAllOrders();
    }

    public function getUserOrders($userId)
    {
        return $this->orderRepository->getUserOrders($userId);
    }

    public function getOrderById($orderId)
    {
        return $this->orderRepository->getOrderById($orderId);
    }

    public function createOrder($userId, array $orderData)
    {
        return DB::transaction(function () use ($userId, $orderData) {
            // Validate stock for all items
            foreach ($orderData['items'] as $item) {
                if (!$this->productRepository->checkStock($item['product_id'], $item['quantity'])) {
                    throw new \Exception("Insufficient stock for product ID: {$item['product_id']}");
                }
            }

            // Create order
            $order = $this->orderRepository->createOrder([
                'user_id' => $userId,
                'total_amount' => 0, // Will be calculated after adding items
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_address' => $orderData['shipping_address'] ?? null
            ]);

            // Create order items and update stock
            foreach ($orderData['items'] as $item) {
                $this->productRepository->updateStock($item['product_id'], $item['quantity']);
            }

            // Add items to order
            $order = $this->orderRepository->createOrderItems($order->id, $orderData['items']);

            \Log::info('Order created via service', ['order_id' => $order->id]);
            return $order;
        });
    }

    public function updateOrderStatus($orderId, $status)
    {
        return $this->orderRepository->updateOrderStatus($orderId, $status);
    }

    public function cancelOrder($orderId)
    {
        $order = $this->getOrderById($orderId);
        
        // Only allow cancellation for pending orders
        if ($order->status !== 'pending') {
            throw new \Exception('Order cannot be cancelled');
        }

        // Restore stock
        foreach ($order->items as $item) {
            $product = $this->productRepository->getProductById($item->product_id);
            $product->stock += $item->quantity;
            $product->save();
        }

        return $this->orderRepository->updateOrderStatus($orderId, 'cancelled');
    }
}