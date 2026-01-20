<?php
namespace App\Services;

use App\Interfaces\CartInterface;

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
    
}
