<x-layout.admin>
    <!-- Header Section -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Orders List</h1>
            <div class="text-sm font-semibold text-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#C60632] transition">Dashboard</a>
                > <span class="text-gray-500">Order List</span>
            </div>
        </div>
        <div class="flex items-center gap-2 text-sm font-bold bg-white px-4 py-2.5 rounded shadow-sm border border-gray-100">
            <i class="ph ph-calendar-blank text-lg text-[#C60632]"></i>
            {{ now()->startOfMonth()->format('M d, Y') }} – {{ now()->format('M d, Y') }}
        </div>
    </div>

    <!-- Recent Purchases Table -->
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-[17px] font-extrabold text-gray-900">Recent Purchases</h2>
            <button class="text-gray-400 hover:text-gray-600"><i class="ph ph-dots-three-vertical text-xl font-bold"></i></button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 border-b-2 border-gray-100">
                    <tr>
                        <th class="pb-4 px-2 w-10"><input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-[#C60632] focus:ring-[#C60632]"></th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Product</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Order ID</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Date</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Payment Method</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Customer Name</th>
                        <th class="pb-4 px-2 font-bold text-[13px] text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-5 px-2"><input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-[#C60632] focus:ring-[#C60632]"></td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $order->items->first()?->product->name ?? 'Product Name' }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $order->created_at->format('M jS, Y') }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ ucfirst($order->payment_method) }}</td>
                            <td class="py-5 px-2 flex items-center gap-3">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600 uppercase shadow-sm">
                                    {{ substr($order->user->name ?? 'C', 0, 1) }}
                                </div>
                                <span class="font-extrabold text-gray-900 text-[13px]">{{ $order->user->name ?? 'Customer' }}</span>
                            </td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px] text-right">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <!-- Mock Data based on design -->
                        @foreach([
                            ['product' => 'Adidas Ultra boost', 'id' => '25421', 'date' => 'Jan 8th,2022', 'payment' => 'PayPal', 'name' => 'Bessie Cooper', 'status' => 'Delivered', 'color' => 'bg-[#3b82f6]', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25421', 'date' => 'Jan 8th,2022', 'payment' => 'Pioneer', 'name' => 'Bessie Cooper', 'status' => 'Canceled', 'color' => 'bg-orange-400', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25421', 'date' => 'Jan 8th,2022', 'payment' => 'Cash', 'name' => 'Bessie Cooper', 'status' => 'Delivered', 'color' => 'bg-[#3b82f6]', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25421', 'date' => 'Jan 8th,2022', 'payment' => 'PayPal', 'name' => 'Bessie Cooper', 'status' => 'Canceled', 'color' => 'bg-orange-400', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25421', 'date' => 'Jan 8th,2022', 'payment' => 'Cash', 'name' => 'Bessie Cooper', 'status' => 'Delivered', 'color' => 'bg-[#3b82f6]', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25421', 'date' => 'Jan 8th,2022', 'payment' => 'Pioneer', 'name' => 'Bessie Cooper', 'status' => 'Canceled', 'color' => 'bg-orange-400', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25421', 'date' => 'Jan 8th,2022', 'payment' => 'Cash', 'name' => 'Bessie Cooper', 'status' => 'Delivered', 'color' => 'bg-[#3b82f6]', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25421', 'date' => 'Jan 8th,2022', 'payment' => 'PayPal', 'name' => 'Bessie Cooper', 'status' => 'Delivered', 'color' => 'bg-[#3b82f6]', 'amount' => 'Rp2.000.000'],
                        ] as $mock)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-5 px-2"><input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-[#C60632] focus:ring-[#C60632]"></td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $mock['product'] }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]"><a href="#" class="hover:text-[#C60632] transition">#{{ $mock['id'] }}</a></td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $mock['date'] }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $mock['payment'] }}</td>
                            <td class="py-5 px-2 flex items-center gap-3">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600 uppercase shadow-sm">
                                    {{ substr($mock['name'], 0, 1) }}
                                </div>
                                <span class="font-extrabold text-gray-900 text-[13px]">{{ $mock['name'] }}</span>
                            </td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px] text-right">{{ $mock['amount'] }}</td>
                        </tr>
                        @endforeach
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="flex items-center gap-2 mb-8">
        {{-- Previous Page Link --}}
        @if(!$orders->onFirstPage())
            <a href="{{ $orders->previousPageUrl() }}" class="w-10 h-10 border border-gray-300 rounded-lg flex items-center justify-center text-gray-700 font-bold hover:bg-gray-50 transition">
                <i class="ph ph-caret-left"></i>
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach($orders->links()->elements as $element)
            @if(is_string($element))
                <span class="w-10 h-10 flex items-center justify-center text-gray-500 font-bold">{{ $element }}</span>
            @endif
            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $orders->currentPage())
                        <span class="w-10 h-10 bg-[#C60632] text-white rounded-lg flex items-center justify-center font-bold shadow-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-10 h-10 border border-gray-300 rounded-lg flex items-center justify-center text-gray-700 font-bold hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if($orders->hasMorePages())
            <a href="{{ $orders->nextPageUrl() }}" class="px-4 h-10 border border-gray-300 rounded-lg flex items-center gap-2 text-gray-700 font-bold hover:bg-gray-50 transition text-sm">
                NEXT <i class="ph ph-caret-right"></i>
            </a>
        @endif
    </div>
    @endif
</x-layout.admin>
