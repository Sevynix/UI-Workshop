<x-layout title="Shopping Cart - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <a href="{{ route('menu') }}" class="hover:text-white transition">Menu</a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">Cart</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl py-12 mb-8">
        <h1 class="text-3xl font-bold text-center text-gray-900 mb-10">My Shopping Cart</h1>

        @if(session('success') || session('coupon_success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 border border-green-200">
                {{ session('success') ?? session('coupon_success') }}
            </div>
        @endif

        @if(count($cart) > 0)
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Left Column: Cart Items -->
            <div class="flex-grow">
                <!-- Cart Table Desktop -->
                <div class="w-full border border-gray-200 rounded-lg overflow-hidden bg-white">
                    
                    <!-- Table Header -->
                    <div class="grid grid-cols-12 gap-4 items-center bg-white border-b border-gray-200 p-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <div class="col-span-6">Product</div>
                        <div class="col-span-2 text-center">Price</div>
                        <div class="col-span-2 text-center">Quantity</div>
                        <div class="col-span-2 text-center">Subtotal</div>
                    </div>

                    @foreach($cart as $id => $item)
                    <!-- Item -->
                    <div class="grid grid-cols-12 gap-4 items-center p-4 border-b border-gray-100">
                        <!-- Product -->
                        <div class="col-span-6 flex items-center gap-4">
                            <div class="w-20 h-20 bg-[#F2F2F2] flex-shrink-0 flex items-center justify-center p-2 rounded">
                                <img src="{{ \Illuminate\Support\Str::startsWith($item['image'], 'images/') ? asset($item['image']) : asset('images/product/' . $item['image']) }}" alt="{{ $item['name'] }}" class="max-w-full max-h-full object-contain mix-blend-multiply">
                            </div>
                            <span class="font-medium text-gray-900">{{ $item['name'] }}</span>
                        </div>
                        
                        <!-- Price -->
                        <div class="col-span-2 text-center text-gray-900 font-medium">
                            Rp{{ number_format($item['price'], 0, ',', '.') }}
                        </div>

                        <!-- Quantity & Update Form -->
                        <div class="col-span-2 flex justify-center">
                            <form action="{{ route('cart.update') }}" method="POST" x-data="{
                                updateQty(e) {
                                    fetch(e.target.action, {
                                        method: 'POST',
                                        body: new FormData(e.target)
                                    }).then(() => window.location.reload());
                                }
                            }" @submit.prevent="updateQty" class="flex items-center border border-gray-200 rounded-full bg-white h-10 p-1 w-24">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $id }}">
                                <button type="button" onclick="this.nextElementSibling.value = Math.max(1, parseInt(this.nextElementSibling.value) - 1); this.form.dispatchEvent(new Event('submit', {cancelable: true}))" class="w-7 h-full flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-full transition bg-gray-50">
                                    <i class="ph ph-minus text-xs"></i>
                                </button>
                                <input type="text" name="quantity" value="{{ $item['quantity'] }}" class="w-8 h-full text-center font-medium text-gray-900 bg-transparent border-none p-0 focus:ring-0 text-sm" readonly>
                                <button type="button" onclick="this.previousElementSibling.value = parseInt(this.previousElementSibling.value) + 1; this.form.dispatchEvent(new Event('submit', {cancelable: true}))" class="w-7 h-full flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-full transition bg-gray-50">
                                    <i class="ph ph-plus text-xs"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Subtotal & Remove -->
                        <div class="col-span-2 flex items-center justify-between">
                            <span class="font-bold text-gray-900 mx-auto">Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                            <form action="{{ route('cart.remove') }}" method="POST" x-data="{
                                removeRow(e) {
                                    fetch(e.target.action, {
                                        method: 'POST',
                                        body: new FormData(e.target)
                                    }).then(() => window.location.reload());
                                }
                            }" @submit.prevent="removeRow" class="ml-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $id }}">
                                <button type="submit" class="text-gray-400 hover:text-red-500 transition border border-gray-200 hover:border-red-500 rounded-full w-6 h-6 flex items-center justify-center cursor-pointer">
                                    <i class="ph ph-x text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach

                    <!-- Cart Actions -->
                    <div class="p-4 flex items-center justify-between bg-white">
                        <a href="{{ route('menu') }}" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium rounded-full transition text-sm">
                            Return to shop
                        </a>
                    </div>
                </div>

                <!-- Coupon Section -->
                <div id="coupon-section" class="mt-6 border border-gray-200 rounded-lg p-6 bg-white flex flex-col md:flex-row items-start md:items-center justify-between gap-4 relative">
                    <span class="font-medium text-gray-900 text-lg">Coupon Code</span>
                    <div class="w-full flex-grow max-w-lg">
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex items-center w-full relative border border-gray-300 rounded-full overflow-hidden focus-within:border-gray-500 transition-colors">
                            @csrf
                            <input type="text" name="code" placeholder="Enter code" class="w-full bg-transparent border-none py-3 px-5 focus:outline-none focus:ring-0 text-sm uppercase" value="{{ session('coupon')['code'] ?? '' }}" {{ session('coupon') ? 'readonly' : '' }}>
                            @if(session('coupon'))
                                <button type="button" onclick="document.getElementById('remove-coupon-form').submit();" class="absolute right-0 top-0 bottom-0 px-6 bg-primary hover:opacity-90 text-white font-medium transition text-sm cursor-pointer">
                                    Remove
                                </button>
                            @else
                                <button type="submit" class="absolute right-0 top-0 bottom-0 px-6 bg-gray-900 hover:bg-black text-white font-medium transition text-sm cursor-pointer">
                                    Apply Coupon
                                </button>
                            @endif
                        </form>
                        @error('code')
                            <p class="text-red-500 text-xs mt-1 absolute top-full left-0">{{ $message }}</p>
                        @enderror
                        @if(session('error'))
                            <p class="text-red-500 text-xs mt-1 absolute top-full left-0">{{ session('error') }}</p>
                        @endif
                    </div>
                    <form id="remove-coupon-form" action="{{ route('cart.coupon.remove') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>

            </div>

            <!-- Right Column: Cart Total -->
            <div class="w-full lg:w-[400px] flex-shrink-0">
                <div class="border border-gray-200 rounded-lg bg-white p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Cart Total</h2>
                    
                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Subtotal:</span>
                        <span class="font-medium text-gray-900 text-sm">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    @if($discount > 0)
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-900">Discount</span>
                                <span class="text-sm font-bold" style="color: #00B207;">
                                    {{ session('coupon')['type'] == 'percent' ? floatval(session('coupon')['value']) . '%' : session('coupon')['code'] }}
                                </span>
                            </div>
                            <span class="font-black text-lg" style="color: #00B207;">-Rp{{ number_format($discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    
                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Shipping:</span>
                        <span class="font-medium text-gray-900 text-sm">Free</span>
                    </div>

                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">PPN (11%):</span>
                        <span class="font-medium text-gray-900 text-sm">Rp{{ number_format($tax, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex items-center justify-between py-4 mb-2">
                        <span class="text-gray-800 text-sm">Total:</span>
                        <span class="font-bold text-gray-900 text-xl">Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    @auth
                        <a href="{{ route('checkout') }}" class="w-full bg-primary hover:bg-red-700 transition text-white rounded-full flex items-center justify-center font-medium py-3.5 mt-2 cursor-pointer">
                            Proceed to checkout
                        </a>
                    @else
                        <button type="button" onclick="fetch('{{ route('set.intent', ['url' => route('checkout')]) }}').then(() => { document.getElementById('global-login-modal').style.display = 'flex'; })" class="w-full bg-primary hover:bg-red-700 transition text-white rounded-full flex items-center justify-center font-medium py-3.5 mt-2 cursor-pointer">
                            Proceed to checkout
                        </button>
                    @endauth
                </div>
            </div>

        </div>
        @else
        <div class="text-center py-16 bg-white border border-gray-200 rounded-lg">
            <div class="text-gray-300 text-6xl mb-4"><i class="ph ph-shopping-cart"></i></div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
            <p class="text-gray-500 mb-6">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('menu') }}" class="inline-block px-8 py-3 bg-primary text-white rounded-full font-medium hover:bg-primary transition">
                Start Shopping
            </a>
        </div>
        @endif
    </section>

    <script>
        // Mempertahankan posisi scroll setelah reload halaman
        document.addEventListener("DOMContentLoaded", function(event) { 
            var scrollpos = sessionStorage.getItem('scrollpos');
            if (scrollpos) {
                window.scrollTo(0, scrollpos);
                sessionStorage.removeItem('scrollpos');
            }
        });

        window.onbeforeunload = function(e) {
            sessionStorage.setItem('scrollpos', window.scrollY);
        };
    </script>
</x-layout>
