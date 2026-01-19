<?php
// app/Interfaces/ProductRepositoryInterface.php
namespace App\Interfaces;

interface ProductInterface
{
    public function getAllProducts();
    public function getProductById($productId);
    public function createProduct(array $productDetails);
    public function updateProduct($productId, array $productDetails);
    public function deleteProduct($productId);
    public function searchProducts($keyword);
    public function getActiveProducts();
    public function updateStock($productId, $quantity);

    public function checkStock($productId, $quantity): bool;
   
}

