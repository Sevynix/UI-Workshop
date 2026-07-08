@props([
    'id',
    'name',
    'price',
    'oldPrice' => null,
    'discount' => null,
    'image' => null,
    'rating' => 5,
    'stock' => 100
])

<div class="group bg-white hover:shadow-lg transition flex flex-col relative h-full">
    
    @if($discount)
        <div class="absolute top-3 left-3 bg-primary text-white text-xs font-bold px-2 py-1 rounded z-10">
            {{ $discount }}
        </div>
    @endif

    <a href="{{ route('details', $id) }}" class="bg-gray-100 flex items-center justify-center p-6 h-64 relative cursor-pointer block">
        @if($image)
            <img src="{{ $image }}" alt="{{ $name }}" class="max-h-full object-contain mix-blend-multiply drop-shadow-md group-hover:scale-105 transition duration-300">
        @else
            <div class="text-gray-400 text-4xl"><i class="ph ph-coffee"></i></div>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-grow justify-between">
        <div>
            <a href="{{ route('details', $id) }}" class="hover:text-primary transition cursor-pointer">
                <h3 class="text-sm font-medium text-gray-800 mb-1 line-clamp-1" title="{{ $name }}">{{ $name }}</h3>
            </a>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-lg font-bold text-gray-900">{{ $price }}</span>
                @if($oldPrice)
                    <span class="text-sm text-gray-400 line-through">{{ $oldPrice }}</span>
                @endif
            </div>
        </div>

        <div class="flex items-center justify-between mt-2">
            <div class="flex text-yellow-400 text-xs">
                @for($i = 0; $i < 5; $i++)
                    @if($i < floor($rating))
                        <i class="ph-fill ph-star"></i>
                    @elseif($i < $rating)
                        <i class="ph-fill ph-star-half"></i>
                    @else
                        <i class="ph ph-star text-gray-300"></i>
                    @endif
                @endfor
            </div>
            
            @if($stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="relative z-10" x-data="{
                    submitCart(e) {
                        fetch(e.target.action, {
                            method: 'POST',
                            body: new FormData(e.target),
                            headers: { 'Accept': 'application/json' }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                window.dispatchEvent(new CustomEvent('cart-updated', {
                                    detail: {
                                        count: data.cartCount,
                                        total: data.cartTotal,
                                        message: data.message
                                    }
                                }));
                            } else if (data.error) {
                                window.dispatchEvent(new CustomEvent('toast', {
                                    detail: {
                                        message: data.error,
                                        type: 'error'
                                    }
                                }));
                            }
                        });
                    }
                }" @submit.prevent="submitCart">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="w-10 h-10 rounded-full flex items-center justify-center transition bg-gray-100 text-gray-600 hover:bg-primary hover:text-white cursor-pointer">
                        <i class="ph ph-shopping-bag text-lg"></i>
                    </button>
                </form>
            @else
                <div class="relative z-10 px-3 py-1 bg-gray-100 text-gray-500 text-xs font-bold rounded flex items-center justify-center">
                    Out of Stock
                </div>
            @endif
        </div>
    </div>
</div>
