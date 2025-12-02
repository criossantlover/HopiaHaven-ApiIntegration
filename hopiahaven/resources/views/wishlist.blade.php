@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <!-- Page Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">My Wishlist</h1>
        <p class="text-gray-600 text-lg max-w-3xl mx-auto">Save your favorite HopiaHaven products and buy them later!</p>
        
        <!-- Wishlist Stats -->
        <div class="mt-8 flex justify-center space-x-6">
            <div class="bg-amber-50 rounded-xl p-4 shadow">
                <div class="text-2xl font-bold text-amber-600" id="wishlistTotal">0</div>
                <div class="text-gray-600">Items Saved</div>
            </div>
            <div class="bg-amber-50 rounded-xl p-4 shadow">
                <div class="text-2xl font-bold text-amber-600">₱<span id="wishlistValue">0</span></div>
                <div class="text-gray-600">Total Value</div>
            </div>
        </div>
    </div>

    <!-- Wishlist Content -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Wishlist Header -->
        <div class="px-6 py-4 bg-amber-50 border-b border-amber-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800">Your Saved Items</h2>
            <div class="flex space-x-4">
                <button onclick="clearWishlist()" class="text-red-500 hover:text-red-700 font-medium">
                    <i class="fas fa-trash-alt mr-2"></i>Clear All
                </button>
                <a href="{{ route('products') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-4 rounded-lg">
                    <i class="fas fa-plus mr-2"></i>Add More Items
                </a>
            </div>
        </div>

        <!-- Wishlist Items -->
        <div id="wishlistItems" class="p-6">
            <!-- Items will be loaded dynamically -->
            <div class="text-center py-12">
                <div class="text-amber-400 text-6xl mb-6">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-700 mb-3">Your wishlist is empty</h3>
                <p class="text-gray-600 mb-8">Save your favorite hopia products to buy them later!</p>
                <a href="{{ route('products') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center">
                    <i class="fas fa-utensils mr-2"></i>Explore Our Products
                </a>
            </div>
        </div>

        <!-- Quick Actions (shown when items exist) -->
        <div id="wishlistActions" class="hidden px-6 py-4 bg-amber-50 border-t border-amber-100">
            <div class="flex justify-between items-center">
                <div class="text-lg font-medium text-gray-800">
                    <span id="itemCount">0</span> items • Total: ₱<span id="totalPrice">0.00</span>
                </div>
                <div class="flex space-x-4">
                    <button onclick="addAllToCart()" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-6 rounded-lg">
                        <i class="fas fa-cart-plus mr-2"></i>Add All to Cart
                    </button>
                    <a href="{{ route('checkout') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-6 rounded-lg">
                        <i class="fas fa-shopping-bag mr-2"></i>Checkout Selected
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Products -->
    <section class="mt-16">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">You Might Also Like</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Product Card 1 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden food-card">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1586190848861-99aa4a171e90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1480&q=80" alt="Ube Hopia" class="w-full h-56 object-cover">
                    <button onclick="toggleWishlist(1, 'Ube Hopia', 35, 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1480&q=80')" 
                            class="absolute top-4 right-4 bg-white p-3 rounded-full shadow-md heart-icon wishlist-heart" 
                            data-id="1" title="Add to Wishlist">
                        <i class="far fa-heart text-xl text-gray-500"></i>
                    </button>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Ube Hopia</h3>
                    <p class="text-gray-600 mb-4">Traditional purple yam filling with buttery pastry</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-amber-600">₱35.00</span>
                        <button class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-4 rounded-lg">
                            <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Product Card 2 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden food-card">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1563379091339-03246963d9d6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Mongo Hopia" class="w-full h-56 object-cover">
                    <button onclick="toggleWishlist(2, 'Mongo Hopia', 32, 'https://images.unsplash.com/photo-1563379091339-03246963d9d6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80')" 
                            class="absolute top-4 right-4 bg-white p-3 rounded-full shadow-md heart-icon wishlist-heart" 
                            data-id="2" title="Add to Wishlist">
                        <i class="far fa-heart text-xl text-gray-500"></i>
                    </button>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Mongo Hopia</h3>
                    <p class="text-gray-600 mb-4">Sweet mung bean filling in flaky pastry</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-amber-600">₱32.00</span>
                        <button class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-4 rounded-lg">
                            <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Product Card 3 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden food-card">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1374&q=80" alt="Cheese Hopia" class="w-full h-56 object-cover">
                    <button onclick="toggleWishlist(3, 'Cheese Hopia', 37, 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1374&q=80')" 
                            class="absolute top-4 right-4 bg-white p-3 rounded-full shadow-md heart-icon wishlist-heart" 
                            data-id="3" title="Add to Wishlist">
                        <i class="far fa-heart text-xl text-gray-500"></i>
                    </button>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Cheese Hopia</h3>
                    <p class="text-gray-600 mb-4">Creamy cheese filling with buttery crust</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-amber-600">₱37.00</span>
                        <button class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-4 rounded-lg">
                            <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Wishlist functions
function loadWishlistItems() {
    const wishlist = JSON.parse(localStorage.getItem('hopiaWishlist')) || [];
    const container = document.getElementById('wishlistItems');
    const actions = document.getElementById('wishlistActions');
    const wishlistTotal = document.getElementById('wishlistTotal');
    const wishlistValue = document.getElementById('wishlistValue');
    const itemCount = document.getElementById('itemCount');
    const totalPrice = document.getElementById('totalPrice');
    
    // Update stats
    const totalValue = wishlist.reduce((sum, item) => sum + parseFloat(item.price), 0);
    
    if (wishlistTotal) wishlistTotal.textContent = wishlist.length;
    if (wishlistValue) wishlistValue.textContent = totalValue.toFixed(2);
    if (itemCount) itemCount.textContent = wishlist.length;
    if (totalPrice) totalPrice.textContent = totalValue.toFixed(2);
    
    if (wishlist.length === 0) {
        container.innerHTML = `
            <div class="text-center py-12">
                <div class="text-amber-400 text-6xl mb-6">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-700 mb-3">Your wishlist is empty</h3>
                <p class="text-gray-600 mb-8">Save your favorite hopia products to buy them later!</p>
                <a href="{{ route('products') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center">
                    <i class="fas fa-utensils mr-2"></i>Explore Our Products
                </a>
            </div>
        `;
        actions.classList.add('hidden');
    } else {
        actions.classList.remove('hidden');
        
        let html = `
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-4 px-4 text-gray-600 font-medium">Product</th>
                            <th class="text-left py-4 px-4 text-gray-600 font-medium">Price</th>
                            <th class="text-left py-4 px-4 text-gray-600 font-medium">Date Added</th>
                            <th class="text-left py-4 px-4 text-gray-600 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        wishlist.forEach((item, index) => {
            const date = new Date(item.date).toLocaleDateString('en-PH', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
            
            html += `
                <tr class="border-b border-gray-100 hover:bg-amber-50" id="wishlist-item-${item.id}">
                    <td class="py-4 px-4">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden mr-4">
                                <img src="${item.image || 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1480&q=80'}" 
                                     alt="${item.name}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-800">${item.name}</h4>
                                <p class="text-sm text-gray-600">HopiaHaven Bansalan Special</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-4">
                        <div class="text-xl font-bold text-amber-600">₱${item.price}</div>
                    </td>
                    <td class="py-4 px-4">
                        <div class="text-gray-600">${date}</div>
                    </td>
                    <td class="py-4 px-4">
                        <div class="flex space-x-2">
                            <button onclick="addToCartFromWishlist(${item.id})" 
                                    class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg text-sm">
                                <i class="fas fa-cart-plus mr-1"></i>Add to Cart
                            </button>
                            <button onclick="removeFromWishlist(${item.id})" 
                                    class="bg-red-100 hover:bg-red-200 text-red-600 font-medium py-2 px-4 rounded-lg text-sm">
                                <i class="fas fa-trash-alt mr-1"></i>Remove
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });
        
        html += `
                    </tbody>
                </table>
            </div>
        `;
        
        container.innerHTML = html;
    }
}

function removeFromWishlist(productId) {
    let wishlist = JSON.parse(localStorage.getItem('hopiaWishlist')) || [];
    const index = wishlist.findIndex(item => item.id == productId);
    
    if (index !== -1) {
        wishlist.splice(index, 1);
        localStorage.setItem('hopiaWishlist', JSON.stringify(wishlist));
        
        // Remove from UI
        const itemElement = document.getElementById(`wishlist-item-${productId}`);
        if (itemElement) {
            itemElement.remove();
        }
        
        // Update counts
        updateWishlistCount();
        loadWishlistItems();
        
        // Show success message
        showToast('Item removed from wishlist', 'success');
    }
}

function addToCartFromWishlist(productId) {
    let wishlist = JSON.parse(localStorage.getItem('hopiaWishlist')) || [];
    const product = wishlist.find(item => item.id == productId);
    
    if (product) {
        let cart = JSON.parse(localStorage.getItem('hopiaCart')) || [];
        const existingItem = cart.find(item => item.id == productId);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id: productId,
                name: product.name,
                price: product.price,
                image: product.image,
                quantity: 1
            });
        }
        
        localStorage.setItem('hopiaCart', JSON.stringify(cart));
        updateCartCount();
        
        // Show success message
        showToast('Item added to cart!', 'success');
    }
}

function addAllToCart() {
    const wishlist = JSON.parse(localStorage.getItem('hopiaWishlist')) || [];
    let cart = JSON.parse(localStorage.getItem('hopiaCart')) || [];
    
    wishlist.forEach(wishlistItem => {
        const existingItem = cart.find(cartItem => cartItem.id == wishlistItem.id);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id: wishlistItem.id,
                name: wishlistItem.name,
                price: wishlistItem.price,
                image: wishlistItem.image,
                quantity: 1
            });
        }
    });
    
    localStorage.setItem('hopiaCart', JSON.stringify(cart));
    updateCartCount();
    
    // Show success message
    showToast('All items added to cart!', 'success');
}

function showToast(message, type = 'info') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-amber-500'
    } text-white font-medium transform translate-y-0 opacity-0 transition-all duration-300`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.classList.remove('opacity-0');
        toast.classList.add('opacity-100');
    }, 10);
    
    // Animate out after 3 seconds
    setTimeout(() => {
        toast.classList.remove('opacity-100');
        toast.classList.add('opacity-0');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

// Load wishlist items when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadWishlistItems();
    updateWishlistCount();
    
    // Update heart icons on recommended products
    const wishlist = JSON.parse(localStorage.getItem('hopiaWishlist')) || [];
    document.querySelectorAll('.wishlist-heart').forEach(heart => {
        const productId = heart.getAttribute('data-id');
        if (wishlist.some(item => item.id == productId)) {
            heart.classList.add('active');
            heart.innerHTML = '<i class="fas fa-heart"></i>';
            heart.setAttribute('title', 'Remove from Wishlist');
        }
    });
});
</script>

<style>
.heart-icon.active i {
    color: #ef4444;
}
</style>
@endsection