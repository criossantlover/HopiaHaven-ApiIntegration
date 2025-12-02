@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white py-16 md:py-24">
    <div class="container mx-auto px-4 text-center">
        <h1 class="brand-font text-5xl md:text-7xl mb-6">Authentic Bansalan Hopia</h1>
        <p class="text-xl md:text-2xl mb-10 max-w-3xl mx-auto">Experience the taste of Davao del Sur tradition with our freshly baked hopia pastries. Made with love and the finest local ingredients from Rose Street, Bansalan.</p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
            <a href="{{ route('products') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-full text-lg transition duration-300 transform hover:scale-105">
                <i class="fas fa-utensils mr-2"></i>Explore Our Products
            </a>
            <a href="{{ route('about') }}" class="bg-transparent border-2 border-white hover:bg-white hover:text-amber-800 text-white font-bold py-3 px-8 rounded-full text-lg transition duration-300">
                <i class="fas fa-map-marker-alt mr-2"></i>Visit Our Bansalan Store
            </a>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container mx-auto p-6">
    <!-- Featured Products -->
    <section id="products" class="py-12">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Fresh from Bansalan</h2>
            <p class="text-gray-600 text-lg max-w-3xl mx-auto">Each hopia is crafted with care in our Rose Street bakery, using traditional recipes passed down through generations of Davaoño bakers.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-cookie-bite text-amber-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Ube Hopia</h3>
                <p class="text-gray-600 mb-4">Traditional purple yam filling</p>
                <span class="text-amber-600 font-medium block mb-2">₱35.00</span>
                <a href="{{ route('products') }}" class="text-amber-600 hover:text-amber-800 font-medium">View Details →</a>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-seedling text-amber-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Mongo Hopia</h3>
                <p class="text-gray-600 mb-4">Sweet mung bean filling</p>
                <span class="text-amber-600 font-medium block mb-2">₱32.00</span>
                <a href="{{ route('products') }}" class="text-amber-600 hover:text-amber-800 font-medium">View Details →</a>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-cheese text-amber-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Cheese Hopia</h3>
                <p class="text-gray-600 mb-4">Creamy cheese filling</p>
                <span class="text-amber-600 font-medium block mb-2">₱37.00</span>
                <a href="{{ route('products') }}" class="text-amber-600 hover:text-amber-800 font-medium">View Details →</a>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="py-12 bg-white rounded-2xl shadow-lg p-8 mb-12">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Why Choose HopiaHaven Bansalan?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="bg-amber-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Local Ingredients</h3>
                <p class="text-gray-600">We source fresh ingredients from Bansalan and Davao del Sur farms.</p>
            </div>
            <div class="text-center">
                <div class="bg-amber-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Made with Love</h3>
                <p class="text-gray-600">Handcrafted following traditional Davaoño recipes perfected over decades.</p>
            </div>
            <div class="text-center">
                <div class="bg-amber-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shipping-fast text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Davao-wide Delivery</h3>
                <p class="text-gray-600">Fresh hopia delivered throughout Davao Region.</p>
            </div>
        </div>
    </section>
    
    <!-- Location Section -->
    <section class="py-12 bg-gradient-to-r from-amber-100 to-orange-100 rounded-2xl p-8 mb-12">
        <div class="text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Visit Our Bakery</h2>
            <p class="text-gray-600 text-lg mb-6">Come visit us at our flagship store in Bansalan</p>
            <div class="max-w-2xl mx-auto bg-white rounded-xl p-6 shadow-lg">
                <div class="flex items-center justify-center mb-4">
                    <i class="fas fa-map-marker-alt text-amber-600 text-2xl mr-3"></i>
                    <h3 class="text-xl font-bold text-gray-800">Rose Street, Bansalan, Davao del Sur</h3>
                </div>
                <p class="text-gray-600 mb-4"><i class="fas fa-clock text-amber-500 mr-2"></i> Open Daily: 7:00 AM - 8:00 PM</p>
                <p class="text-gray-600"><i class="fas fa-phone text-amber-500 mr-2"></i> Call: 0912 345 6789</p>
                <a href="{{ route('contact') }}" class="inline-block mt-6 bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                    Get Directions
                </a>
            </div>
        </div>
    </section>
</div>
@endsection