<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HopiaHaven Bansalan') - Authentication</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fef3c7 0%, #fed7aa 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        .brand-font {
            font-family: 'Dancing Script', cursive;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(251, 191, 36, 0.2);
            box-shadow: 0 20px 60px rgba(251, 191, 36, 0.15);
            transition: all 0.3s ease;
        }
        .auth-card:hover {
            box-shadow: 0 25px 80px rgba(251, 191, 36, 0.2);
            transform: translateY(-5px);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.2);
        }
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23fbbf24' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .gradient-text {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .main-scroll-container {
            max-height: 100vh;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #fbbf24 #fef3c7;
        }
        .main-scroll-container::-webkit-scrollbar {
            width: 8px;
        }
        .main-scroll-container::-webkit-scrollbar-track {
            background: #fef3c7;
            border-radius: 10px;
        }
        .main-scroll-container::-webkit-scrollbar-thumb {
            background: #fbbf24;
            border-radius: 10px;
        }
        .form-container {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 8px;
        }
        .form-container::-webkit-scrollbar {
            width: 6px;
        }
        .form-container::-webkit-scrollbar-track {
            background: #fef3c7;
            border-radius: 10px;
        }
        .form-container::-webkit-scrollbar-thumb {
            background: #f59e0b;
            border-radius: 10px;
        }
    </style>

    <script>
        // Local authentication functions
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Auth Layout Loaded');
            
            // Check if user is already logged in
            const user = getCurrentUser();
            if (user) {
                console.log('User already logged in:', user.email);
            }
        });

        // Local storage functions
        function storeUserData(userData, token = null) {
            localStorage.setItem('hopia_user', JSON.stringify(userData));
            if (token) {
                localStorage.setItem('hopia_token', token);
            }
        }

        function getCurrentUser() {
            const userData = localStorage.getItem('hopia_user');
            return userData ? JSON.parse(userData) : null;
        }

        function getAuthToken() {
            return localStorage.getItem('hopia_token');
        }

        function isLoggedIn() {
            return !!getCurrentUser();
        }

        function logout() {
            localStorage.removeItem('hopia_user');
            localStorage.removeItem('hopia_token');
            window.location.href = '/login';
        }

        // Make functions globally available
        window.storeUserData = storeUserData;
        window.getCurrentUser = getCurrentUser;
        window.getAuthToken = getAuthToken;
        window.isLoggedIn = isLoggedIn;
        window.logout = logout;
    </script>
</head>

<body class="bg-pattern relative">
    <!-- Main Scrollable Container -->
    <div class="main-scroll-container">
        <div class="min-h-screen flex flex-col p-4">
            <!-- Header with Logo -->
            <div class="text-center mb-8 pt-4">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center group">
                    <div class="mr-3">
                        <img src="{{ asset('storage/logohop.jpg') }}" alt="Hopia Store Logo" class="w-12 h-12 rounded-full object-cover">
                    </div>
                    <div class="text-left">
                        <h1 class="brand-font text-4xl font-bold gradient-text">HopiaHaven</h1>
                        <p class="text-gray-600 text-sm -mt-1">Bansalan's Fresh Bakery Delights</p>
                    </div>
                </a>
            </div>

            <!-- Content Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start flex-grow">
                <!-- Left Side - Branding & Features -->
                <div class="hidden lg:block">
                    <!-- ... Keep your existing left side content ... -->
                </div>

                <!-- Right Side - Authentication Form -->
                <div class="flex flex-col h-full">
                    <div class="auth-card rounded-3xl p-6 lg:p-8 relative flex-grow">
                        <!-- Decorative Corner Elements -->
                        <div class="absolute top-0 left-0 w-16 h-16 border-t-2 border-l-2 border-amber-200 rounded-tl-3xl"></div>
                        <div class="absolute bottom-0 right-0 w-16 h-16 border-b-2 border-r-2 border-amber-200 rounded-br-3xl"></div>
                        
                        <!-- Page Title -->
                        <div class="text-center mb-6">
                            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">
                                @yield('auth-title', 'Welcome Back')
                            </h2>
                            <p class="text-gray-600">
                                @yield('auth-subtitle', 'Sign in to your HopiaHaven account')
                            </p>
                        </div>

                        <!-- Scrollable Form Container -->
                        <div class="form-container">
                            @yield('auth-content')
                        </div>

                        <!-- Alternative Auth Options -->
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <div class="text-center">
                                <p class="text-gray-600 mb-4">Or continue with</p>
                                <div class="flex justify-center space-x-4">
                                    <button class="w-10 h-10 lg:w-12 lg:h-12 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center transition duration-300">
                                        <i class="fab fa-google text-gray-600"></i>
                                    </button>
                                    <button class="w-10 h-10 lg:w-12 lg:h-12 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center transition duration-300">
                                        <i class="fab fa-facebook-f text-blue-600"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Navigation -->
                        <div class="mt-6 text-center">
                            @yield('auth-footer')
                            <div class="mt-4">
                                <a href="{{ route('home') }}" class="inline-flex items-center text-amber-600 hover:text-amber-700 font-medium">
                                    <i class="fas fa-arrow-left mr-2"></i> Back to Home
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="py-4 mt-8 text-center border-t border-amber-100">
                <p class="text-gray-600 text-xs lg:text-sm">
                    &copy; {{ date('Y') }} HopiaHaven Bansalan. All rights reserved.
                </p>
            </footer>
        </div>
    </div>

    <script>
        // Form animations
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('transform', 'scale-[1.02]', 'transition', 'duration-300');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('transform', 'scale-[1.02]');
                });
            });
        });
    </script>
</body>
</html>