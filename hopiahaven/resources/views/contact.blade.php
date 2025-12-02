@extends('layouts.app')

@section('content')
<!-- Contact Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-500 py-12 text-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Get in Touch</h1>
        <p class="text-xl">Visit our Bansalan bakery or send us a message</p>
    </div>
</div>

<!-- Contact Content -->
<div class="container mx-auto px-4 py-12">
    <div class="max-w-6xl mx-auto">
        @if(session('success'))
        <div class="mb-8 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-8">Our Bansalan Location</h2>
                
                <div class="space-y-8">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-map-marker-alt text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-1">Our Bakery</h3>
                            <p class="text-gray-600">Rose Street, Bansalan<br>Davao del Sur, Philippines 8005</p>
                            <p class="text-gray-500 text-sm mt-2">Near Bansalan Public Market and Municipal Hall</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-phone text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-1">Phone Numbers</h3>
                            <p class="text-gray-600">Globe: 0917 123 4567<br>Smart: 0918 765 4321</p>
                            <p class="text-gray-500 text-sm mt-2">Available 7:00 AM to 8:00 PM daily</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-envelope text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-1">Email Address</h3>
                            <p class="text-gray-600">orders@hopiahavenbansalan.com<br>inquiries@hopiahavenbansalan.com</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-clock text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-1">Business Hours</h3>
                            <p class="text-gray-600">
                                Monday - Saturday: 7:00 AM - 8:00 PM<br>
                                Sunday: 8:00 AM - 6:00 PM<br>
                                <span class="text-amber-600 font-medium">Holidays: 8:00 AM - 5:00 PM</span>
                            </p>
                        </div>
                    </div>

                    <!-- Delivery Information -->
                    <div class="bg-amber-50 p-6 rounded-xl">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">🚚 Delivery Service</h3>
                        <div class="space-y-2 text-gray-600">
                            <p><span class="font-medium">Bansalan Area:</span> Free delivery (min. order ₱200)</p>
                            <p><span class="font-medium">Davao del Sur:</span> ₱50 delivery fee</p>
                            <p><span class="font-medium">Davao City:</span> ₱100 delivery fee</p>
                            <p class="text-sm text-amber-600 mt-3">📦 We accept orders for events, birthdays, and school activities!</p>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Follow Us</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="w-12 h-12 bg-amber-500 hover:bg-amber-600 rounded-full flex items-center justify-center transition duration-300">
                            <i class="fab fa-facebook-f text-white text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-amber-500 hover:bg-amber-600 rounded-full flex items-center justify-center transition duration-300">
                            <i class="fab fa-instagram text-white text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-amber-500 hover:bg-amber-600 rounded-full flex items-center justify-center transition duration-300">
                            <i class="fab fa-tiktok text-white text-xl"></i>
                        </a>
                        <a href="https://maps.google.com/?q=Rose+Street+Bansalan+Davao+del+Sur" target="_blank" class="w-12 h-12 bg-amber-500 hover:bg-amber-600 rounded-full flex items-center justify-center transition duration-300">
                            <i class="fas fa-map text-white text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Send Us a Message</h2>
                
                <form method="POST" action="/contact">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-gray-700 font-medium mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                   placeholder="Your name">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-gray-700 font-medium mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                   placeholder="you@example.com">
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-gray-700 font-medium mb-2">Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                   placeholder="0917 123 4567">
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-gray-700 font-medium mb-2">Subject *</label>
                            <select id="subject" name="subject" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                                <option value="">Select a subject</option>
                                <option value="order">Order Inquiry</option>
                                <option value="bulk">Bulk/Event Order</option>
                                <option value="delivery">Delivery Inquiry</option>
                                <option value="feedback">Product Feedback</option>
                                <option value="partnership">Partnership</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-gray-700 font-medium mb-2">Message *</label>
                            <textarea id="message" name="message" rows="5" required 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                      placeholder="Your message..."></textarea>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" id="newsletter" name="newsletter" class="mr-3">
                            <label for="newsletter" class="text-gray-600">Subscribe to our newsletter for promotions and updates</label>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center">
                            <i class="fas fa-paper-plane mr-2"></i> Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Map Section -->
        <div class="mt-16 bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Find Our Bansalan Bakery</h2>
            <div class="h-96 bg-gradient-to-br from-amber-100 to-orange-100 rounded-lg flex flex-col items-center justify-center p-8">
                <i class="fas fa-map-marked-alt text-amber-600 text-6xl mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Rose Street, Bansalan</h3>
                <p class="text-gray-600 text-center mb-6">Located in the heart of Bansalan, Davao del Sur</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                    <div>
                        <p class="font-medium text-gray-700">Near Bansalan Market</p>
                        <p class="text-gray-600 text-sm">5-minute walk</p>
                    </div>
                    <div>
                        <p class="font-medium text-gray-700">Near Municipal Hall</p>
                        <p class="text-gray-600 text-sm">8-minute walk</p>
                    </div>
                    <div>
                        <p class="font-medium text-gray-700">Public Transportation</p>
                        <p class="text-gray-600 text-sm">Tricycles & jeepneys available</p>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=Rose+Street+Bansalan+Davao+del+Sur" target="_blank" 
                   class="mt-8 bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center">
                    <i class="fas fa-directions mr-2"></i> Get Directions on Google Maps
                </a>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Frequently Asked Questions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">What are your delivery hours?</h3>
                    <p class="text-gray-600">We deliver daily from 8:00 AM to 7:00 PM. Orders placed before 3:00 PM can be delivered same day.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Do you accept bulk orders for events?</h3>
                    <p class="text-gray-600">Yes! We offer special pricing for birthdays, school events, and corporate functions. Contact us at least 3 days in advance.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Can I pick up my order?</h3>
                    <p class="text-gray-600">Absolutely! You can pick up orders at our Rose Street bakery during business hours. Please bring your order confirmation.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Do you have parking available?</h3>
                    <p class="text-gray-600">Yes, we have limited parking space in front of our bakery. Street parking is also available along Rose Street.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for form submission feedback -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action="/contact"]');
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';
            submitBtn.disabled = true;
            
            // The form will submit normally, this is just for visual feedback
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    }
});
</script>
@endsection