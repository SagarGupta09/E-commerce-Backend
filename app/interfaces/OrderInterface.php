<?php

namespace App\Interfaces;

interface OrderInterface
{
    public function getAllOrders();
    public function getOrderById($orderId);
    public function createOrder(array $orderDetails);
    public function updateOrderStatus($orderId, $status);
    public function deleteOrder($orderId);
    public function getUserOrders($userId);
    public function createOrderItems($orderId, array $items);
    public function getOrderWithItems($orderId);
}