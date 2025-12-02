@extends('layouts.app')

@section('content')
<!-- About Header -->
<div class="bg-gradient-to-r from-amber-600 to-orange-600 py-12 text-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Story</h1>
        <p class="text-xl">Discover the passion behind HopiaHaven</p>
    </div>
</div>

<!-- About Content -->
<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- Mission & Vision -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white p-8 rounded-xl shadow-lg">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-bullseye text-amber-600 text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Our Mission</h2>
                <p class="text-gray-600">To bring the authentic taste of traditional Filipino hopia to every household in Bansalan and beyond, using time-honored recipes and the freshest local ingredients while maintaining affordable prices for our community.</p>
            </div>
            
            <div class="bg-white p-8 rounded-xl shadow-lg">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-eye text-amber-600 text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Our Vision</h2>
                <p class="text-gray-600">To become Davao del Sur's most trusted and loved hopia brand, preserving Filipino culinary heritage while innovating for modern tastes and sharing Bansalan's flavors with the world.</p>
            </div>
        </div>
        
        <!-- History Section -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Our Bansalan Journey</h2>
            
            <div class="space-y-8">
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">2005</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Humble Beginnings in Bansalan</h3>
                        <p class="text-gray-600">Started as a small home-based bakery on Rose Street, Bansalan, selling hopia to neighbors and local markets in Davao del Sur.</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">2010</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">First Store Opening</h3>
                        <p class="text-gray-600">Opened our first physical store on Rose Street, Bansalan, expanding our reach to more customers across Davao del Sur.</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">2018</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Online Expansion</h3>
                        <p class="text-gray-600">Launched our online store, allowing us to serve customers beyond Bansalan throughout Mindanao and the Philippines.</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">2023</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">HopiaHaven Today</h3>
                        <p class="text-gray-600">Now serving thousands of happy customers from our Rose Street bakery in Bansalan, with deliveries throughout Davao Region.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Team Section -->
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Meet Our Bansalan Team</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-32 h-32 bg-amber-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user-chef text-amber-600 text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-1">Juan Dela Cruz</h3>
                    <p class="text-amber-600 font-medium mb-2">Head Baker & Founder</p>
                    <p class="text-gray-600">Born and raised in Bansalan, with 15+ years of experience in traditional Filipino pastry making.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-32 h-32 bg-amber-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user-tie text-amber-600 text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-1">Maria Santos</h3>
                    <p class="text-amber-600 font-medium mb-2">Quality Control Manager</p>
                    <p class="text-gray-600">Ensures every hopia meets our strict quality standards. A proud Bansaleña.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-32 h-32 bg-amber-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user-graduate text-amber-600 text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-1">Carlos Reyes</h3>
                    <p class="text-amber-600 font-medium mb-2">Recipe Developer</p>
                    <p class="text-gray-600">Creates new hopia flavors while preserving traditional Davaoño methods.</p>
                </div>
            </div>
        </div>
        
        <!-- Local Pride Section -->
        <div class="bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl p-8 text-white text-center">
            <h2 class="text-3xl font-bold mb-6">Proudly Bansaleño!</h2>
            <p class="text-xl mb-6">We source our ingredients from local farmers in Davao del Sur</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <i class="fas fa-tractor text-2xl mb-3"></i>
                    <p>Fresh ingredients from Bansalan farms</p>
                </div>
                <div>
                    <i class="fas fa-hands-helping text-2xl mb-3"></i>
                    <p>Supporting local Davao del Sur community</p>
                </div>
                <div>
                    <i class="fas fa-award text-2xl mb-3"></i>
                    <p>Award-winning Bansalan quality</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection