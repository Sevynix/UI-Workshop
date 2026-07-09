<x-layout title="About Us - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">About</span>
            </div>
        </div>
    </div>

    <!-- Section 1 -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">100% Premium<br>Crafted Coffee</h2>
                <p class="text-gray-500 leading-relaxed text-lg">
                    At Mofe Coffee, we believe that every great day starts with a perfect cup. We source our beans from the world's finest coffee-growing regions, ensuring ethical practices and sustainable farming. Every batch is carefully roasted to perfection to bring out the unique flavors and aromas that make our coffee truly exceptional.
                </p>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-xl">
                <img src="{{ asset('images/random/Premium-Coffee-Beans.webp') }}" alt="Coffee Beans" class="w-full h-auto object-cover aspect-[4/3]">
            </div>
        </div>
    </section>

    <!-- Section 2: Features with Image -->
    <section class="w-full bg-gray-50 py-16 lg:py-24">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <div class="rounded-2xl overflow-hidden shadow-xl order-2 lg:order-1">
                    <img src="{{ asset('images/random/nathan-dumlao-KixfBEdyp64-unsplash.jpg') }}" alt="Barista" class="w-full h-auto object-cover aspect-square lg:aspect-[4/5]">
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">The Art of<br>Roasting & Brewing</h2>
                    <p class="text-gray-500 leading-relaxed mb-10">
                        Our passionate team of roasters and expert baristas treat every bean with the respect it deserves. From the careful selection of raw beans to the final pour, we are dedicated to delivering an unforgettable coffee experience in every cup.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-8">
                        
                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                <i class="ph ph-coffee text-primary text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">100% Premium Beans</h4>
                                <p class="text-sm text-gray-500">Highest quality Arabica.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                <i class="ph ph-users text-primary text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Expert Baristas</h4>
                                <p class="text-sm text-gray-500">Crafting your perfect cup.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                <i class="ph ph-star text-primary text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Loved by Community</h4>
                                <p class="text-sm text-gray-500">Thousands of happy customers.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                <i class="ph ph-shield-check text-primary text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Secure Payment</h4>
                                <p class="text-sm text-gray-500">Safe & fast checkout.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                <i class="ph ph-truck text-primary text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Freshly Delivered</h4>
                                <p class="text-sm text-gray-500">From roastery to your door.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                <i class="ph ph-leaf text-primary text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Sustainable Sourcing</h4>
                                <p class="text-sm text-gray-500">Ethically grown & harvested.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Delivery -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div>
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">Fresh Coffee,<br>Delivered to Your Door.</h2>
                <p class="text-gray-500 leading-relaxed mb-6">
                    We know that when you need coffee, you need it fast and you need it fresh. Our seamless delivery network ensures that your favorite beans or freshly brewed beverages arrive in pristine condition, ready to energize your day.
                </p>
                <ul class="space-y-3 mb-8 text-gray-600">
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="ph-bold ph-check text-primary text-xs"></i>
                        </div>
                        <span>Roasted to order for maximum freshness.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="ph-bold ph-check text-primary text-xs"></i>
                        </div>
                        <span>Carefully packaged to preserve aroma and flavor.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="ph-bold ph-check text-primary text-xs"></i>
                        </div>
                        <span>Fast delivery right when you need a caffeine boost.</span>
                    </li>
                </ul>
                <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 transition text-white px-8 py-3.5 rounded-full font-bold shadow-lg shadow-red-200">
                    Shop Now <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>
            <div class="rounded-2xl overflow-hidden flex justify-center items-center">
                <img src="{{ asset('images/random/tim-mossholder-YC6RVdoTtIk-unsplash.jpg') }}" alt="Delivery" class="max-w-full h-auto drop-shadow-2xl rounded-2xl">
            </div>
        </div>
    </section>



</x-layout>
