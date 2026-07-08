<x-layout.admin>
    <!-- Header Section -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Customers</h1>
            <div class="text-sm font-semibold text-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#C60632] transition">Dashboard</a>
                > <span class="text-gray-500">Customers</span>
            </div>
        </div>
        <button onclick="document.getElementById('addCustomerModal').classList.remove('hidden')"
            class="bg-[#C60632] hover:bg-red-800 transition text-white px-6 py-3 rounded-lg text-sm font-extrabold flex items-center gap-2 shadow-sm">
            <i class="ph ph-plus text-lg"></i> Add Customer
        </button>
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
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-[#C60632] px-6 py-4 rounded-xl mb-6">
            <ul class="list-disc list-inside font-semibold text-[14px]">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Customers List -->
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-extrabold text-gray-900">Customer Base
                <span class="text-sm font-semibold text-gray-400 ml-2">({{ $customers->total() }})</span>
            </h2>
            <form method="GET" action="{{ route('admin.customers.index') }}" class="relative">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search customer..."
                    class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632] w-56">
                <i class="ph ph-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-lg"></i>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 border-b-2 border-gray-100">
                    <tr>
                        <th class="pb-4 px-4 font-bold text-[13px]">Customer</th>
                        <th class="pb-4 px-4 font-bold text-[13px]">Email</th>
                        <th class="pb-4 px-4 font-bold text-[13px]">Joined Date</th>
                        <th class="pb-4 px-4 font-bold text-[13px] text-center">Total Orders</th>
                        <th class="pb-4 px-4 font-bold text-[13px] text-right">Total Spent</th>
                        <th class="pb-4 px-4 font-bold text-[13px] text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50 transition group">
                            <td class="py-5 px-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center text-sm font-bold text-[#C60632] uppercase shadow-sm">
                                    {{ substr($customer->name, 0, 1) }}
                                </div>
                                <span class="font-extrabold text-gray-900 text-[14px]">{{ $customer->name }}</span>
                            </td>
                            <td class="py-5 px-4 font-semibold text-gray-500 text-[13px]">{{ $customer->email }}</td>
                            <td class="py-5 px-4 font-extrabold text-gray-900 text-[13px]">{{ $customer->created_at->format('M jS, Y') }}</td>
                            <td class="py-5 px-4 font-extrabold text-gray-900 text-[14px] text-center">
                                <span class="bg-gray-100 px-3 py-1 rounded-full text-xs">{{ $customer->orders_count }}</span>
                            </td>
                            <td class="py-5 px-4 font-extrabold text-[#C60632] text-[14px] text-right">
                                Rp{{ number_format($customer->total_spent, 0, ',', '.') }}
                            </td>
                            <td class="py-5 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.customers.show', $customer) }}"
                                        class="w-8 h-8 bg-blue-50 hover:bg-blue-100 rounded-full flex items-center justify-center text-blue-600 transition" title="View Details">
                                        <i class="ph ph-eye text-lg"></i>
                                    </a>
                                    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus customer {{ addslashes($customer->name) }}? Semua data order terkait mungkin terpengaruh.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-8 h-8 bg-red-50 hover:bg-red-100 rounded-full flex items-center justify-center text-[#C60632] transition" title="Delete">
                                            <i class="ph ph-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 font-semibold">
                                <i class="ph ph-users text-4xl block mb-2"></i>
                                No customers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
        <div class="mt-6 flex items-center gap-2">
            @if(!$customers->onFirstPage())
                <a href="{{ $customers->previousPageUrl() }}" class="w-9 h-9 border border-gray-300 rounded-lg flex items-center justify-center text-gray-700 font-bold hover:bg-gray-50 transition">
                    <i class="ph ph-caret-left"></i>
                </a>
            @endif
            @foreach($customers->links()->elements as $element)
                @if(is_string($element))
                    <span class="w-9 h-9 flex items-center justify-center text-gray-400 font-bold">{{ $element }}</span>
                @endif
                @if(is_array($element))
                    @foreach($element as $page => $url)
                        @if($page == $customers->currentPage())
                            <span class="w-9 h-9 bg-[#C60632] text-white rounded-lg flex items-center justify-center font-bold shadow-sm text-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-9 h-9 border border-gray-300 rounded-lg flex items-center justify-center text-gray-700 font-bold hover:bg-gray-50 transition text-sm">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if($customers->hasMorePages())
                <a href="{{ $customers->nextPageUrl() }}" class="px-4 h-9 border border-gray-300 rounded-lg flex items-center gap-2 text-gray-700 font-bold hover:bg-gray-50 transition text-sm">
                    NEXT <i class="ph ph-caret-right"></i>
                </a>
            @endif
        </div>
        @endif
    </div>

    <!-- Add Customer Modal -->
    <div id="addCustomerModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between px-8 py-6 border-b border-gray-100">
                <h3 class="text-xl font-extrabold text-gray-900">Add New Customer</h3>
                <button onclick="document.getElementById('addCustomerModal').classList.add('hidden')"
                    class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                    <i class="ph ph-x text-gray-600"></i>
                </button>
            </div>
            <form action="{{ route('admin.customers.store') }}" method="POST" class="px-8 py-6">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]"
                        placeholder="e.g. John Doe">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]"
                        placeholder="e.g. john@email.com">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" required minlength="8"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]"
                        placeholder="Min. 8 characters">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]"
                        placeholder="Repeat password">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('addCustomerModal').classList.add('hidden')"
                        class="flex-1 border border-gray-300 text-gray-700 font-bold py-2.5 rounded-lg text-sm hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="flex-1 bg-[#C60632] hover:bg-red-800 text-white font-bold py-2.5 rounded-lg text-sm transition shadow-sm">
                        Create Customer
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($errors->any())
    <script>document.getElementById('addCustomerModal').classList.remove('hidden');</script>
    @endif

</x-layout.admin>
