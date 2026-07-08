<x-layout title="Menu - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">Menu</span>
            </div>
        </div>
    </div>

    <!-- Sale of the Month Banner -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mt-10 mb-8 text-center">
        <div class="inline-block rounded-2xl overflow-hidden shadow-sm max-w-full">
            <img src="{{ asset('images/banner/14.png') }}" alt="Sale of the Month" class="max-w-full h-auto">
        </div>
    </section>

    <!-- Filters and Sorting -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mb-8">
        <form id="filterForm">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 border-b border-gray-100 pb-6 mb-4">
                
                <!-- Left Filters -->
                <div class="flex flex-wrap gap-3 w-full md:w-auto">
                    <div class="relative">
                        <select name="category" class="appearance-none bg-white border border-gray-200 text-gray-700 py-2.5 pl-4 pr-10 rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary w-full md:w-48">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <i class="ph ph-caret-down"></i>
                        </div>
                    </div>

                    <div class="relative">
                        <select name="price" class="appearance-none bg-white border border-gray-200 text-gray-700 py-2.5 pl-4 pr-10 rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary w-full md:w-40">
                            <option value="">All Prices</option>
                            <option value="under_50">Under Rp 50.000</option>
                            <option value="50_to_100">Rp 50.000 - Rp 100.000</option>
                            <option value="over_100">Over Rp 100.000</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <i class="ph ph-caret-down"></i>
                        </div>
                    </div>

                    <div class="relative">
                        <select name="rating" class="appearance-none bg-white border border-gray-200 text-gray-700 py-2.5 pl-4 pr-10 rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary w-full md:w-40">
                            <option value="">All Ratings</option>
                            <option value="4">4+ Stars</option>
                            <option value="5">5 Stars</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <i class="ph ph-caret-down"></i>
                        </div>
                    </div>
                </div>

                <!-- Right Sort & Show -->
                <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                    <div class="relative">
                        <select name="sort" class="appearance-none bg-white border border-gray-200 text-gray-700 py-2.5 pl-4 pr-10 rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                            <option value="latest">Sort by: Latest</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <i class="ph ph-caret-down"></i>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <select name="show" class="appearance-none bg-white border border-gray-200 text-gray-700 py-2.5 pl-4 pr-10 rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                            <option value="16">Show: 16</option>
                            <option value="32">Show: 32</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <i class="ph ph-caret-down"></i>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </section>

    <!-- Product Grid -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl mb-16" id="product-list-wrapper">
        @include('partials.product_grid')
    </section>

    <!-- AJAX Script -->
    <script>
        document.getElementById('filterForm').addEventListener('change', function(e) {
            const form = e.target.closest('form');
            const url = new URL(window.location.href);
            const formData = new FormData(form);
            
            for (const [key, value] of formData) {
                if(value) {
                    url.searchParams.set(key, value);
                } else {
                    url.searchParams.delete(key);
                }
            }

            const wrapper = document.getElementById('product-list-wrapper');
            wrapper.style.opacity = '0.5';

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.text())
            .then(html => {
                wrapper.innerHTML = html;
                wrapper.style.opacity = '1';
                window.history.pushState({}, '', url);
            })
            .catch(err => {
                console.error('Failed to fetch products', err);
                wrapper.style.opacity = '1';
            });
        });
    </script>

</x-layout>
