<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Mofe Coffee' }}</title>

        <!-- Scripts and CSS -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine.js (Optional but good for dropdowns/modals) -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Phosphor Icons / Heroicons (For UI Icons) -->
        <script src="https://unpkg.com/@phosphor-icons/web"></script>

        <style>
            /* Force hide native Edge password reveal icon */
            input[type="password"]::-ms-reveal,
            input[type="password"]::-ms-clear {
                display: none !important;
            }
        </style>
    </head>
    <body class="antialiased bg-bg-light text-gray-900 font-sans flex flex-col min-h-screen" 
          x-data="{ 
              toastVisible: false, 
              toastMessage: '', 
              cartCount: {{ array_sum(array_column(session('cart', []), 'quantity')) }},
              cartTotal: '{{ number_format(array_reduce(session('cart', []), function($carry, $item) { return $carry + ($item['price'] * $item['quantity']); }, 0), 0, ',', '.') }}',
              showToast(message) {
                  this.toastMessage = message;
                  this.toastVisible = true;
                  setTimeout(() => { this.toastVisible = false; }, 3000);
              }
          }"
          @cart-updated.window="cartCount = $event.detail.count; cartTotal = $event.detail.total; showToast($event.detail.message)">
        
        <x-header />

        <main class="flex-grow">
            {{ $slot }}
        </main>

        <x-footer />

        <!-- Global AJAX Modal Notification -->
        <div x-show="toastVisible" 
             style="display: none; z-index: 9999;"
             class="fixed inset-0 flex items-center justify-center bg-black/60 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
             
            <div class="bg-white rounded-2xl shadow-2xl p-8 flex flex-col items-center gap-4 max-w-sm w-full mx-4 transform transition-all"
                 @click.away="toastVisible = false"
                 x-transition:enter="transition ease-out duration-300 delay-100"
                 x-transition:enter-start="opacity-0 scale-75"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-75">
                 
                <div class="bg-[#00B207] rounded-full flex items-center justify-center shadow-lg shadow-green-200 mb-2" style="width: 64px; height: 64px; flex-shrink: 0;">
                    <i class="ph-bold ph-check text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 text-center">Success!</h3>
                <p class="font-medium text-gray-500 text-center" x-text="toastMessage"></p>
                <button @click="toastVisible = false" class="mt-4 w-full py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold rounded-full transition cursor-pointer">
                    Continue Shopping
                </button>
            </div>
        </div>


        <!-- Login Required Modal (Vanilla JS) -->
        <div id="global-login-modal" 
             style="display: none; z-index: 9999;"
             class="fixed inset-0 items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity">
             
            <div class="bg-white rounded-2xl shadow-2xl p-8 flex flex-col items-center gap-4 max-w-sm w-full mx-4 transform transition-all relative">
                 
                <button onclick="document.getElementById('global-login-modal').style.display = 'none'" class="absolute top-4 right-4 text-gray-400 hover:text-gray-900 transition">
                    <i class="ph-bold ph-x text-xl"></i>
                </button>

                <div class="bg-red-100 rounded-full flex items-center justify-center mb-2" style="width: 64px; height: 64px; flex-shrink: 0;">
                    <i class="ph-bold ph-lock-key text-primary text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 text-center">Login Required</h3>
                <p class="font-medium text-gray-500 text-center">You must be logged in to proceed to checkout.</p>
                <div class="flex flex-col gap-3 w-full mt-4">
                    <a href="{{ route('login') }}" class="w-full py-3 bg-primary hover:bg-red-700 text-white font-bold rounded-full transition flex items-center justify-center">
                        Login Now
                    </a>
                    <a href="{{ route('register') }}" class="w-full py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 font-bold rounded-full transition flex items-center justify-center">
                        Create Account
                    </a>
                </div>
            </div>
        </div>

    </body>
</html>
