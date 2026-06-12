<x-layout title="{{ $article['title'] }} - Mofe Coffee">
    
    <!-- Standard Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <h1 class="text-3xl lg:text-4xl font-bold mb-2">Article Detail</h1>
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <a href="{{ route('articles.index') }}" class="hover:text-white transition">Articles</a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">Detail</span>
            </div>
        </div>
    </div>

    <!-- Article Content -->
    <section class="container mx-auto px-4 lg:px-8 max-w-3xl py-16">
        
        <!-- Back Button -->
        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-primary transition font-medium mb-8">
            <i class="ph-bold ph-arrow-left"></i> Back to Articles
        </a>

        <!-- Title & Meta -->
        <h1 class="text-3xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">{{ $article['title'] }}</h1>
        <div class="flex items-center gap-6 text-sm text-gray-500 mb-10">
            <span class="flex items-center gap-2"><i class="ph ph-calendar text-lg text-primary"></i> {{ $article['date'] }}</span>
            <span class="flex items-center gap-2"><i class="ph ph-user text-lg text-primary"></i> {{ $article['author'] }}</span>
        </div>

        <!-- Hero Image -->
        <div class="w-full rounded-2xl overflow-hidden mb-12 shadow-md" style="aspect-ratio: 3 / 2;">
            <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" class="w-full h-full object-cover">
        </div>

        <!-- Content -->
        <div class="prose prose-lg prose-red max-w-none text-gray-700 leading-relaxed">
            {!! $article['content'] !!}
        </div>

        <!-- Other Articles Suggestion -->
        <div class="mt-16 pt-8 border-t border-gray-200 mb-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-8">Related Articles</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($articles->where('slug', '!=', $article['slug'])->take(2) as $related)
                    <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition h-full">
                        <a href="{{ route('articles.show', $related['slug']) }}" class="block overflow-hidden h-64 shrink-0">
                            <img src="{{ asset($related['image']) }}" alt="{{ $related['title'] }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        </a>
                        <div class="p-6 flex flex-col flex-grow">
                            <h4 class="text-xl font-bold text-gray-900 mb-3 hover:text-primary transition line-clamp-2">
                                <a href="{{ route('articles.show', $related['slug']) }}">{{ $related['title'] }}</a>
                            </h4>
                            <p class="text-gray-500 text-sm line-clamp-3">{{ $related['excerpt'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </section>

</x-layout>
