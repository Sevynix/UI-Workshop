<x-layout title="404 Page Not Found - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">404 Error Page</span>
            </div>
        </div>
    </div>

    <!-- 404 Section -->
    <section class="w-full py-20 lg:py-32 bg-white flex items-center justify-center">
        <div class="container mx-auto px-4 text-center flex flex-col items-center">
            
            <!-- Simple 404 text -->
            <h1 class="text-[120px] md:text-[180px] font-black text-primary leading-none tracking-tighter opacity-90 drop-shadow-xl select-none mb-8">
                404
            </h1>
            
            <!-- Content -->
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Oops! page not found</h2>
            <p class="text-gray-500 max-w-md mx-auto mb-8">
                Ut consequat ac tortor eu vehicula. Aenean accumsan purus eros. Maecenas sagittis tortor at metus mollis
            </p>
            
            <!-- Button -->
            <a href="{{ route('home') }}" class="px-8 py-3.5 bg-primary hover:bg-red-700 text-white font-bold rounded-full transition shadow-md shadow-red-200">
                Back to Home
            </a>
            
        </div>
    </section>

</x-layout>
