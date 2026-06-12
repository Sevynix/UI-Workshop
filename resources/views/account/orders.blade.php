<x-account-layout title="Order History" active="orders" breadcrumb="Order History">
    
    <div class="border border-gray-200 rounded-lg bg-white overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Order History</h3>
        </div>
        
        @if($orders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">Order ID</th>
                        <th class="py-4 px-6 font-semibold">Date</th>
                        <th class="py-4 px-6 font-semibold">Total</th>
                        <th class="py-4 px-6 font-semibold">Status</th>
                        <th class="py-4 px-6 font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($orders as $order)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-4 px-6 text-gray-900 font-medium">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-6 text-gray-600">{{ $order->created_at->format('d M, Y') }}</td>
                        <td class="py-4 px-6 text-gray-900 font-medium">
                            Rp{{ number_format($order->total, 0, ',', '.') }} 
                            <span class="text-gray-400 font-normal">({{ $order->items->sum('quantity') ?? 0 }} Products)</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs font-semibold">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('account.order_detail', $order->id) }}" class="text-primary font-medium hover:underline transition">View Details</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-6 border-t border-gray-100 flex justify-center">
            {{ $orders->links('pagination::tailwind') }}
        </div>
        
        @else
        <div class="p-12 text-center flex flex-col items-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-4">
                <i class="ph ph-shopping-bag text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No orders found</h3>
            <p class="text-gray-500 mb-6">You haven't placed any orders yet.</p>
            <a href="{{ route('menu') }}" class="px-6 py-2.5 bg-primary hover:bg-red-700 text-white font-medium rounded-full transition">Start Shopping</a>
        </div>
        @endif
    </div>

</x-account-layout>
