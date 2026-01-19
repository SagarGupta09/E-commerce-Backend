<?php
// app/Http/Controllers/API/OrderController.php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            if ($user->hasRole('admin')) {
                // Admin can see all orders
                $orders = $this->orderService->getAllOrders();
            } else {
                // Regular users can only see their own orders
                $orders = $this->orderService->getUserOrders($user->id);
            }
            
            return response()->json([
                'success' => true,
                'data' => $orders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(OrderRequest $request): JsonResponse
    {
        try {
            $user = $request->user();
            $orderData = $request->validated();
            
            $order = $this->orderService->createOrder($user->id, $orderData);
            
            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => $order
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function show($id, Request $request): JsonResponse
    {
        try {
            $order = $this->orderService->getOrderById($id);
            $user = $request->user();
            
            // Check if user is authorized to view this order
            if (!$user->hasRole('admin') && $order->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view this order'
                ], 403);
            }
            
            return response()->json([
                'success' => true,
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function updateStatus($id, Request $request): JsonResponse
    {
        try {
            // Only admin can update order status
            if (!$request->user()->hasRole('admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }
            
            $request->validate([
                'status' => 'required|in:pending,processing,completed,cancelled'
            ]);
            
            $order = $this->orderService->updateOrderStatus($id, $request->status);
            
            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function cancel($id, Request $request): JsonResponse
    {
        try {
            $order = $this->orderService->getOrderById($id);
            $user = $request->user();
            
            // Check if user is authorized to cancel this order
            if (!$user->hasRole('admin') && $order->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to cancel this order'
                ], 403);
            }
            
            $this->orderService->cancelOrder($id);
            
            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}