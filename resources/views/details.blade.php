<x-layout title="Details - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <a href="{{ route('menu') }}" class="hover:text-white transition">Menu</a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">Details</span>
            </div>
        </div>
    </div>

    <!-- Product Details Section -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl py-16 mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Left: Product Image -->
            <div class="bg-[#F2F2F2] flex items-center justify-center p-8 aspect-square relative overflow-hidden rounded-2xl">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-contain mix-blend-multiply drop-shadow-xl hover:scale-105 transition-transform duration-500">
                @else
                    <div class="text-gray-300 flex flex-col items-center">
                        <i class="ph ph-coffee text-8xl mb-4"></i>
                        <p class="text-lg font-bold text-gray-400">No Image</p>
                    </div>
                @endif
            </div>

            <!-- Right: Product Info -->
            <div class="flex flex-col">
                <div class="flex items-center gap-3 mb-2">
                    <h1 class="text-4xl font-black text-gray-900">{{ $product->name }}</h1>
                </div>
                
                <div class="flex items-center gap-4 text-sm text-gray-500 mb-6 border-b border-gray-100 pb-6">
                    <div class="flex text-yellow-400">
                        @for($i = 0; $i < 5; $i++)
                            @if($i < floor($product->rating))
                                <i class="ph-fill ph-star"></i>
                            @elseif($i < $product->rating)
                                <i class="ph-fill ph-star-half"></i>
                            @else
                                <i class="ph ph-star text-gray-300"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="font-medium text-gray-700">4 Review</span>
                </div>

                <div class="flex items-center gap-3 mb-6">
                    @if($product->old_price)
                        <span class="text-2xl text-gray-400 line-through">Rp{{ number_format($product->old_price, 0, ',', '.') }}</span>
                    @endif
                    <span class="text-3xl font-black text-[#00B207]">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                    @if($product->discount_label)
                        <span class="bg-red-50 text-primary text-xs font-bold px-2.5 py-1 rounded-full">{{ $product->discount_label }}</span>
                    @endif
                </div>

                <div class="flex items-center gap-4 border-t border-b border-gray-100 py-4 mb-6">
                    <span class="text-sm font-medium text-gray-900">Share item:</span>
                    <div class="flex items-center gap-4 text-gray-400 text-xl">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="hover:text-primary transition" title="Share on Facebook">
                            <i class="ph-fill ph-facebook-logo"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode('Check out ' . $product->name . ' at Mofe Coffee!') }}" target="_blank" class="hover:text-primary transition" title="Share on Twitter">
                            <i class="ph-fill ph-twitter-logo"></i>
                        </a>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode('Check out ' . $product->name . ' at Mofe Coffee! ' . request()->url()) }}" target="_blank" class="hover:text-primary transition" title="Share on WhatsApp">
                            <i class="ph-fill ph-whatsapp-logo"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" class="hover:text-primary transition" title="Visit our Instagram">
                            <i class="ph-fill ph-instagram-logo"></i>
                        </a>
                        <button type="button" 
                            onclick="navigator.clipboard.writeText('{{ request()->url() }}'); alert('Link copied to clipboard!');" 
                            class="hover:text-primary transition focus:outline-none" title="Copy Link">
                            <i class="ph-fill ph-link"></i>
                        </button>
                    </div>
                </div>

                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    {{ $product->description ?? 'Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Nulla nibh diam, blandit vel consequat nec, ultrices et ipsum. Nulla varius magna a consequat pulvinar.' }}
                </p>

                <!-- Action Area -->
                <div x-data="{
                    quantity: 1,
                    submitCart(e) {
                        fetch(e.target.action, {
                            method: 'POST',
                            body: new FormData(e.target),
                            headers: { 'Accept': 'application/json' }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                window.dispatchEvent(new CustomEvent('cart-updated', {
                                    detail: {
                                        count: data.cartCount,
                                        total: data.cartTotal,
                                        message: data.message
                                    }
                                }));
                            } else if (data.error) {
                                window.dispatchEvent(new CustomEvent('toast', {
                                    detail: {
                                        message: data.error,
                                        type: 'error'
                                    }
                                }));
                            }
                        });
                    }
                }" class="mb-8 border-t border-gray-100 pt-6">
                    @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="flex gap-4 mb-10" @submit.prevent="submitCart">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <!-- Quantity Selector -->
                        <div class="flex items-center border border-gray-300 rounded-xl bg-white" x-data="{ 
                            qty: 1, 
                            max: {{ $product->stock }},
                            decrease() { if(this.qty > 1) this.qty--; }, 
                            increase() { if(this.qty < this.max) this.qty++; } 
                        }">
                            <button type="button" @click="decrease" class="w-12 h-12 flex items-center justify-center text-gray-500 hover:text-[#C60632] transition"><i class="ph ph-minus text-xl"></i></button>
                            <input type="number" name="quantity" x-model="qty" class="w-12 h-12 text-center text-lg font-bold text-gray-900 border-none outline-none p-0 focus:ring-0" readonly>
                            <button type="button" @click="increase" class="w-12 h-12 flex items-center justify-center text-gray-500 hover:text-[#C60632] transition"><i class="ph ph-plus text-xl"></i></button>
                        </div>
                        
                        <button type="submit" class="flex-grow bg-[#C60632] hover:bg-red-800 transition text-white rounded-xl font-extrabold text-[15px] flex items-center justify-center gap-2 shadow-sm">
                            <i class="ph ph-shopping-bag text-xl"></i>
                            ADD TO CART
                        </button>
                    </form>
                @else
                    <div class="flex gap-4 mb-10">
                        <button type="button" disabled class="flex-grow bg-gray-300 text-gray-500 rounded-xl font-extrabold text-[15px] flex items-center justify-center gap-2 py-3.5 cursor-not-allowed">
                            <i class="ph ph-prohibit text-xl"></i>
                            OUT OF STOCK
                        </button>
                    </div>
                @endif

                <!-- Meta -->
                <div class="flex flex-col gap-2 text-sm">
                    <p><span class="font-medium text-gray-900">Category:</span> <span class="text-gray-500">{{ $product->category ? $product->category->name : 'Uncategorized' }}</span></p>
                    @php
                        $tagsList = is_string($product->tags) ? json_decode($product->tags, true) : ($product->tags ?? []);
                    @endphp
                    <p><span class="font-medium text-gray-900">Tag:</span> <span class="text-gray-500">{{ !empty($tagsList) ? implode(', ', $tagsList) : '-' }}</span></p>
                </div>

            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mb-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Related Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
                <div class="rounded-xl overflow-hidden border border-gray-200">
                    <x-product-card 
                        id="{{ $related->id }}"
                        name="{{ $related->name }}" 
                        price="Rp{{ number_format($related->price, 0, ',', '.') }}" 
                        oldPrice="{{ $related->old_price ? 'Rp'.number_format($related->old_price, 0, ',', '.') : null }}" 
                        discount="{{ $related->discount_label }}" 
                        image="{{ $related->image_url }}"
                        rating="{{ $related->rating }}"
                    />
                </div>
            @endforeach
        </div>
    </section>

</x-layout>
