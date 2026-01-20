<?php
namespace App\Repositories;

use App\Interfaces\CartInterface;
use App\Models\CartItem;

class CartRepository implements CartInterface
{
    public function addToCart($userId, $productId, $quantity)
    {
        $cartItem = CartItem::firstOrNew([
            'user_id' => $userId,
            'product_id' => $productId
        ]);

        $cartItem->quantity = ($cartItem->exists ? $cartItem->quantity : 0) + $quantity;
        $cartItem->save();

        return $cartItem->load('product');
    }

    public function removeFromCart($userId, $productId)
    {
        return CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete();
    }

    public function updateQuantity($userId, $productId, $quantity)
    {
        $cartItem = CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->firstOrFail();

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return $cartItem->load('product');
    }

    public function getCartItems($userId)
    {
        return CartItem::where('user_id', $userId)->with('product')->get();
    }

    public function clearCart($userId)
    {
        return CartItem::where('user_id', $userId)->delete();
    }
    public function getCartByUser($userId)
{
    return CartItem::where('user_id', $userId)->get()->toArray();
}
}
