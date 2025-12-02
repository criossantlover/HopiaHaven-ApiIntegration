<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\HopiaApiService;

class ProductController extends Controller
{
    protected $hopiaApi;

    public function __construct(HopiaApiService $hopiaApi)
    {
        $this->hopiaApi = $hopiaApi;
    }

    /**
     * Get all products
     */
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $category = $request->get('category');
        $search = $request->get('search');

        if ($search) {
            $response = $this->hopiaApi->searchProducts($search, $page, $perPage);
        } else {
            $response = $this->hopiaApi->getProducts($page, $perPage, $category);
        }

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Failed to fetch products',
        ], $response['status']);
    }

    /**
     * Get single product
     */
    public function show($id)
    {
        $response = $this->hopiaApi->getProduct($id);

        if ($response['success']) {
            return response()->json([
                'success' => true,
                'data' => $response['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['errors']['message'] ?? 'Product not found',
        ], $response['status']);
    }

    /**
     * Get product categories
     */
    public function categories()
    {
        // This endpoint might not exist in the API, so we'll provide a fallback
        $categories = [
            'ube' => 'Ube Hopia',
            'mongo' => 'Mongo Hopia',
            'cheese' => 'Cheese Hopia',
            'durian' => 'Durian Hopia',
            'special' => 'Special Hopia',
        ];

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }
}