<?php
namespace App\Interfaces;

interface CartInterface
{
    public function addToCart($userId, $productId, $quantity);
    public function removeFromCart($userId, $productId);
    public function updateQuantity($userId, $productId, $quantity);
    public function getCartItems($userId);
    public function clearCart($userId);
}
