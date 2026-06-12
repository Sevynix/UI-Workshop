<header class="w-full font-sans">
    <!-- Top Bar -->
    <div class="bg-gray-50 border-b border-gray-100 text-xs text-gray-500 py-2">
        <div class="container mx-auto px-4 lg:px-8 flex justify-between items-center max-w-7xl">
            <div class="flex items-center gap-2">
                <i class="ph ph-clock"></i>
                <span>Buka Setiap Hari: 08.00 - 18.00 WIB</span>
            </div>
            <div class="flex items-center gap-6">
                <div>
                    @auth
                        <a href="{{ route('account.dashboard') }}" class="text-gray-500 hover:text-primary transition font-medium">
                            <i class="ph ph-user"></i> Dashboard
                        </a> / 
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-primary transition bg-transparent border-none p-0 cursor-pointer text-xs">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-primary transition">Sign in</a> / <a href="{{ route('register') }}" class="hover:text-primary transition">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="bg-white py-5">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl flex flex-wrap md:flex-nowrap justify-between items-center gap-4 lg:gap-8">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex-shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="Mofe Coffee" class="h-10">
            </a>

            <!-- Search Bar -->
            <form action="{{ route('menu') }}" method="GET" class="flex-grow max-w-2xl hidden md:flex items-center border border-gray-200 rounded-full overflow-hidden">
                <div class="px-4 text-gray-400">
                    <i class="ph ph-magnifying-glass text-lg"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search" class="flex-grow py-2.5 px-2 outline-none text-sm text-gray-700 w-full" />
                <button type="submit" class="bg-primary hover:bg-secondary transition text-white px-8 py-2.5 text-sm font-medium">
                    Search
                </button>
            </form>

            <!-- Right Actions -->
            <div class="flex items-center gap-6">

                
                <a href="{{ route('cart') ?? '#' }}" class="flex items-center gap-3 group">
                    <div class="relative text-gray-700 group-hover:text-primary transition">
                        <i class="ph ph-shopping-bag text-3xl"></i>
                        <span class="absolute -top-1 -right-2 bg-primary text-white text-[10px] font-bold h-5 w-5 rounded-full flex items-center justify-center border-2 border-white" x-text="cartCount">
                        </span>
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <div class="text-xs text-gray-500">Shopping cart:</div>
                        <div class="text-sm font-bold text-gray-900">Rp<span x-text="cartTotal"></span></div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="bg-[#2B2B2B] text-white">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
            <ul class="flex items-center justify-center space-x-10 py-3 text-sm font-medium">
                <li>
                    <a href="{{ route('home') }}" class="flex items-center gap-1 hover:text-gray-300 transition">
                        Home <i class="ph ph-caret-down text-xs"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('menu') ?? '#' }}" class="flex items-center gap-1 hover:text-gray-300 transition">
                        Menu <i class="ph ph-caret-down text-xs"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('about') ?? '#' }}" class="hover:text-gray-300 transition">About Us</a>
                </li>
                <li>
                    <a href="{{ route('articles.index') }}" class="hover:text-gray-300 transition">Articles</a>
                </li>
            </ul>
        </div>
    </nav>
</header>