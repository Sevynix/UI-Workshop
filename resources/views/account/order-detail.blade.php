<x-account-layout title="Order Details #{{ $order->id }}" active="orders" breadcrumb="Order History > Order Details">
    
    <div class="border border-gray-200 rounded-lg bg-white overflow-hidden mb-6">
        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <h3 class="text-lg font-bold text-gray-900">Order Details</h3>
                <span class="text-gray-400">•</span>
                <span class="text-gray-600 text-sm">{{ $order->created_at->format('F d, Y') }}</span>
                <span class="text-gray-400">•</span>
                <span class="text-gray-600 text-sm">{{ $order->items->sum('quantity') }} Products</span>
            </div>
            <a href="{{ route('account.orders') }}" class="text-primary font-bold hover:underline transition text-sm">Back to List</a>
        </div>
        
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Shipping Address -->
            <div class="col-span-1 md:col-span-1 border border-gray-200 rounded-lg p-6 flex flex-col">
                <h4 class="text-xs text-gray-400 font-bold tracking-widest uppercase mb-4 border-b border-gray-100 pb-2">Shipping Address</h4>
                <h3 class="text-base font-bold text-gray-900 mb-2">{{ $order->name }}</h3>
                <p class="text-gray-500 text-sm mb-4 leading-relaxed flex-grow">
                    {{ $order->address ?? 'No address provided' }}
                </p>
                <div class="mt-auto">
                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Phone</p>
                    <p class="text-gray-900 font-medium text-sm">{{ $order->phone ?? '-' }}</p>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-span-1 md:col-span-1 border border-gray-200 rounded-lg p-6 flex flex-col bg-gray-50">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase mb-1">Order ID:</p>
                        <p class="text-gray-900 font-bold text-sm">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase mb-1">Payment Method:</p>
                        <p class="text-gray-900 font-bold text-sm">{{ ucfirst($order->payment_method) }}</p>
                    </div>
                </div>

                <div class="space-y-3 mt-auto">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal:</span>
                        <span class="text-gray-900 font-medium">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Discount:</span>
                        <span class="text-gray-900 font-medium">0%</span>
                    </div>
                    <div class="flex justify-between text-sm pb-3 border-b border-gray-200">
                        <span class="text-gray-500">Shipping:</span>
                        <span class="text-gray-900 font-medium">Free</span>
                    </div>
                    <div class="flex justify-between items-center pt-1">
                        <span class="text-gray-900 font-bold">Total</span>
                        <span class="text-primary font-bold text-xl">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Tracker -->
        <div class="p-8 border-t border-gray-100 flex flex-col items-center">
            @php
                $statusMap = ['pending' => 1, 'processing' => 2, 'shipping' => 3, 'delivered' => 4];
                $currentStep = $statusMap[$order->status] ?? 1;
            @endphp
            <div class="w-full max-w-3xl relative flex items-center justify-between">
                
                <!-- Line background -->
                <div class="absolute top-1/2 left-0 right-0 h-1 bg-gray-200 -translate-y-1/2 z-0"></div>
                <!-- Line Progress -->
                <div class="absolute top-1/2 left-0 h-1 bg-primary -translate-y-1/2 z-0 transition-all duration-500" style="width: {{ ($currentStep - 1) * 33.33 }}%;"></div>

                <!-- Steps -->
                @foreach(['Order received', 'Processing', 'On the way', 'Delivered'] as $index => $stepName)
                    @php $stepNum = $index + 1; @endphp
                    <div class="relative z-10 flex flex-col items-center gap-3 bg-white px-2">
                        @if($stepNum < $currentStep)
                            <!-- Completed -->
                            <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold shadow-md">
                                <i class="ph-bold ph-check text-lg"></i>
                            </div>
                            <span class="text-primary font-semibold text-sm">{{ $stepName }}</span>
                        @elseif($stepNum == $currentStep)
                            <!-- Current -->
                            <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm shadow-md ring-4 ring-red-100">
                                0{{ $stepNum }}
                            </div>
                            <span class="text-gray-900 font-bold text-sm">{{ $stepName }}</span>
                        @else
                            <!-- Upcoming -->
                            <div class="w-10 h-10 rounded-full bg-white border-2 border-dashed border-gray-300 text-gray-400 flex items-center justify-center font-bold text-sm">
                                0{{ $stepNum }}
                            </div>
                            <span class="text-gray-400 font-medium text-sm">{{ $stepName }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Order Items Table -->
        <div class="overflow-x-auto border-t border-gray-100">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="py-3 px-6 font-semibold">Product</th>
                        <th class="py-3 px-6 font-semibold">Price</th>
                        <th class="py-3 px-6 font-semibold">Quantity</th>
                        <th class="py-3 px-6 font-semibold">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($order->items as $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-4 px-6 flex items-center gap-4">
                            <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center p-2 flex-shrink-0">
                                @php
                                    // Normally we would have the product relationship. 
                                    // Here we just fetch the product image if product_id is available.
                                    $product = \App\Models\Product::find($item->product_id);
                                @endphp
                                @if($product && $product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $item->product_name }}" class="max-w-full max-h-full object-contain mix-blend-multiply">
                                @else
                                    <i class="ph ph-coffee text-2xl text-gray-400"></i>
                                @endif
                            </div>
                            <span class="font-medium text-gray-900">{{ $item->product_name }}</span>
                        </td>
                        <td class="py-4 px-6 text-gray-600">
                            Rp{{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 text-gray-900 font-medium">
                            x{{ $item->quantity }}
                        </td>
                        <td class="py-4 px-6 text-gray-900 font-bold">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-account-layout>
