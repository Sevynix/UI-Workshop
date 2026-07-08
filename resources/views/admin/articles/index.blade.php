<x-layout.admin>
    <!-- Header Section -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Articles</h1>
            <div class="text-sm font-semibold text-gray-500">
                Manage your blog posts and articles.
            </div>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="bg-[#C60632] hover:bg-red-800 text-white font-bold py-2.5 px-5 rounded-lg text-sm transition shadow-sm flex items-center gap-2">
            <i class="ph ph-plus font-bold"></i> Add Article
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">
        <form action="{{ route('admin.articles.index') }}" method="GET" class="w-full md:w-96 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." 
                class="w-full border border-gray-200 rounded-lg pl-10 pr-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632] bg-gray-50">
            <i class="ph ph-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-lg"></i>
        </form>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-gray-500">
                        <th class="py-4 px-6 font-bold text-[13px] uppercase tracking-wider">Article</th>
                        <th class="py-4 px-6 font-bold text-[13px] uppercase tracking-wider">Author</th>
                        <th class="py-4 px-6 font-bold text-[13px] uppercase tracking-wider">Date</th>
                        <th class="py-4 px-6 font-bold text-[13px] uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($articles as $article)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center overflow-hidden shrink-0">
                                    @if($article->image)
                                        <img src="{{ Str::startsWith($article->image, 'http') ? $article->image : asset($article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="ph ph-article text-xl text-gray-400"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-extrabold text-gray-900 text-base mb-0.5">{{ $article->title }}</div>
                                    <div class="text-xs font-semibold text-gray-500">{{ Str::limit($article->excerpt, 50) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-semibold text-gray-700">{{ $article->author ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-6 font-medium text-gray-600">
                            {{ $article->date ? \Carbon\Carbon::parse($article->date)->format('M d, Y') : '-' }}
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition" title="Edit Article">
                                    <i class="ph ph-pencil-simple font-bold"></i>
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this article?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-full bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-100 transition" title="Delete Article">
                                        <i class="ph ph-trash font-bold"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="ph ph-article text-2xl text-gray-400"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">No articles found</h3>
                            <p class="text-gray-500 text-sm font-medium">Get started by creating a new article.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($articles->hasPages())
        <div class="p-6 border-t border-gray-100">
            {{ $articles->links() }}
        </div>
        @endif
    </div>
</x-layout.admin>
