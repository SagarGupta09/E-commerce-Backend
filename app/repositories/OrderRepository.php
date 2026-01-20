<?php
// app/Repositories/OrderRepository.php
namespace App\Repositories;

use App\Interfaces\OrderInterface;
use App\Interfaces\OrderRepositoryInterface;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderRepository implements OrderInterface
{
    public function getAllOrders()
    {
        return Order::with(['user', 'items.product'])->latest()->get();
    }

    public function getOrderById($orderId)
    {
        return Order::with(['user', 'items.product'])->findOrFail($orderId);
    }

    public function createOrder(array $orderDetails)
    {
        return DB::transaction(function () use ($orderDetails) {
            // Create order
            $order = Order::create($orderDetails);
            
            return $order;
        });
    }

    public function updateOrderStatus($orderId, $status)
    {
        $order = $this->getOrderById($orderId);
        $order->status = $status;
        $order->save();
        return $order;
    }

    public function deleteOrder($orderId)
    {
        $order = $this->getOrderById($orderId);
        return $order->delete();
    }

    public function getUserOrders($userId)
    {
        return Order::where('user_id', $userId)
            ->with('items.product')
            ->latest()
            ->get();
    }

    public function createOrderItems($orderId, array $items)
{
    $order = $this->getOrderById($orderId);

    $totalAmount = 0; // Initialize total

    foreach ($items as $item) {
        $product = Product::findOrFail($item['product_id']);

        $subtotal = $product->price * $item['quantity'];
        $totalAmount += $subtotal;

        $orderItem = new OrderItem([
            'product_id' => $product->id,
            'quantity'   => $item['quantity'],
            'price'      => $product->price,
            'subtotal'   => $subtotal
        ]);

        $order->items()->save($orderItem);
    }

    // ✅ Use local variable, not relationship
    $order->total_amount = $totalAmount;
    $order->save();

    return $order->load('items.product', 'user');
}

    

    public function getOrderWithItems($orderId)
    {
        return Order::with(['items.product', 'user'])->findOrFail($orderId);
    }
}