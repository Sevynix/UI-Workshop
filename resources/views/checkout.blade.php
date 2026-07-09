<x-layout title="Checkout - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <a href="{{ route('menu') }}" class="hover:text-white transition">Menu</a>
                <i class="ph ph-caret-right text-xs"></i>
                <a href="{{ route('cart') }}" class="hover:text-white transition">Cart</a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">Checkout</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl py-12 mb-8">
        <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            @csrf
            
            <!-- Left Column: Delivery Information -->
            <div class="lg:col-span-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Delivery Information</h2>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" placeholder="Your full name" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengantaran Lengkap</label>
                    <textarea name="address" rows="3" placeholder="Alamat lengkap tujuan pengiriman" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required></textarea>
                </div>

                <div class="mb-10">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP / WhatsApp</label>
                    <input type="tel" name="phone" placeholder="Phone number" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-6">Additional Info</h2>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Order Notes (Optional)</label>
                    <textarea name="notes" rows="4" placeholder="Notes about your order, e.g. special notes for delivery" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900"></textarea>
                </div>

            </div>

            <!-- Right Column: Order Summary -->
            <div class="lg:col-span-4">
                <div class="border border-gray-200 rounded-lg bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>
                    
                    <!-- Items -->
                    <div class="flex flex-col gap-4 mb-6 pb-6 border-b border-gray-100 max-h-60 overflow-y-auto pr-2">
                        @foreach($cart as $id => $item)
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-[#F2F2F2] rounded flex items-center justify-center p-1 flex-shrink-0">
                                    <img src="{{ \Illuminate\Support\Str::startsWith($item['image'], 'images/') ? asset($item['image']) : asset('images/product/' . $item['image']) }}" class="max-h-full mix-blend-multiply">
                                </div>
                                <span class="text-gray-700 text-sm font-medium">{{ $item['name'] }} <span class="text-gray-500">x{{ $item['quantity'] }}</span></span>
                            </div>
                            <span class="text-gray-900 font-medium text-sm">Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Subtotal:</span>
                        <span class="font-medium text-gray-900 text-sm">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    @if(isset($discount) && $discount > 0)
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-900">Discount</span>
                                @if(session('coupon'))
                                    <span class="text-sm font-bold" style="color: #00B207;">
                                        {{ session('coupon')['type'] == 'percent' ? floatval(session('coupon')['value']) . '%' : session('coupon')['code'] }}
                                    </span>
                                @endif
                            </div>
                            <span class="font-black text-lg" style="color: #00B207;">-Rp{{ number_format($discount, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Shipping:</span>
                        <span class="font-medium text-gray-900 text-sm">Free</span>
                    </div>
                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">PPN:</span>
                        <span class="font-medium text-gray-900 text-sm">Rp{{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between py-4 mb-6">
                        <span class="text-gray-800 text-sm">Total:</span>
                        <span class="font-bold text-gray-900 text-xl">Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <!-- Payment Method -->
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Method</h3>
                    <div class="flex flex-col gap-3 mb-8">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input type="radio" name="payment_method" value="Cash on Delivery" class="peer appearance-none w-5 h-5 border-2 border-gray-300 rounded-full checked:border-primary transition-colors cursor-pointer" checked>
                                <div class="w-2.5 h-2.5 bg-primary rounded-full absolute opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></div>
                            </div>
                            <span class="text-sm text-gray-700 group-hover:text-primary transition font-medium">Cash on Delivery (COD)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input type="radio" name="payment_method" value="QRIS" class="peer appearance-none w-5 h-5 border-2 border-gray-300 rounded-full checked:border-primary transition-colors cursor-pointer">
                                <div class="w-2.5 h-2.5 bg-primary rounded-full absolute opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></div>
                            </div>
                            <span class="text-sm text-gray-700 group-hover:text-primary transition font-medium">QRIS (All E-Wallet & Bank)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input type="radio" name="payment_method" value="E-Wallet" class="peer appearance-none w-5 h-5 border-2 border-gray-300 rounded-full checked:border-primary transition-colors cursor-pointer">
                                <div class="w-2.5 h-2.5 bg-primary rounded-full absolute opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></div>
                            </div>
                            <span class="text-sm text-gray-700 group-hover:text-primary transition font-medium">GoPay / OVO / Dana / ShopeePay</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input type="radio" name="payment_method" value="Virtual Account" class="peer appearance-none w-5 h-5 border-2 border-gray-300 rounded-full checked:border-primary transition-colors cursor-pointer">
                                <div class="w-2.5 h-2.5 bg-primary rounded-full absolute opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></div>
                            </div>
                            <span class="text-sm text-gray-700 group-hover:text-primary transition font-medium">Virtual Account (BCA/Mandiri/BRI/BNI)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input type="radio" name="payment_method" value="Credit Card" class="peer appearance-none w-5 h-5 border-2 border-gray-300 rounded-full checked:border-primary transition-colors cursor-pointer">
                                <div class="w-2.5 h-2.5 bg-primary rounded-full absolute opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></div>
                            </div>
                            <span class="text-sm text-gray-700 group-hover:text-primary transition font-medium">Credit / Debit Card</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-red-700 transition text-white rounded-full flex items-center justify-center font-bold py-3.5 shadow-lg shadow-red-200 cursor-pointer">
                        Place Order
                    </button>
                </div>
            </div>

        </form>
    </section>

</x-layout>
