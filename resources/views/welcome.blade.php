<x-layout title="Home - Mofe Coffee">
    
    <!-- Hero Section -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mt-8 mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Large Banner -->
            <div class="lg:col-span-2 rounded-2xl overflow-hidden border-2 border-primary">
                <img src="{{ asset('images/banner/12.png') }}" alt="Mofe Coffee" class="w-full h-full object-cover">
            </div>

            <!-- Right Column Small Banners -->
            <div class="flex flex-col gap-6 h-full">
                <!-- Top Right -->
                <div class="flex-1 rounded-2xl overflow-hidden">
                    <img src="{{ asset('images/banner/13.png') }}" alt="Coffee Day 50% Off" class="w-full h-full object-cover">
                </div>

                <!-- Bottom Right -->
                <div class="flex-1 rounded-2xl overflow-hidden border-2 border-primary">
                    <img src="{{ asset('images/banner/5.png') }}" alt="It's been a while, welcome back, old friend!" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mb-16">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 divide-y md:divide-y-0 md:divide-x divide-gray-100">
                
                <div class="flex items-center gap-4 md:px-4">
                    <div class="text-primary text-4xl"><i class="ph ph-truck"></i></div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Free Shipping</h4>
                        <p class="text-xs text-gray-500">Free shipping on all your order</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 md:px-4 pt-4 md:pt-0">
                    <div class="text-primary text-4xl"><i class="ph ph-headset"></i></div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Customer Support 24/7</h4>
                        <p class="text-xs text-gray-500">Instant access to Support</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 md:px-4 pt-4 md:pt-0">
                    <div class="text-primary text-4xl"><i class="ph ph-shield-check"></i></div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">100% Secure Payment</h4>
                        <p class="text-xs text-gray-500">We ensure your money is save</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 md:px-4 pt-4 md:pt-0">
                    <div class="text-primary text-4xl"><i class="ph ph-package"></i></div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Money-Back Guarantee</h4>
                        <p class="text-xs text-gray-500">30 Days Money-Back Guarantee</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Popular Products Section -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mb-16">
        <div class="flex justify-between items-end mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Popular Products</h2>
            <a href="{{ route('menu') }}" class="text-primary font-medium text-sm flex items-center gap-1 hover:underline">
                View All <i class="ph ph-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 border border-gray-200 rounded-2xl overflow-hidden bg-white">
            @foreach($products->take(5) as $product)
                <x-product-card 
                    id="{{ $product->id }}"
                    name="{{ $product->name }}" 
                    price="Rp{{ number_format($product->price, 0, ',', '.') }}" 
                    oldPrice="{{ $product->old_price ? 'Rp'.number_format($product->old_price, 0, ',', '.') : null }}" 
                    discount="{{ $product->discount_label }}" 
                    image="{{ asset($product->image) }}"
                    rating="{{ $product->rating }}"
                />
            @endforeach
        </div>
    </section>

    <!-- Promotional Banners Section -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mb-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-2xl overflow-hidden border border-gray-100">
                <img src="{{ asset('images/banner/5.1.png') }}" alt="Energy loading..." class="w-full h-full object-cover">
            </div>

            <div class="rounded-2xl overflow-hidden border border-gray-100">
                <img src="{{ asset('images/banner/8.png') }}" alt="Matcha" class="w-full h-full object-cover">
            </div>

            <div class="rounded-2xl overflow-hidden border-2 border-primary">
                 <img src="{{ asset('images/banner/6.png') }}" alt="Coffee" class="w-full h-full object-cover">
            </div>
        </div>
    </section>

    <!-- Special Offers Section -->
    <section class="bg-gray-50 py-16 mb-16">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
            <div class="flex justify-between items-end mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Special Offers</h2>
                <a href="{{ route('menu') }}" class="text-primary font-medium text-sm flex items-center gap-1 hover:underline">
                    View All <i class="ph ph-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 border border-gray-200 rounded-2xl overflow-hidden bg-white">
                @foreach($specialOffers as $product)
                    <x-product-card 
                        id="{{ $product->id }}"
                        name="{{ $product->name }}" 
                        price="Rp{{ number_format($product->price, 0, ',', '.') }}" 
                        oldPrice="{{ $product->old_price ? 'Rp'.number_format($product->old_price, 0, ',', '.') : null }}" 
                        discount="{{ $product->discount_label }}" 
                        image="{{ asset($product->image) }}"
                        rating="{{ $product->rating }}"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Summer Sale Banner -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mb-16 text-center">
        <div class="inline-block rounded-2xl overflow-hidden shadow-sm max-w-full">
            <img src="{{ asset('images/banner/14.png') }}" alt="Summer Sale" class="max-w-full h-auto">
        </div>
    </section>



</x-layout>
