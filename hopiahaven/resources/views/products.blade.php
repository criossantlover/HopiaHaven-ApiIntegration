@extends('layouts.app')

@section('content')

<!-- Products Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-500 py-12 text-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Bansalan Hopia Collection</h1>
        <p class="text-xl">Delicious traditional Filipino pastries made fresh daily in Rose Street, Bansalan</p>
    </div>
</div>

<!-- Products Section -->
<div class="container mx-auto px-4 py-12">

    <!-- Info Bar -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 p-6 bg-amber-50 rounded-2xl gap-4">
        <p class="text-gray-700 text-lg">
            <span class="font-bold">6</span> delicious hopia varieties baked in Bansalan
        </p>
        <div class="flex gap-2 flex-wrap">
            <button class="px-4 py-2 bg-amber-500 text-white rounded-lg font-medium">
                All Products
            </button>
            <button class="px-4 py-2 bg-white border border-amber-300 text-gray-700 rounded-lg font-medium hover:bg-amber-50">
                Sweet Flavors
            </button>
            <button class="px-4 py-2 bg-white border border-amber-300 text-gray-700 rounded-lg font-medium hover:bg-amber-50">
                Savory Flavors
            </button>
            <button class="px-4 py-2 bg-white border border-amber-300 text-gray-700 rounded-lg font-medium hover:bg-amber-50">
                Bestsellers
            </button>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">

        @php
            // Static product data for frontend development
            $staticProducts = [
                [
                    'id' => 1,
                    'name' => 'Classic Ube Hopia',
                    'price' => 35.00,
                    'description' => 'Traditional purple yam filling with buttery pastry crust. A Filipino favorite! Made with local Bansalan ube.',
                    'category' => 'sweet',
                    'image' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80'
                ],
                [
                    'id' => 2,
                    'name' => 'Mongo Hopia',
                    'price' => 32.00,
                    'description' => 'Sweet mung bean filling, a classic Filipino favorite for generations. Made with beans from Davao del Sur.',
                    'category' => 'sweet',
                    'image' => 'https://images.unsplash.com/photo-1599566150163-29194dcaad36?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80'
                ],
                [
                    'id' => 3,
                    'name' => 'Pork Hopia',
                    'price' => 38.00,
                    'description' => 'Savory pork-filled pastry with aromatic spices and herbs. Featuring pork from Bansalan markets.',
                    'category' => 'savory',
                    'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1480&q=80'
                ],
                [
                    'id' => 4,
                    'name' => 'Buko Pandan Hopia',
                    'price' => 36.00,
                    'description' => 'Young coconut with fragrant pandan leaves. Refreshing and tropical! Made with fresh Davao coconuts.',
                    'category' => 'sweet',
                    'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1365&q=80'
                ],
                [
                    'id' => 5,
                    'name' => 'Cheese Hopia',
                    'price' => 37.00,
                    'description' => 'Creamy cheese filling with flaky, golden brown pastry. A savory delight from Bansalan.',
                    'category' => 'savory',
                    'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1398&q=80'
                ],
                [
                    'id' => 6,
                    'name' => 'Durian Chocolate Hopia',
                    'price' => 42.00,
                    'description' => 'A Davao special! Rich chocolate with durian filling. Perfect for durian lovers!',
                    'category' => 'special',
                    'image' => 'https://images.unsplash.com/photo-1541783245831-57d6fb0926d3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80'
                ]
            ];
        @endphp

        @foreach($staticProducts as $product)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-amber-100 transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">
            
            <!-- Product Image -->
            <div class="h-56 bg-gradient-to-br from-amber-100 to-orange-100 relative overflow-hidden">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" 
                     class="w-full h-full object-cover hover:scale-110 transition duration-500">
                <span class="absolute top-4 left-4 bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                    @if($product['category'] == 'special')
                    <i class="fas fa-star mr-1"></i> Davao Special
                    @else
                    {{ ucfirst($product['category']) }}
                    @endif
                </span>
                @if($product['category'] == 'special')
                <span class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                    <i class="fas fa-crown mr-1"></i> Bestseller
                </span>
                @endif
            </div>

            <!-- Product Info -->
            <div class="p-6">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">{{ $product['name'] }}</h3>
                        <div class="flex items-center mt-1">
                            <span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded-full mr-2">
                                @if($product['category'] == 'special')
                                Davao Special
                                @else
                                {{ $product['category'] == 'sweet' ? 'Sweet Flavor' : 'Savory Flavor' }}
                                @endif
                            </span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">
                                <i class="fas fa-leaf mr-1"></i> Local Ingredients
                            </span>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-amber-600">
                        ₱{{ number_format($product['price'], 2) }}
                    </span>
                </div>

                <p class="text-gray-600 mb-6">{{ $product['description'] }}</p>

                <!-- Static Info -->
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm text-gray-700">
                        <i class="fas fa-star text-yellow-400 mr-2"></i>
                        <span>4.8 (120+ Bansalan reviews)</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-700">
                        <i class="fas fa-weight text-amber-500 mr-2"></i>
                        <span>Approx. 50g per piece</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-700">
                        <i class="fas fa-map-marker-alt text-amber-500 mr-2"></i>
                        <span>Baked in Bansalan, Davao del Sur</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-lg transition duration-300 flex items-center justify-center">
                        <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                    </button>
                    <button class="px-4 bg-amber-100 hover:bg-amber-200 text-amber-700 font-bold py-3 rounded-lg transition duration-300">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </div>
        </div>
        @endforeach

    </div>

    <!-- Delivery Info -->
    <div class="bg-gradient-to-r from-green-100 to-amber-100 rounded-2xl p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 text-center">🛵 Davao Region Delivery</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div>
                <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-shipping-fast text-white"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-1">Bansalan Area</h3>
                <p class="text-gray-600 text-sm">Free delivery within Bansalan proper</p>
            </div>
            <div>
                <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-truck text-white"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-1">Davao del Sur</h3>
                <p class="text-gray-600 text-sm">Delivery to Digos, Matanao, Magsaysay</p>
            </div>
            <div>
                <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-box text-white"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-1">Davao Region</h3>
                <p class="text-gray-600 text-sm">Shipping to Davao City, Tagum, Panabo</p>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gradient-to-r from-amber-100 to-orange-100 rounded-2xl p-8 text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Visit Our Bansalan Bakery</h2>
        <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
            Perfect for school events, birthdays, and gatherings in Davao del Sur. Contact us for special pricing and bulk orders.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('contact') }}"
               class="bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300 flex items-center justify-center">
                <i class="fas fa-phone mr-2"></i> Contact Our Bansalan Store
            </a>
            <a href="{{ route('home') }}"
               class="bg-white border-2 border-amber-500 text-amber-600 hover:bg-amber-50 font-bold py-3 px-8 rounded-lg transition duration-300 flex items-center justify-center">
                <i class="fas fa-home mr-2"></i> Return to Home
            </a>
        </div>
    </div>
</div>

@endsection