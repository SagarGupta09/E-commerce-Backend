<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
   protected $productService; 
    public function __construct(ProductService $productService) {
    $this->productService=$productService;
    }

    public function get(ProductRequest $request){
        return $this->productService->get();
    }
}
