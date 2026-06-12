@props([
    'text',
    'name',
    'role' => 'Customer',
    'avatar' => null,
    'rating' => 5
])

<div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100 flex flex-col h-full">
    <div class="mb-6">
        <i class="ph-fill ph-quotes text-5xl text-red-100"></i>
    </div>
    
    <p class="text-gray-600 text-sm leading-relaxed flex-grow mb-8">
        {{ $text }}
    </p>
    
    <div class="flex items-center justify-between mt-auto">
        <div class="flex items-center gap-4">
            @if($avatar)
                <img src="{{ $avatar }}" alt="{{ $name }}" class="w-12 h-12 rounded-full object-cover">
            @else
                <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold text-lg">
                    {{ substr($name, 0, 1) }}
                </div>
            @endif
            
            <div>
                <h4 class="text-gray-900 font-semibold text-sm">{{ $name }}</h4>
                <p class="text-gray-500 text-xs">{{ $role }}</p>
            </div>
        </div>
        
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
    </div>
</div>
