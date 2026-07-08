<x-layout.admin>
    <!-- Header Section -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">All Products</h1>
            <div class="text-sm font-semibold text-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#C60632] transition">Dashboard</a>
                > <span class="text-gray-500">All Products</span>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.products.create') }}" class="bg-[#C60632] hover:bg-red-800 transition text-white px-6 py-3 rounded-lg text-sm font-extrabold flex items-center gap-2 shadow-sm">
                <i class="ph ph-plus-circle text-lg"></i>
                ADD NEW PRODUCT
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-8">
            <ul class="list-disc list-inside font-semibold text-[14px]">
                <li>{{ session('success') }}</li>
            </ul>
        </div>
    @endif

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        @forelse($products as $product)
            <div onclick="window.location='{{ route('admin.products.edit', $product) }}'" class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col h-full cursor-pointer hover:shadow-md hover:-translate-y-1 transition duration-300">
                <!-- Top Info -->
                <div class="flex justify-between items-start mb-6">
                    <div class="flex gap-4">
                        <div class="w-16 h-16 bg-gray-100 rounded-xl p-2 flex items-center justify-center flex-shrink-0 text-gray-400">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                            @else
                                <i class="ph ph-coffee text-3xl"></i>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-extrabold text-gray-900 text-[15px] leading-tight mb-1">{{ $product->name }}</h3>
                            <div class="text-sm font-semibold text-gray-500 mb-2">{{ $product->category->name ?? 'Sneaker' }}</div>
                            <div class="font-extrabold text-gray-900 text-sm">Rp{{ number_format($product->price, 2, ',', '.') }}</div>
                        </div>
                    </div>
                    <a href="{{ route('admin.products.edit', $product) }}" class="w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center text-gray-500 transition">
                        <i class="ph ph-dots-three text-xl"></i>
                    </a>
                </div>

                <!-- Description -->
                <div class="mb-6 flex-grow">
                    <h4 class="font-extrabold text-gray-900 text-sm mb-2">Description</h4>
                    <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                        {{ Str::limit($product->description ?? '-', 80) }}
                    </p>
                </div>

                <!-- Stats Footer -->
                <div class="border border-gray-200 rounded-xl p-4">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-[13px] font-bold text-gray-800">Sales</span>
                        <div class="flex items-center gap-1 text-[13px] font-extrabold text-gray-600">
                            <i class="ph ph-arrow-up text-orange-400 font-bold"></i> {{ $product->sales_count ?? 1269 }}
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] font-bold text-gray-800">Remaining Products</span>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                <div class="bg-orange-400 h-full w-[40%] rounded-full"></div>
                            </div>
                            <span class="text-[13px] font-extrabold text-gray-600">{{ $product->stock ?? 1269 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-10 text-gray-500 font-semibold">
                No products found.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="flex items-center gap-2 mb-8">
        {{-- Previous Page Link --}}
        @if (!$products->onFirstPage())
            <a href="{{ $products->previousPageUrl() }}" class="w-10 h-10 border border-gray-300 rounded-lg flex items-center justify-center text-gray-700 font-bold hover:bg-gray-50 transition">
                <i class="ph ph-caret-left"></i>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($products->links()->elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="w-10 h-10 flex items-center justify-center text-gray-500 font-bold">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $products->currentPage())
                        <span class="w-10 h-10 bg-[#C60632] text-white rounded-lg flex items-center justify-center font-bold shadow-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-10 h-10 border border-gray-300 rounded-lg flex items-center justify-center text-gray-700 font-bold hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($products->hasMorePages())
            <a href="{{ $products->nextPageUrl() }}" class="px-4 h-10 border border-gray-300 rounded-lg flex items-center gap-2 text-gray-700 font-bold hover:bg-gray-50 transition text-sm">
                NEXT <i class="ph ph-caret-right"></i>
            </a>
        @endif
    </div>
    @endif
</x-layout.admin>
