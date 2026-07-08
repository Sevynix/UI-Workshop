<x-layout.admin>
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Coupons</h1>
        <div class="text-sm font-semibold text-gray-700">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#C60632] transition">Dashboard</a>
            > <span class="text-gray-500">Coupons</span>
        </div>
    </div>

    <!-- Error/Success Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-8">
            <ul class="list-disc list-inside font-semibold text-[14px]">
                <li>{{ session('success') }}</li>
            </ul>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-[#C60632] px-6 py-4 rounded-xl mb-8">
            <ul class="list-disc list-inside font-semibold text-[14px]">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start" x-data="{ 
        editing: false, 
        id: '', 
        code: '', 
        type: 'percent', 
        value: '', 
        isActive: true,
        
        edit(coupon) {
            this.editing = true;
            this.id = coupon.id;
            this.code = coupon.code;
            this.type = coupon.type;
            this.value = coupon.value;
            this.isActive = coupon.is_active;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        
        cancel() {
            this.editing = false;
            this.id = '';
            this.code = '';
            this.type = 'percent';
            this.value = '';
            this.isActive = true;
        }
    }">
        <!-- Add New Coupon Form -->
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 sticky top-8">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6" x-text="editing ? 'Edit Coupon' : 'Create New Coupon'"></h2>
            <form :action="editing ? '{{ route('admin.coupons.index') }}/' + id : '{{ route('admin.coupons.store') }}'" method="POST" class="space-y-6">
                @csrf
                <template x-if="editing">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <div>
                    <label class="block text-[15px] font-extrabold text-gray-900 mb-2">Coupon Code</label>
                    <input type="text" name="code" x-model="code" placeholder="e.g. MOFE10" required class="w-full px-4 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent uppercase">
                </div>
                
                <div>
                    <label class="block text-[15px] font-extrabold text-gray-900 mb-2">Discount Type</label>
                    <div class="relative">
                        <select name="type" x-model="type" class="w-full appearance-none px-4 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent">
                            <option value="percent">Percentage (%)</option>
                            <option value="fixed">Fixed Amount (Rp)</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="ph ph-caret-down"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[15px] font-extrabold text-gray-900 mb-2">Value</label>
                    <input type="number" step="0.01" name="value" x-model="value" placeholder="e.g. 10" required class="w-full px-4 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent">
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="isActive" value="1" x-model="isActive" class="w-5 h-5 rounded border-gray-400 text-[#C60632] focus:ring-[#C60632]">
                    <label for="isActive" class="text-[15px] font-extrabold text-gray-900">Active Status</label>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-[#C60632] hover:bg-red-800 transition text-white px-6 py-3.5 rounded-xl text-sm font-extrabold uppercase tracking-wider shadow-sm" x-text="editing ? 'Update Coupon' : 'Create Coupon'"></button>
                    <button type="button" x-show="editing" @click="cancel" class="flex-1 bg-gray-200 hover:bg-gray-300 transition text-gray-800 px-6 py-3.5 rounded-xl text-sm font-extrabold uppercase tracking-wider shadow-sm">Cancel</button>
                </div>
            </form>
        </div>

        <!-- Coupons List -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6">Coupon List</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="text-gray-500 border-b-2 border-gray-100">
                        <tr>
                            <th class="pb-4 px-4 font-bold text-[13px]">Code</th>
                            <th class="pb-4 px-4 font-bold text-[13px]">Discount</th>
                            <th class="pb-4 px-4 font-bold text-[13px]">Status</th>
                            <th class="pb-4 px-4 font-bold text-[13px] text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" x-data="{ editingId: null }">
                        @forelse($coupons as $coupon)
                            <tr class="hover:bg-gray-50 transition group">
                                <td class="py-5 px-4 font-extrabold text-gray-900 text-[14px]">
                                    <div class="flex items-center gap-2">
                                        <i class="ph ph-ticket text-[#C60632] text-lg"></i>
                                        {{ $coupon->code }}
                                    </div>
                                </td>
                                <td class="py-5 px-4 font-extrabold text-gray-900 text-[14px]">
                                    @if($coupon->type == 'percent')
                                        {{ rtrim(rtrim($coupon->value, '0'), '.') }}% OFF
                                    @else
                                        Rp{{ number_format($coupon->value, 0, ',', '.') }} OFF
                                    @endif
                                </td>
                                <td class="py-5 px-4">
                                    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" x-ref="statusForm{{ $coupon->id }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="code" value="{{ $coupon->code }}">
                                        <input type="hidden" name="type" value="{{ $coupon->type }}">
                                        <input type="hidden" name="value" value="{{ $coupon->value }}">
                                        <button type="submit" name="is_active" value="{{ $coupon->is_active ? 0 : 1 }}" class="{{ $coupon->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }} px-3 py-1 rounded-full text-xs font-bold hover:opacity-80 transition">
                                            {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="py-5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click="edit({{ json_encode(['id' => $coupon->id, 'code' => $coupon->code, 'type' => $coupon->type, 'value' => $coupon->value, 'is_active' => (bool)$coupon->is_active]) }})" class="w-8 h-8 bg-blue-50 hover:bg-blue-100 rounded-full flex items-center justify-center text-blue-600 transition">
                                            <i class="ph ph-pencil-simple text-lg"></i>
                                        </button>
                                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this coupon?')" class="w-8 h-8 bg-red-50 hover:bg-red-100 rounded-full flex items-center justify-center text-[#C60632] transition">
                                                <i class="ph ph-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-500 font-semibold">No coupons found. Create your first promo code!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.admin>
