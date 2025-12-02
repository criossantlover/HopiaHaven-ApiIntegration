<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopPageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function products()
    {
        return view('products');
    }

    public function wishlist()
    {
        return view('wishlist');
    }

    public function contact()
    {
        return view('contact');
    }

    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        return view('checkout');
    }

    public function orders()
    {
        return view('orders');
    }
}