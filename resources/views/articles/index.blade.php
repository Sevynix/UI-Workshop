<x-layout title="Articles - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <h1 class="text-3xl lg:text-4xl font-bold mb-2">Our Articles</h1>
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">Articles</span>
            </div>
        </div>
    </div>

    <!-- Article List -->
    <section class="container mx-auto px-4 lg:px-8 max-w-7xl py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex flex-col hover:shadow-xl transition duration-300">
                    <a href="{{ route('articles.show', $article['slug']) }}" class="block overflow-hidden aspect-[4/3]">
                        <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </a>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center gap-4 text-xs text-gray-500 mb-3">
                            <span class="flex items-center gap-1"><i class="ph ph-calendar"></i> {{ $article['date'] }}</span>
                            <span class="flex items-center gap-1"><i class="ph ph-user"></i> {{ $article['author'] }}</span>
                        </div>
                        <a href="{{ route('articles.show', $article['slug']) }}">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 hover:text-primary transition line-clamp-2">
                                {{ $article['title'] }}
                            </h3>
                        </a>
                        <p class="text-gray-500 text-sm leading-relaxed mb-6 line-clamp-3 flex-grow">
                            {{ $article['excerpt'] }}
                        </p>
                        <a href="{{ route('articles.show', $article['slug']) }}" class="inline-flex items-center gap-2 text-primary font-bold hover:text-red-700 transition mt-auto">
                            Read More <i class="ph-bold ph-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</x-layout>
