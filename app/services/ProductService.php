<?php
// app/Services/ProductService.php
namespace App\Services;

use App\Interfaces\ProductInterface;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAllProducts()
    {
        return $this->productRepository->getAllProducts();
    }

    public function getActiveProducts()
    {
        return $this->productRepository->getActiveProducts();
    }

    public function getProductById($productId)
    {
        return $this->productRepository->getProductById($productId);
    }

    public function createProduct(array $productDetails)
    {
        return $this->productRepository->createProduct($productDetails);
    }

    public function updateProduct($productId, array $productDetails)
    {
        return $this->productRepository->updateProduct($productId, $productDetails);
    }

    public function deleteProduct($productId)
    {
        return $this->productRepository->deleteProduct($productId);
    }

    public function searchProducts($keyword)
    {
        return $this->productRepository->searchProducts($keyword);
    }

    public function updateStock($productId, $quantity)
    {
        return $this->productRepository->updateStock($productId, $quantity);
    }

    public function checkStock($productId, $quantity)
    {
        $product = $this->getProductById($productId);
        return $product->stock >= $quantity;
    }
}