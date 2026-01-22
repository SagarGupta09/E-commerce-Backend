<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;
use App\Services\OrderService;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Order;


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
   public function stripeCheckout(Request $request)
{
    $user = auth()->user();

    $cartTotal = $this->cartService->getCartTotal($user->id);

    if ($cartTotal <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Cart is empty'
        ], 400);
    }

    Stripe::setApiKey(config('services.stripe.secret'));

    $paymentIntent = PaymentIntent::create([
        'amount' => (int) round($cartTotal * 100), // INR → paise
        'currency' => 'inr',
        'metadata' => [
            'user_id' => $user->id
        ],
    ]);

    return response()->json([
        'success' => true,
        'client_secret' => $paymentIntent->client_secret
    ]);
}

public function stripeConfirm(Request $request)
{
    $request->validate([
        'payment_intent_id' => 'required|string',
        'shipping_address' => 'required|string',
    ]);

    $user = auth()->user(); // ✅ defined

    $cartItems = $this->cartService->getCartItems($user->id);

    if ($cartItems->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'Cart is empty'
        ], 400);
    }

    $totalAmount = $this->cartService->getCartTotal($user->id);

    $order = Order::create([
        'user_id' => $user->id,
        'payment_method' => 'stripe',
        'payment_status' => 'paid',
        'stripe_payment_id' => $request->payment_intent_id,
        'total_amount' => $totalAmount,
        'shipping_address' => $request->shipping_address,
        'status' => 'confirmed',
    ]);

    foreach ($cartItems as $item) {
        $order->items()->create([
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'price' => $item->product->price,
        ]);
    }

    $this->cartService->clearCart($user->id);

    return response()->json([
        'success' => true,
        'message' => 'Payment successful, order placed',
        'order' => $order
    ]);

// Clear cart
    $user->cartItems()->delete();

    return response()->json([
        'message' => 'Payment successful, order placed'
    ]);
    
}
}


    

