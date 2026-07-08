<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Mofe Coffee</title>
    @vite(['resources/css/app.css'])
    <!-- AlpineJS for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#F5F5F5] text-gray-900 font-sans antialiased min-h-screen flex flex-col">
    <!-- Admin Header -->
    <header class="bg-white border-b border-gray-200">
        <div class="container mx-auto px-4 lg:px-8 max-w-[1400px] flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex-shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="Mofe Coffee" class="h-10">
            </a>

            <!-- Navigation -->
            <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold text-gray-500">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-[#C60632] relative after:content-[\'\'] after:absolute after:-bottom-[28px] after:left-0 after:w-full after:h-0.5 after:bg-[#C60632]' : 'text-gray-600 hover:text-gray-900 transition' }} font-bold text-[15px]">
                    Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'text-[#C60632] relative after:content-[\'\'] after:absolute after:-bottom-[28px] after:left-0 after:w-full after:h-0.5 after:bg-[#C60632]' : 'text-gray-600 hover:text-gray-900 transition' }} font-bold text-[15px]">
                    Products
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'text-[#C60632] relative after:content-[\'\'] after:absolute after:-bottom-[28px] after:left-0 after:w-full after:h-0.5 after:bg-[#C60632]' : 'text-gray-600 hover:text-gray-900 transition' }} font-bold text-[15px]">
                    Categories
                </a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'text-[#C60632] relative after:content-[\'\'] after:absolute after:-bottom-[28px] after:left-0 after:w-full after:h-0.5 after:bg-[#C60632]' : 'text-gray-600 hover:text-gray-900 transition' }} font-bold text-[15px]">
                    Orders
                </a>
                <a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? 'text-[#C60632] relative after:content-[\'\'] after:absolute after:-bottom-[28px] after:left-0 after:w-full after:h-0.5 after:bg-[#C60632]' : 'text-gray-600 hover:text-gray-900 transition' }} font-bold text-[15px]">
                    Coupons
                </a>
                <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'text-[#C60632] relative after:content-[\'\'] after:absolute after:-bottom-[28px] after:left-0 after:w-full after:h-0.5 after:bg-[#C60632]' : 'text-gray-600 hover:text-gray-900 transition' }} font-bold text-[15px]">
                    Customers
                </a>
                <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'text-[#C60632] relative after:content-[\'\'] after:absolute after:-bottom-[28px] after:left-0 after:w-full after:h-0.5 after:bg-[#C60632]' : 'text-gray-600 hover:text-gray-900 transition' }} font-bold text-[15px]">
                    Articles
                </a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-6">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 border border-[#C60632] text-[#C60632] px-4 py-1.5 rounded-full text-sm font-extrabold hover:bg-red-50 transition">
                        ADMIN <i class="ph ph-caret-down text-xs font-bold"></i>
                    </button>
                    <!-- Dropdown -->
                    <div x-show="open" @click.away="open = false" style="display: none;" class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 shadow-lg py-1 z-50">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 lg:px-8 max-w-[1400px] py-8">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <x-footer />
</body>
</html>
