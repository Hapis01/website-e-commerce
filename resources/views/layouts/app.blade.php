<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <!-- Minimal Admin Navbar: Product CRUD only -->
                            <div class="flex items-center gap-8">
                                <a href="{{ route('admin.products.index') }}" class="text-xl font-bold">BeliinID Admin</a>
                                <div class="hidden sm:flex items-center gap-6">
                                    <a href="{{ route('admin.products.index') }}" class="hover:opacity-90">Products</a>
                                    <a href="{{ route('admin.products.create') }}" class="hover:opacity-90">Add Product</a>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="opacity-90">{{ Auth::user()->name }}</span>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="hover:opacity-90">Log Out</button>
                                </form>
                            </div>
                        @else
                            <!-- Public/User Navbar -->
                            <div class="flex">
                                <div class="shrink-0 flex items-center">
                                    <a href="{{ route('home') }}" class="flex items-center">
                                        <img src="{{ asset('img/logo.png') }}" alt="Beliin ID" class="h-20 w-auto" />
                                    </a>
                                </div>
                                <div class="hidden space-x-4 sm:ms-10 sm:flex items-center">
                                    <a href="{{ route('home') }}" class="hover:opacity-90">Home</a>
                                    <a href="{{ route('products.index') }}" class="hover:opacity-90">Products</a>
                                </div>
                            </div>
                            <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex items-center flex-1 mx-6 max-w-xl">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products, brands..." class="w-full rounded-l-md px-3 py-2 text-gray-900 focus:outline-none">
                                <button class="bg-white text-indigo-700 px-4 py-2 rounded-r-md font-semibold">Search</button>
                            </form>
                            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                                <div class="relative">
                                    <a href="{{ route('cart.index') }}" class="hover:opacity-90 relative">Cart</a>
                                </div>
                                <div class="ms-3 flex items-center gap-4">
                                    <a href="{{ route('orders.index') }}" class="hover:opacity-90">My Orders</a>
                                    <a href="{{ route('wishlist.index') }}" class="hover:opacity-90">Wishlist</a>
                                    <span class="opacity-90">{{ Auth::user()->name }}</span>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="hover:opacity-90">Log Out</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endauth

                    @guest
                        <!-- Guest Navbar -->
                        <div class="flex">
                            <div class="shrink-0 flex items-center">
                                <a href="{{ route('home') }}" class="flex items-center">
                                    <img src="{{ asset('img/logo.png') }}" alt="Beliin ID" class="h-12 w-auto" />
                                </a>
                            </div>
                            <div class="hidden space-x-4 sm:ms-10 sm:flex items-center">
                                <a href="{{ route('home') }}" class="hover:opacity-90">Home</a>
                                <a href="{{ route('products.index') }}" class="hover:opacity-90">Products</a>
                            </div>
                        </div>
                        <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex items-center flex-1 mx-6 max-w-xl">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products, brands..." class="w-full rounded-l-md px-3 py-2 text-gray-900 focus:outline-none">
                            <button class="bg-white text-indigo-700 px-4 py-2 rounded-r-md font-semibold">Search</button>
                        </form>
                        <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                            <div class="ms-3">
                                <a href="{{ route('login') }}" class="text-sm underline">Login</a>
                                <a href="{{ route('register') }}" class="ml-4 text-sm underline">Register</a>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>