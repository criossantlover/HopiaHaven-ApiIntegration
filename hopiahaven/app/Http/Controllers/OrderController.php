<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\HopiaApiService;

class OrderController extends Controller
{
    protected $hopiaApi;

    public function __construct(HopiaApiService $hopiaApi)
    {
        $this->hopiaApi = $hopiaApi;
    }

    /**
     * Get user orders
     */
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);

        $response = $this->hopiaApi->getOrders($page, $perPage);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to fetch orders',
        ], $response['status']);
    }

    /**
     * Get single order
     */
    public function show($id)
    {
        $response = $this->hopiaApi->getOrder($id);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Order not found',
        ], $response['status']);
    }

    /**
     * Create new order
     */
    public function place(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
            'total' => 'required|numeric',
            'delivery_address' => 'required|string',
            'payment_method' => 'required|string|in:cash,card,gcash,maya',
            'notes' => 'nullable|string',
        ]);

        $response = $this->hopiaApi->createOrder([
            'items' => $request->items,
            'total' => $request->total,
            'delivery_address' => $request->delivery_address,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
        ]);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to place order',
        ], $response['status']);
    }

    /**
     * Cancel order
     */
    public function cancel($id)
    {
        $response = $this->hopiaApi->cancelOrder($id);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Order cancelled',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to cancel order',
        ], $response['status']);
    }
}