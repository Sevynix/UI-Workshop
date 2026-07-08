<x-account-layout title="Dashboard" active="dashboard" breadcrumb="Dashboard">
    
    <div class="flex flex-col lg:flex-row gap-6 mb-8">
        <!-- User Profile Card -->
        <div class="w-full border border-gray-200 rounded-lg p-8 bg-white flex flex-col items-center text-center">
            <div class="w-24 h-24 bg-gray-200 rounded-full mb-4 overflow-hidden shadow-sm">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=FEE2E2&color=EA4B48&size=128" alt="{{ $user->name }}" class="w-full h-full object-cover">
            </div>
            <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
            <p class="text-gray-500 mb-4 text-sm">Customer</p>
            <a href="{{ route('account.settings') }}" class="text-primary font-bold hover:underline transition">Edit Profile</a>
        </div>
    </div>

    <!-- Recent Order History -->
    <div class="border border-gray-200 rounded-lg bg-white overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">Recent Order History</h3>
            <a href="{{ route('account.orders') }}" class="text-primary font-bold hover:underline transition text-sm">View All</a>
        </div>
        
        @if($recentOrders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">Order ID</th>
                        <th class="py-4 px-6 font-semibold">Date</th>
                        <th class="py-4 px-6 font-semibold">Total</th>
                        <th class="py-4 px-6 font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($recentOrders as $order)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-4 px-6 text-gray-900 font-medium">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-6 text-gray-600">{{ $order->created_at->format('d M, Y') }}</td>
                        <td class="py-4 px-6 text-gray-900 font-medium">
                            Rp{{ number_format($order->total, 0, ',', '.') }} 
                            <span class="text-gray-400 font-normal">({{ $order->items->sum('quantity') ?? 0 }} Products)</span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('account.order_detail', $order->id) }}" class="text-primary font-medium hover:underline transition">View Details</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-8 text-center text-gray-500">
            No recent orders found.
        </div>
        @endif
    </div>

</x-account-layout>
