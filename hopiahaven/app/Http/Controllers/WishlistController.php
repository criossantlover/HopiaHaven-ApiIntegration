<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\HopiaApiService;

class WishlistController extends Controller
{
    protected $hopiaApi;

    public function __construct(HopiaApiService $hopiaApi)
    {
        $this->hopiaApi = $hopiaApi;
    }

    /**
     * Get wishlist items
     */
    public function index()
    {
        $response = $this->hopiaApi->getWishlist();

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to fetch wishlist',
        ], $response['status']);
    }

    /**
     * Add item to wishlist
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $response = $this->hopiaApi->addToWishlist($request->product_id);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Item added to wishlist',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to add item to wishlist',
        ], $response['status']);
    }

    /**
     * Remove item from wishlist
     */
    public function destroy($id)
    {
        $response = $this->hopiaApi->removeFromWishlist($id);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from wishlist',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to remove item from wishlist',
        ], $response['status']);
    }

    /**
     * Clear wishlist
     */
    public function clear()
    {
        $response = $this->hopiaApi->clearWishlist();

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Wishlist cleared',
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to clear wishlist',
        ], $response['status']);
    }
}