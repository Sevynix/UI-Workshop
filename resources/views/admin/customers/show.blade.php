<x-layout.admin>
    <!-- Header Section -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $customer->name }}</h1>
            <div class="text-sm font-semibold text-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#C60632] transition">Dashboard</a>
                > <a href="{{ route('admin.customers.index') }}" class="hover:text-[#C60632] transition">Customers</a>
                > <span class="text-gray-500">{{ $customer->name }}</span>
            </div>
        </div>
        <div class="flex gap-3">
            <button onclick="document.getElementById('editModal').classList.remove('hidden')"
                class="flex items-center gap-2 border border-[#C60632] text-[#C60632] hover:bg-red-50 px-5 py-2.5 rounded-lg text-sm font-extrabold transition">
                <i class="ph ph-pencil-simple"></i> Edit
            </button>
            <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                onsubmit="return confirm('Hapus customer ini? Tindakan tidak bisa dibatalkan.')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="flex items-center gap-2 bg-red-50 hover:bg-red-100 text-[#C60632] px-5 py-2.5 rounded-lg text-sm font-extrabold transition">
                    <i class="ph ph-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center gap-2">
            <i class="ph ph-check-circle text-xl"></i>
            <span class="font-semibold text-[14px]">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-[#C60632] px-6 py-4 rounded-xl mb-6 flex items-center gap-2">
            <i class="ph ph-warning-circle text-xl"></i>
            <span class="font-semibold text-[14px]">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Profile Card -->
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 flex flex-col items-center text-center">
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center text-3xl font-black text-[#C60632] uppercase mb-4 shadow-sm">
                {{ substr($customer->name, 0, 1) }}
            </div>
            <h2 class="text-xl font-extrabold text-gray-900 mb-1">{{ $customer->name }}</h2>
            <p class="text-sm text-gray-500 font-semibold mb-4">{{ $customer->email }}</p>
            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Customer</span>
            <div class="w-full mt-6 pt-6 border-t border-gray-100 text-left space-y-3">
                <div class="flex items-center gap-2 text-sm text-gray-600 font-semibold">
                    <i class="ph ph-calendar-blank text-gray-400"></i>
                    Joined {{ $customer->created_at->format('d M Y') }}
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-600 font-semibold">
                    <i class="ph ph-envelope text-gray-400"></i>
                    {{ $customer->email }}
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4 content-start">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="ph ph-shopping-bag text-blue-600 text-xl"></i>
                </div>
                <div class="text-2xl font-black text-gray-900">{{ $customer->orders_count }}</div>
                <div class="text-sm font-semibold text-gray-500 mt-1">Total Orders</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="ph ph-currency-circle-dollar text-[#C60632] text-xl"></i>
                </div>
                <div class="text-2xl font-black text-[#C60632]">Rp{{ number_format($customer->total_spent, 0, ',', '.') }}</div>
                <div class="text-sm font-semibold text-gray-500 mt-1">Total Spent</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="ph ph-chart-line-up text-green-600 text-xl"></i>
                </div>
                <div class="text-2xl font-black text-gray-900">
                    Rp{{ $customer->orders_count > 0 ? number_format($customer->total_spent / $customer->orders_count, 0, ',', '.') : '0' }}
                </div>
                <div class="text-sm font-semibold text-gray-500 mt-1">Avg. Order Value</div>
            </div>
        </div>
    </div>

    <!-- Order History -->
    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
        <h2 class="text-lg font-extrabold text-gray-900 mb-6">Order History</h2>

        @if($orders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b-2 border-gray-100 text-gray-500">
                        <th class="pb-4 px-2 font-bold text-[13px]">Order ID</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Product</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Date</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Payment</th>
                        <th class="pb-4 px-2 font-bold text-[13px] text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-4 px-2 font-extrabold text-gray-900 text-[13px]">
                            #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="py-4 px-2 font-semibold text-gray-700 text-[13px]">
                            {{ $order->items->first()?->product->name ?? '-' }}
                            @if($order->items->count() > 1)
                                <span class="text-gray-400 text-xs">+{{ $order->items->count() - 1 }} more</span>
                            @endif
                        </td>
                        <td class="py-4 px-2 font-semibold text-gray-500 text-[13px]">
                            {{ $order->created_at->format('d M Y') }}
                        </td>
                        <td class="py-4 px-2 font-semibold text-gray-500 text-[13px]">
                            {{ ucfirst($order->payment_method) }}
                        </td>
                        <td class="py-4 px-2 font-extrabold text-gray-900 text-[13px] text-right">
                            Rp{{ number_format($order->total, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="mt-4 flex items-center gap-2">
            @if(!$orders->onFirstPage())
                <a href="{{ $orders->previousPageUrl() }}" class="w-8 h-8 border border-gray-300 rounded-lg flex items-center justify-center text-gray-700 hover:bg-gray-50 transition text-xs">
                    <i class="ph ph-caret-left"></i>
                </a>
            @endif
            @foreach($orders->links()->elements as $element)
                @if(is_string($element))<span class="px-1 text-gray-400">...</span>@endif
                @if(is_array($element))
                    @foreach($element as $page => $url)
                        @if($page == $orders->currentPage())
                            <span class="w-8 h-8 bg-[#C60632] text-white rounded-lg flex items-center justify-center font-bold text-xs">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-8 h-8 border border-gray-300 rounded-lg flex items-center justify-center text-gray-700 hover:bg-gray-50 transition text-xs">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if($orders->hasMorePages())
                <a href="{{ $orders->nextPageUrl() }}" class="px-3 h-8 border border-gray-300 rounded-lg flex items-center gap-1 text-gray-700 hover:bg-gray-50 transition text-xs font-bold">
                    Next <i class="ph ph-caret-right"></i>
                </a>
            @endif
        </div>
        @endif

        @else
        <div class="py-12 text-center text-gray-400">
            <i class="ph ph-shopping-bag text-4xl block mb-2"></i>
            <p class="font-semibold">No orders yet.</p>
        </div>
        @endif
    </div>

    <!-- Edit Customer Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between px-8 py-6 border-b border-gray-100">
                <h3 class="text-xl font-extrabold text-gray-900">Edit Customer</h3>
                <button onclick="document.getElementById('editModal').classList.add('hidden')"
                    class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                    <i class="ph ph-x text-gray-600"></i>
                </button>
            </div>
            <form action="{{ route('admin.customers.update', $customer) }}" method="POST" class="px-8 py-6">
                @csrf @method('PUT')
                <div style="margin-bottom: 1.5rem;">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $customer->name) }}" required
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}" required
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">New Password <span class="text-gray-400 font-normal">(kosongkan jika tidak ingin ganti)</span></label>
                    <input type="password" name="password" minlength="8"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]"
                        placeholder="Min. 8 characters">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]"
                        placeholder="Repeat new password">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')"
                        class="flex-1 border border-gray-300 text-gray-700 font-bold py-2.5 rounded-lg text-sm hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="flex-1 bg-[#C60632] hover:bg-red-800 text-white font-bold py-2.5 rounded-lg text-sm transition shadow-sm">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($errors->any())
    <script>document.getElementById('editModal').classList.remove('hidden');</script>
    @endif

</x-layout.admin>
