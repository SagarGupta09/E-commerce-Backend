<?php

namespace App\repositories;

use App\Models\Product;
use App\interfaces\ProductInterface;

class ProductRepository implements ProductInterface
{
    /**
     * Create a new class instance.
     */
    protected $model;
    public function __construct(Product $product)
    {
        $this->model = $product;
    }
    public function getAll()
    {
        return $this->model->get();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }
    public function create(array $data)
    {

    }
    public function update(array $data)
    {

    }
    public function delete($id)
    {

    }
}
