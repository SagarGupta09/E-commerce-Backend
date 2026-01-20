<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;
use App\Services\OrderService;

class CartController extends Controller
{
    protected $cartService;
    protected $orderService;

    public function __construct(CartService $cartService, OrderService $orderService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $items = $this->cartService->getCartItems($request->user()->id);
        return response()->json(['success' => true, 'data' => $items]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = $this->cartService->addToCart(
            $request->user()->id,
            $request->product_id,
            $request->quantity
        );

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = $this->cartService->updateQuantity(
            $request->user()->id,
            $request->product_id,
            $request->quantity
        );

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $this->cartService->removeFromCart($request->user()->id, $request->product_id);

        return response()->json(['success' => true, 'message' => 'Item removed']);
    }

    public function clear(Request $request)
    {
        $this->cartService->clearCart($request->user()->id);
        return response()->json(['success' => true, 'message' => 'Cart cleared']);
    }
    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string'
        ]);

        $user = $request->user();

        try {
            $order = $this->cartService->checkoutCart(
                $user->id,
                $request->shipping_address,
                $this->orderService
            );

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'data' => $order
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

}

