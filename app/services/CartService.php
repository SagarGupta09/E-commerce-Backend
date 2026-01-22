<?php
namespace App\Services;

use App\Interfaces\CartInterface;
use App\Services\OrderService;

class CartService
{
    protected $cartRepo;

    public function __construct(CartInterface $cartRepo)
    {
        $this->cartRepo = $cartRepo;
    }

    public function addToCart($userId, $productId, $quantity)
    {
        return $this->cartRepo->addToCart($userId, $productId, $quantity);
    }

    public function removeFromCart($userId, $productId)
    {
        return $this->cartRepo->removeFromCart($userId, $productId);
    }

    public function updateQuantity($userId, $productId, $quantity)
    {
        return $this->cartRepo->updateQuantity($userId, $productId, $quantity);
    }

    public function getCartItems($userId)
    {
        return $this->cartRepo->getCartItems($userId);
    }

    public function clearCart($userId)
    {
        return $this->cartRepo->clearCart($userId);
    }
    
    public function checkoutCart($userId, $shippingAddress, $orderService)
{
    $cartItems = $this->getCartItems($userId);

    if ($cartItems->isEmpty()) {
        throw new \Exception("Cart is empty");
    }

    // Prepare order data
    $orderData = [
        'items' => $cartItems->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ];
        })->toArray(),
        'shipping_address' => $shippingAddress,
    ];

    // Create order using OrderService
    $order = $orderService->createOrder($userId, $orderData);

    // Clear cart after order is created
    $this->clearCart($userId);

    return $order;
}
public function getCartTotal($userId)
{
    $cartItems = $this->cartRepo->getCartItems($userId);

    return $cartItems->sum(function ($item) {
        return $item->product->price * $item->quantity;
    });
}



}
