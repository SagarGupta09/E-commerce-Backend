<?php
namespace App\Repositories;

use App\Interfaces\ProductInterface;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductRepository implements ProductInterface
{
    protected $model;

    public function __construct(Product $product)
    {
        $this->model = $product;
    }

    public function getAllProducts()
    {
        return $this->model->all();
    }

    public function getProductById($productId)
    {
        return $this->model->findOrFail($productId);
    }

    public function createProduct(array $productDetails)
    {
        // Handle image upload
        if (isset($productDetails['image']) && $productDetails['image'] instanceof \Illuminate\Http\UploadedFile && $productDetails['image']->isValid()) {
            $path = $productDetails['image']->store('products', 'public');
            $productDetails['image'] = $path;
        }

        if (isset($productDetails['category_name']) && !empty($productDetails['category_name'])) {
            $category = \App\Models\Category::firstOrCreate(
                ['name' => $productDetails['category_name']],
                ['slug' => \Illuminate\Support\Str::slug($productDetails['category_name'])]
            );
            $productDetails['category_id'] = $category->id;
        }

        return $this->model->create($productDetails);
    }

    public function updateProduct($productId, array $productDetails)
    {
        $product = $this->getProductById($productId);

        if (isset($productDetails['image']) && $productDetails['image'] instanceof \Illuminate\Http\UploadedFile && $productDetails['image']->isValid()) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $path = $productDetails['image']->store('products', 'public');
            $productDetails['image'] = $path;
        }

        if (isset($productDetails['category_name']) && !empty($productDetails['category_name'])) {
            $category = \App\Models\Category::firstOrCreate(
                ['name' => $productDetails['category_name']],
                ['slug' => \Illuminate\Support\Str::slug($productDetails['category_name'])]
            );
            $productDetails['category_id'] = $category->id;
        }

        $product->update($productDetails);
        return $product;
    }

    public function deleteProduct($productId)
    {
        $product = $this->getProductById($productId);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        return $product->delete();
    }

    public function searchProducts($keyword)
    {
        return $this->model->where('name', 'like', "%{$keyword}%")
            ->orWhere('description', 'like', "%{$keyword}%")
            ->get();
    }

    public function getActiveProducts()
    {
        return $this->model->where('is_active', true)->get();
    }

    public function updateStock($productId, $quantity)
    {
        $product = $this->getProductById($productId);
        $product->stock -= $quantity;
        $product->save();
        return $product;
    }

    public function checkStock($productId, $quantity): bool
    {
        $product = $this->getProductById($productId);
        return $product && $product->stock >= $quantity;
    }
}
