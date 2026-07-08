<x-layout.admin>
    <div class="mb-8">
        <a href="{{ route('admin.articles.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-900 transition flex items-center gap-2 mb-4">
            <i class="ph ph-arrow-left"></i> Back to Articles
        </a>
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Edit Article</h1>
    </div>

    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf @method('PUT')
        <div class="p-8 space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Article Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]">
                @error('title') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Author</label>
                    <input type="text" name="author" value="{{ old('author', $article->author) }}"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Date</label>
                    <input type="date" name="date" value="{{ old('date', $article->date) }}"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Image Upload</label>
                <input type="file" name="image" accept="image/*"
                    class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-[#C60632] hover:file:bg-red-100 transition">
                @error('image') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
                
                @if($article->image)
                <div class="mt-4">
                    <p class="text-xs font-semibold text-gray-500 mb-2">Current Image:</p>
                    <div class="w-32 h-32 rounded-lg border border-gray-200 overflow-hidden bg-gray-50">
                        <img src="{{ Str::startsWith($article->image, 'http') ? $article->image : asset($article->image) }}" alt="Preview" class="w-full h-full object-cover">
                    </div>
                </div>
                @endif
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Excerpt (Short Description)</label>
                <textarea name="excerpt" rows="2" 
                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Full Content <span class="text-red-500">*</span></label>
                <textarea name="content" rows="10" required
                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#C60632]"
                    placeholder="Write your article content here...">{{ old('content', $article->content) }}</textarea>
                @error('content') <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="bg-gray-50 border-t border-gray-100 px-8 py-4 flex items-center justify-end gap-3">
            <a href="{{ route('admin.articles.index') }}" class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-bold text-sm hover:bg-gray-100 transition">
                Cancel
            </a>
            <button type="submit" class="bg-[#C60632] hover:bg-red-800 text-white font-bold py-2.5 px-6 rounded-lg text-sm transition shadow-sm">
                Save Changes
            </button>
        </div>
    </form>
</x-layout.admin>
