<?php
namespace App\Providers;

use App\Interfaces\CartInterface;
use App\Repositories\CartRepository;
use App\Services\CartService;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\ProductInterface;
use App\Interfaces\OrderInterface;
use App\Repositories\ProductRepository;
use App\Repositories\OrderRepository;
use App\Services\ProductService;
use App\Services\OrderService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(ProductInterface::class, ProductRepository::class);
        $this->app->bind(OrderInterface::class, OrderRepository::class);
        $this->app->bind(CartInterface::class, CartRepository::class);

        // Service bindings
        $this->app->bind(ProductService::class, function ($app) {
            return new ProductService($app->make(ProductInterface::class));
        });

        $this->app->bind(OrderService::class, function ($app) {
            return new OrderService(
                $app->make(OrderInterface::class),
                $app->make(ProductInterface::class)
            );

        });
        $this->app->bind(CartService::class, function ($app) {
            return new CartService($app->make(CartInterface::class));
        });

    }

    public function boot(): void
    {
        //
    }
}