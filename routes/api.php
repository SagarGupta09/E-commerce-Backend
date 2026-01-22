<?php

// routes/api.php
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\OrderController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Product routes (public read)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Protected routes
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}/products', function ($slug) {
    $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
    return $category->products;
});

Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    // Orders
    Route::apiResource('orders', OrderController::class);
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']);

    // Product management (admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);



    });
    //Cart
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart', [CartController::class, 'add']);
        Route::put('/cart', [CartController::class, 'update']);
        Route::delete('/cart', [CartController::class, 'remove']);
        Route::delete('/cart/clear', [CartController::class, 'clear']);
        Route::post('/cart/checkout', [CartController::class, 'checkout']);
        Route::post('/checkout/stripe', [CartController::class, 'stripeCheckout']);
        Route::post('/checkout/stripe/confirm', [CartController::class, 'stripeConfirm']);

    });
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('/categories', [CategoryController::class, 'store']);
    });

});