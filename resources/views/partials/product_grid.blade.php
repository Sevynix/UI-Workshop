<div id="product-grid-container">
    <!-- Active Filters -->
    <div class="flex justify-between items-center text-sm mb-2">
        <div class="flex items-center gap-2">
            <span class="text-gray-500">Active Filters:</span>
            <span class="flex items-center gap-1 font-medium text-gray-900 bg-gray-50 px-2 py-1 rounded" id="active-filters-label">{{ $activeFilters ?? 'All Products' }}</span>
        </div>
        <div class="text-gray-500 font-medium">
            <span class="text-gray-900 font-bold">{{ method_exists($products, 'total') ? $products->total() : $products->count() }}</span> Results found.
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6 mb-16">
        @forelse($products as $product)
            <div class="rounded-xl overflow-hidden border border-gray-200">
                <x-product-card 
                    id="{{ $product->id }}"
                    name="{{ $product->name }}" 
                    price="Rp{{ number_format($product->price, 0, ',', '.') }}" 
                    oldPrice="{{ $product->old_price ? 'Rp'.number_format($product->old_price, 0, ',', '.') : null }}" 
                    discount="{{ $product->discount_label }}" 
                    image="{{ $product->image_url }}" 
                    rating="{{ $product->rating }}" 
                    stock="{{ $product->stock }}"
                />
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                <i class="ph ph-shopping-bag text-4xl mb-3"></i>
                <p>No products found matching your filters.</p>
            </div>
        @endforelse
    </div>

    @if(method_exists($products, 'links') && $products->hasPages())
        <div class="mt-8 pagination-wrapper">
            {{ $products->links() }}
        </div>
    @endif
</div>
