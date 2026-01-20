<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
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
    
}

