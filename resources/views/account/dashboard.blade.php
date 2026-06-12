<x-account-layout title="Dashboard" active="dashboard" breadcrumb="Dashboard">
    
    <div class="flex flex-col lg:flex-row gap-6 mb-8">
        <!-- User Profile Card -->
        <div class="w-full lg:w-1/2 border border-gray-200 rounded-lg p-8 bg-white flex flex-col items-center text-center">
            <div class="w-24 h-24 bg-gray-200 rounded-full mb-4 overflow-hidden shadow-sm">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=FEE2E2&color=EA4B48&size=128" alt="{{ $user->name }}" class="w-full h-full object-cover">
            </div>
            <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
            <p class="text-gray-500 mb-4 text-sm">Customer</p>
            <a href="{{ route('account.settings') }}" class="text-primary font-bold hover:underline transition">Edit Profile</a>
        </div>

        <!-- Shipping Address Card -->
        <div class="w-full lg:w-1/2 border border-gray-200 rounded-lg p-8 bg-white flex flex-col items-start text-left">
            <p class="text-xs text-gray-400 font-bold tracking-widest uppercase mb-4">Shipping Address</p>
            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $user->name }}</h3>
            <p class="text-gray-500 text-sm mb-4 leading-relaxed">
                <!-- Fallback dummy address since we don't store it yet -->
                4140 Parker Rd. Allentown, New Mexico<br>
                31134
            </p>
            <p class="text-gray-900 font-medium mb-4 text-sm">(671) 555-0110</p>
            <a href="{{ route('account.settings') }}" class="text-primary font-bold hover:underline transition">Edit Address</a>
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
                        <th class="py-4 px-6 font-semibold">Status</th>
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
        @else
        <div class="p-8 text-center text-gray-500">
            No recent orders found.
        </div>
        @endif
    </div>

</x-account-layout>
