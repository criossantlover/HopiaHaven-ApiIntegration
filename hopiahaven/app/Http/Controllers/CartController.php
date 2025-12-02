<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\HopiaApiService;

class CartController extends Controller
{
    protected $hopiaApi;

    public function __construct(HopiaApiService $hopiaApi)
    {
        $this->hopiaApi = $hopiaApi;
    }

    /**
     * Get cart items
     */
    public function view()
    {
        $response = $this->hopiaApi->getCart();

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to fetch cart',
        ], $response['status']);
    }

    /**
     * Add item to cart
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $response = $this->hopiaApi->addToCart(
            $request->product_id,
            $request->quantity
        );

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Item added to cart',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to add item to cart',
        ], $response['status']);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        if ($request->quantity == 0) {
            return $this->destroy($id);
        }

        $response = $this->hopiaApi->updateCartItem($id, $request->quantity);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Cart updated',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to update cart',
        ], $response['status']);
    }

    /**
     * Remove item from cart
     */
    public function destroy($id)
    {
        $response = $this->hopiaApi->removeFromCart($id);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to remove item from cart',
        ], $response['status']);
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        $response = $this->hopiaApi->clearCart();

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Cart cleared',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to clear cart',
        ], $response['status']);
    }
}