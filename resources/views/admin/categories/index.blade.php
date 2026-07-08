<x-layout.admin>
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Categories</h1>
        <div class="text-sm font-semibold text-gray-700">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#C60632] transition">Dashboard</a>
            > <span class="text-gray-500">Categories</span>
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

    <!-- Categories List & Form -->

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Add New Category Form -->
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 sticky top-8">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6">Add New Category</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[15px] font-extrabold text-gray-900 mb-2">Category Name</label>
                    <input type="text" name="name" placeholder="e.g. Coffee" required class="w-full px-4 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent">
                </div>
                <button type="submit" class="w-full bg-[#C60632] hover:bg-red-800 transition text-white px-6 py-3.5 rounded-xl text-sm font-extrabold uppercase tracking-wider shadow-sm">
                    Add Category
                </button>
            </form>
        </div>

        <!-- Categories List -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6">Category List</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="text-gray-500 border-b-2 border-gray-100">
                        <tr>
                            <th class="pb-4 px-4 font-bold text-[13px]">Category Name</th>
                            <th class="pb-4 px-4 font-bold text-[13px]">Slug</th>
                            <th class="pb-4 px-4 font-bold text-[13px] text-center">Products Count</th>
                            <th class="pb-4 px-4 font-bold text-[13px] text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" x-data="{ editingId: null }">
                        @forelse($categories as $category)
                            <tr class="hover:bg-gray-50 transition group">
                                <td class="py-5 px-4 font-extrabold text-gray-900 text-[14px]">
                                    <div x-show="editingId !== {{ $category->id }}">{{ $category->name }}</div>
                                    <form x-show="editingId === {{ $category->id }}" action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $category->name }}" class="border border-gray-400 rounded px-2 py-1 text-sm w-32 focus:outline-none focus:ring-1 focus:ring-[#C60632]">
                                        <button type="submit" class="bg-green-600 text-white px-2 py-1 rounded text-xs font-bold">Save</button>
                                        <button type="button" @click="editingId = null" class="bg-gray-400 text-white px-2 py-1 rounded text-xs font-bold">Cancel</button>
                                    </form>
                                </td>
                                <td class="py-5 px-4 font-semibold text-gray-500 text-[13px]">{{ $category->slug }}</td>
                                <td class="py-5 px-4 font-extrabold text-gray-900 text-[14px] text-center">
                                    <span class="bg-gray-100 px-3 py-1 rounded-full text-xs">{{ $category->products_count }}</span>
                                </td>
                                <td class="py-5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2" x-show="editingId !== {{ $category->id }}">
                                        <button type="button" @click="editingId = {{ $category->id }}" class="w-8 h-8 bg-blue-50 hover:bg-blue-100 rounded-full flex items-center justify-center text-blue-600 transition">
                                            <i class="ph ph-pencil-simple text-lg"></i>
                                        </button>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')" class="w-8 h-8 bg-red-50 hover:bg-red-100 rounded-full flex items-center justify-center text-[#C60632] transition">
                                                <i class="ph ph-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-500 font-semibold">No categories found. Start by adding one!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.admin>
