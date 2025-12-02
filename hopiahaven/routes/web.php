<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopPageController;


Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', [ShopPageController::class, 'home'])->name('home');
Route::get('/about', [ShopPageController::class, 'about'])->name('about');
Route::get('/products', [ShopPageController::class, 'products'])->name('products');
Route::get('/wishlist', [ShopPageController::class, 'wishlist'])->name('wishlist');
Route::get('/contact', [ShopPageController::class, 'contact'])->name('contact');
Route::get('/cart', [ShopPageController::class, 'cart'])->name('cart');
Route::get('/checkout', [ShopPageController::class, 'checkout'])->name('checkout');
Route::get('/orders', [ShopPageController::class, 'orders'])->name('orders');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
