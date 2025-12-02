<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HopiaApiService
{
    protected $baseUrl;
    protected $token;

    public function __construct()
    {
        $this->baseUrl = config('services.hopia_api.base_url', 'https://hopiaapi.online/api');
        $this->token = session('hopia_api_token');
    }

    /**
     * Set authentication token
     */
    public function setToken($token)
    {
        $this->token = $token;
        session(['hopia_api_token' => $token]);
    }

    /**
     * Clear authentication token
     */
    public function clearToken()
    {
        $this->token = null;
        session()->forget('hopia_api_token');
    }

    /**
     * Make API request
     */
    protected function request($method, $endpoint, $data = [], $headers = [])
    {
        $url = $this->baseUrl . $endpoint;
        
        $defaultHeaders = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if ($this->token) {
            $defaultHeaders['Authorization'] = 'Bearer ' . $this->token;
        }

        $headers = array_merge($defaultHeaders, $headers);

        try {
            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->{$method}($url, $data);

            Log::info('HopiaAPI Request', [
                'method' => $method,
                'url' => $url,
                'data' => $data,
                'response_status' => $response->status(),
                'response_body' => $response->json(),
            ]);

            return [
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json(),
                'errors' => $response->failed() ? $response->json() : null,
            ];
        } catch (\Exception $e) {
            Log::error('HopiaAPI Request Failed', [
                'method' => $method,
                'url' => $url,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 500,
                'data' => null,
                'errors' => ['message' => 'API request failed: ' . $e->getMessage()],
            ];
        }
    }

    /**
     * Authentication endpoints
     */
    public function login($email, $password)
    {
        return $this->request('post', '/login', [
            'email' => $email,
            'password' => $password,
        ]);
    }

    public function register($data)
    {
        return $this->request('post', '/register', $data);
    }

    public function logout()
    {
        $response = $this->request('post', '/logout');
        $this->clearToken();
        return $response;
    }

    /**
     * User endpoints
     */
    public function getUserProfile()
    {
        return $this->request('get', '/user');
    }

    public function updateUserProfile($data)
    {
        return $this->request('put', '/user', $data);
    }

    /**
     * Product endpoints
     */
    public function getProducts($page = 1, $perPage = 20, $category = null)
    {
        $query = http_build_query([
            'page' => $page,
            'per_page' => $perPage,
            'category' => $category,
        ]);

        return $this->request('get', "/products?{$query}");
    }

    public function getProduct($id)
    {
        return $this->request('get', "/products/{$id}");
    }

    public function searchProducts($query, $page = 1, $perPage = 20)
    {
        $params = http_build_query([
            'q' => $query,
            'page' => $page,
            'per_page' => $perPage,
        ]);

        return $this->request('get', "/products/search?{$params}");
    }

    /**
     * Cart endpoints
     */
    public function getCart()
    {
        return $this->request('get', '/cart');
    }

    public function addToCart($productId, $quantity = 1)
    {
        return $this->request('post', '/cart/add', [
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }

    public function updateCartItem($cartItemId, $quantity)
    {
        return $this->request('put', "/cart/{$cartItemId}", [
            'quantity' => $quantity,
        ]);
    }

    public function removeFromCart($cartItemId)
    {
        return $this->request('delete', "/cart/{$cartItemId}");
    }

    public function clearCart()
    {
        return $this->request('delete', '/cart/clear');
    }

    /**
     * Wishlist endpoints
     */
    public function getWishlist()
    {
        return $this->request('get', '/wishlist');
    }

    public function addToWishlist($productId)
    {
        return $this->request('post', '/wishlist', [
            'product_id' => $productId,
        ]);
    }

    public function removeFromWishlist($wishlistItemId)
    {
        return $this->request('delete', "/wishlist/{$wishlistItemId}");
    }

    public function clearWishlist()
    {
        return $this->request('delete', '/wishlist/clear');
    }

    /**
     * Order endpoints
     */
    public function getOrders($page = 1, $perPage = 20)
    {
        $query = http_build_query([
            'page' => $page,
            'per_page' => $perPage,
        ]);

        return $this->request('get', "/orders?{$query}");
    }

    public function getOrder($orderId)
    {
        return $this->request('get', "/orders/{$orderId}");
    }

    public function createOrder($data)
    {
        return $this->request('post', '/order', $data);
    }

    public function cancelOrder($orderId)
    {
        return $this->request('post', "/orders/{$orderId}/cancel");
    }

    /**
     * Checkout endpoints
     */
    public function getShippingMethods()
    {
        return $this->request('get', '/shipping/methods');
    }

    public function getPaymentMethods()
    {
        return $this->request('get', '/payment/methods');
    }

    public function calculateShipping($address)
    {
        return $this->request('post', '/shipping/calculate', $address);
    }
}