<?php

namespace App\services;

use App\interfaces\ProductInterface;

class ProductService
{
    /**
     * Create a new class instance.
     */
protected $productRepo;
    public function __construct(ProductInterface $productRepo)
    {
        $this->productRepo=$productRepo;
    }

    public function get(){
        return $this->productRepo->getAll();
    }
}
