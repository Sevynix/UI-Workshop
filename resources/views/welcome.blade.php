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
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mb-16">
        <div class="bg-[#111] rounded-2xl overflow-hidden relative flex flex-col md:flex-row items-center p-12 md:p-16 h-auto md:h-80 bg-cover bg-center" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')">
            <!-- Overlay to make text readable over the background image -->
            <div class="absolute inset-0 bg-black/60 md:bg-black/40"></div>
            
            <div class="relative z-10 w-full md:w-1/2 md:ml-auto text-white">
                <div class="text-sm font-semibold tracking-widest uppercase mb-2">Summer Sale</div>
                <h2 class="text-5xl font-black text-primary mb-4 flex items-center gap-4">
                    <span class="text-white">37%</span> OFF
                </h2>
                <p class="text-gray-300 text-sm mb-6 max-w-md leading-relaxed">
                    Free on all your order, Free Shipping and 30 days money-back guarantee
                </p>
                <button class="bg-[#00B207] hover:bg-green-600 transition text-white px-8 py-3 rounded-full font-medium flex items-center gap-2">
                    Shop Now <i class="ph ph-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Client Testimonials -->
    <section class="bg-gray-50 py-16 mb-0" x-data="{ 
        page: 0, 
        transitioning: true,
        isAnimating: false,
        
        next() {
            if (this.isAnimating) return;
            this.isAnimating = true;
            this.transitioning = true;
            this.page++;
            
            setTimeout(() => {
                if (this.page === 2) {
                    this.transitioning = false;
                    this.page = 0;
                }
                this.isAnimating = false;
            }, 500);
        },
        
        prev() {
            if (this.isAnimating) return;
            this.isAnimating = true;
            
            if (this.page === 0) {
                this.transitioning = false;
                this.page = 2;
                
                setTimeout(() => {
                    this.transitioning = true;
                    this.page = 1;
                    setTimeout(() => { this.isAnimating = false; }, 500);
                }, 50);
            } else {
                this.transitioning = true;
                this.page--;
                setTimeout(() => { this.isAnimating = false; }, 500);
            }
        }
    }">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Client Testimonials</h2>
                <div class="flex gap-2">
                    <button @click="prev()" class="w-10 h-10 rounded-full bg-white border border-gray-200 text-gray-600 flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition shadow-sm">
                        <i class="ph ph-arrow-left text-lg"></i>
                    </button>
                    <button @click="next()" class="w-10 h-10 rounded-full bg-white border border-gray-200 text-gray-600 flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition shadow-sm">
                        <i class="ph ph-arrow-right text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="overflow-hidden py-4 -mx-4 px-4">
                <div class="flex gap-6" 
                     :class="transitioning ? 'transition-transform duration-500 ease-in-out' : ''" 
                     :style="`transform: translateX(calc(-${page * 100}% - ${page * 1.5}rem))`">
                    
                    <!-- Page 1 (3 Reviews) -->
                    <div class="w-full flex-shrink-0 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <x-testimonial-card 
                            text="This is hands down the best coffee shop I've ever visited. The V60 pour-over was incredibly smooth, and the aroma was just heavenly. Will definitely be a regular!"
                            name="Robert Fox"
                            rating="5"
                        />
                        <x-testimonial-card 
                            text="I've tried many espresso blends, but Mofe Coffee's dark roast is something else. The rich chocolate and caramel notes are perfectly balanced. Highly recommended!"
                            name="Dianne Russell"
                            rating="5"
                        />
                        <x-testimonial-card 
                            text="The atmosphere, the friendly baristas, and most importantly, the coffee—everything is top-notch. I love their commitment to ethically sourced beans."
                            name="Eleanor Pena"
                            rating="5"
                        />
                    </div>

                    <!-- Page 2 (3 Reviews) -->
                    <div class="w-full flex-shrink-0 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <x-testimonial-card 
                            text="I ordered their single-origin beans online and they arrived so fast! The roasting date was just two days ago. Freshness guaranteed. Amazing service!"
                            name="Cameron Williamson"
                            rating="4"
                        />
                        <x-testimonial-card 
                            text="As a coffee enthusiast, I'm very picky. But Mofe Coffee truly understands the art of roasting. Their medium roast brings out incredible fruity notes."
                            name="Bessie Cooper"
                            rating="5"
                        />
                        <x-testimonial-card 
                            text="Not only is the coffee fantastic, but the packaging is gorgeous and eco-friendly. It feels like opening a premium gift every single time."
                            name="Wade Warren"
                            rating="5"
                        />
                    </div>

                    <!-- Page 3 (Clone of Page 1 for infinite illusion) -->
                    <div class="w-full flex-shrink-0 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <x-testimonial-card 
                            text="This is hands down the best coffee shop I've ever visited. The V60 pour-over was incredibly smooth, and the aroma was just heavenly. Will definitely be a regular!"
                            name="Robert Fox"
                            rating="5"
                        />
                        <x-testimonial-card 
                            text="I've tried many espresso blends, but Mofe Coffee's dark roast is something else. The rich chocolate and caramel notes are perfectly balanced. Highly recommended!"
                            name="Dianne Russell"
                            rating="5"
                        />
                        <x-testimonial-card 
                            text="The atmosphere, the friendly baristas, and most importantly, the coffee—everything is top-notch. I love their commitment to ethically sourced beans."
                            name="Eleanor Pena"
                            rating="5"
                        />
                    </div>

                </div>
            </div>
        </div>
    </section>

</x-layout>
