<x-layout title="Payment Confirmed - Mofe Coffee">
    
    <!-- Success Content -->
    <section class="container mx-auto px-4 lg:px-8 max-w-4xl py-24 my-10 text-center flex flex-col items-center justify-center">
        
        <!-- Check Icon -->
        <div class="w-32 h-32 rounded-full border-8 border-green-500 flex items-center justify-center mb-8">
            <i class="ph-bold ph-check text-green-500 text-6xl"></i>
        </div>

        <!-- Heading -->
        <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Payment Confirmed</h1>
        
        <!-- Order Number -->
        <p class="text-primary font-medium text-lg mb-8 uppercase">
            @if(session('order_id'))
                ORDER #{{ str_pad(session('order_id'), 4, '0', STR_PAD_LEFT) }}
            @else
                ORDER CONFIRMED
            @endif
        </p>

        <!-- Message -->
        <p class="text-gray-500 text-xl font-medium mb-12">
            Thank you for buying Mofe
        </p>

        <!-- Buttons -->
        <div class="flex flex-col gap-6 w-full max-w-sm">
            <a href="{{ route('home') }}" class="w-full bg-primary hover:bg-red-700 transition text-white rounded-full flex items-center justify-center font-bold py-4 text-lg">
                Back to Home
            </a>
            
            <a href="#" class="text-blue-500 hover:underline font-medium text-lg">
                Print receipt
            </a>
        </div>

    </section>

</x-layout>
