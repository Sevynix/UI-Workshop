@props(['title' => 'My Account', 'active' => 'dashboard', 'breadcrumb' => 'Dashboard'])

<x-layout title="{{ $title }} - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-gray-300">Account</span>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">{{ $breadcrumb }}</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl py-12 mb-8">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Navigation Sidebar -->
            <div class="w-full lg:w-[280px] flex-shrink-0">
                <div class="border border-gray-200 rounded-lg bg-white overflow-hidden">
                    <div class="p-5 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Navigation</h2>
                    </div>
                    <ul class="flex flex-col py-2">
                        <li>
                            <a href="{{ route('account.dashboard') }}" class="flex items-center gap-3 px-6 py-4 font-medium transition {{ $active == 'dashboard' ? 'bg-red-100 text-primary border-l-4 border-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 border-l-4 border-transparent' }}">
                                <i class="ph ph-squares-four text-xl"></i>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('account.orders') }}" class="flex items-center gap-3 px-6 py-4 font-medium transition {{ $active == 'orders' ? 'bg-red-100 text-primary border-l-4 border-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 border-l-4 border-transparent' }}">
                                <i class="ph ph-arrows-counter-clockwise text-xl"></i>
                                Order History
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('cart') }}" class="flex items-center gap-3 px-6 py-4 font-medium transition {{ $active == 'cart' ? 'bg-red-100 text-primary border-l-4 border-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 border-l-4 border-transparent' }}">
                                <i class="ph ph-shopping-bag text-xl"></i>
                                Shopping Cart
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('account.settings') }}" class="flex items-center gap-3 px-6 py-4 font-medium transition {{ $active == 'settings' ? 'bg-red-100 text-primary border-l-4 border-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 border-l-4 border-transparent' }}">
                                <i class="ph ph-gear text-xl"></i>
                                Settings
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-6 py-4 font-medium text-gray-600 hover:bg-gray-50 hover:text-primary transition border-l-4 border-transparent cursor-pointer">
                                    <i class="ph ph-sign-out text-xl"></i>
                                    Log-out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Page Content Slot -->
            <div class="flex-grow">
                {{ $slot }}
            </div>

        </div>
    </section>

</x-layout>
