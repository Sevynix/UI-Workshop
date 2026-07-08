<x-layout.admin>
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $product->exists ? 'Product Details' : 'Add New Product' }}</h1>
        <div class="text-sm font-semibold text-gray-700">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#C60632] transition">Dashboard</a>
            > <a href="{{ route('admin.products.index') }}" class="hover:text-[#C60632] transition">All Products</a>
            > <span class="text-gray-500">{{ $product->exists ? 'Product Details' : 'Add New Product' }}</span>
        </div>
    </div>

    <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-8 lg:p-10 shadow-sm border border-gray-100 mb-10" id="productForm">
        @csrf
        @if($product->exists)
            @method('PUT')
        @endif
        

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-8">
                <ul class="list-disc list-inside font-semibold text-[14px]">
                    <li>{{ session('success') }}</li>
                </ul>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-[#C60632] px-6 py-4 rounded-xl mb-8">
                <ul class="list-disc list-inside font-semibold text-[14px]">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Left Column: Form Fields -->
            <div class="space-y-6">
                <!-- Product Name -->
                <div>
                    <label class="block text-[17px] font-extrabold text-gray-900 mb-3">Product Name</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" placeholder="Type name here" class="w-full px-5 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-[17px] font-extrabold text-gray-900 mb-3">Description</label>
                    <textarea name="description" rows="5" placeholder="Type Description here" class="w-full px-5 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent resize-none">{{ old('description', $product->description) }}</textarea>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-[17px] font-extrabold text-gray-900 mb-3">Category</label>
                    <div class="relative">
                        <select name="category_id" class="w-full appearance-none px-5 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="ph ph-caret-down"></i>
                        </div>
                    </div>
                </div>



                <!-- Stock -->
                <div>
                    <label class="block text-[17px] font-extrabold text-gray-900 mb-3">Stock Quantity</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" placeholder="0" class="w-full px-5 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent">
                </div>

                <!-- Prices -->
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[17px] font-extrabold text-gray-900 mb-3">Regular Price</label>
                        <input type="text" name="old_price" value="{{ old('old_price', $product->old_price) }}" placeholder="0" class="w-full px-5 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-[17px] font-extrabold text-gray-900 mb-3">Sale Price</label>
                        <input type="text" name="price" value="{{ old('price', $product->price) }}" placeholder="0" class="w-full px-5 py-3 rounded-lg border border-gray-400 text-[15px] font-semibold text-gray-500 focus:outline-none focus:ring-2 focus:ring-[#C60632] focus:border-transparent">
                    </div>
                </div>

                <!-- Tags -->
                <div x-data="{
                    newTag: '',
                    tags: {{ json_encode(is_string($product->tags) ? json_decode($product->tags, true) : ($product->tags ?? [])) }},
                    addTag() {
                        if(this.newTag.trim() !== '') {
                            this.tags.push(this.newTag.trim());
                            this.newTag = '';
                        }
                    },
                    removeTag(index) {
                        this.tags.splice(index, 1);
                    }
                }">
                    <label class="block text-[17px] font-extrabold text-gray-900 mb-3">Tag</label>
                    <div class="w-full px-5 py-4 rounded-lg border border-gray-400 flex flex-wrap gap-2 items-center min-h-[64px]">
                        <template x-for="(tag, index) in tags" :key="index">
                            <div class="bg-[#C60632] text-white px-4 py-1.5 rounded-full text-[13px] font-bold shadow-sm flex items-center gap-2">
                                <span x-text="tag"></span>
                                <button type="button" @click="removeTag(index)" class="hover:text-red-200"><i class="ph ph-x text-xs"></i></button>
                            </div>
                        </template>
                        <input type="text" x-model="newTag" @keydown.enter.prevent="addTag" class="flex-grow outline-none border-none bg-transparent min-w-[50px] text-[15px]" placeholder="Add tag... (Press Enter)">
                        <input type="hidden" name="tags_input" :value="JSON.stringify(tags)">
                    </div>
                </div>
            </div>

            <!-- Right Column: Images -->
            <div class="space-y-8" x-data="{ 
                imageUrl: '{{ $product->image_url ?? '' }}',
                showCropModal: false,
                cropper: null,
                fileChosen(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.$refs.cropImage.src = e.target.result;
                            this.showCropModal = true;
                            this.$nextTick(() => {
                                if (this.cropper) {
                                    this.cropper.destroy();
                                }
                                this.cropper = new Cropper(this.$refs.cropImage, {
                                    aspectRatio: 1,
                                    viewMode: 1,
                                    autoCropArea: 1,
                                });
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                },
                saveCrop() {
                    const canvas = this.cropper.getCroppedCanvas({
                        width: 800,
                        height: 800,
                        fillColor: '#fff'
                    });
                    this.imageUrl = canvas.toDataURL('image/jpeg', 0.9);
                    this.$refs.croppedInput.value = this.imageUrl;
                    this.showCropModal = false;
                    this.cropper.destroy();
                    this.cropper = null;
                },
                cancelCrop() {
                    this.showCropModal = false;
                    if (this.cropper) {
                        this.cropper.destroy();
                        this.cropper = null;
                    }
                    document.getElementById('imageUpload').value = '';
                }
            }">
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
                <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
                <input type="hidden" name="cropped_image" x-ref="croppedInput">

                <!-- Main Image Preview -->
                <div class="bg-gray-100 rounded-3xl h-[450px] flex items-center justify-center p-8 overflow-hidden shadow-sm relative group">
                    <template x-if="imageUrl">
                        <img :src="imageUrl" alt="{{ $product->name ?? 'Product' }}" class="max-w-full max-h-full object-contain drop-shadow-xl">
                    </template>
                    <template x-if="!imageUrl">
                        <div class="text-gray-300 flex flex-col items-center">
                            <i class="ph ph-coffee text-8xl mb-4"></i>
                            <p class="text-lg font-bold text-gray-400">No Image</p>
                        </div>
                    </template>
                </div>

                <!-- Product Gallery -->
                <div>
                    <label class="block text-[17px] font-extrabold text-gray-900 mb-4">Upload New Image</label>
                    <input type="file" name="image_file" id="imageUpload" class="hidden" accept="image/jpeg, image/png, image/jpg" @change="fileChosen">
                    <label for="imageUpload" class="border-2 border-dashed border-gray-400 rounded-2xl p-10 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-gray-50 hover:border-[#C60632] transition min-h-[200px] group">
                        <i class="ph ph-image text-5xl text-[#C60632] mb-3 group-hover:scale-110 transition"></i>
                        <p class="text-[15px] font-semibold text-gray-500 mb-2">Click to browse your image</p>
                        <p class="text-[13px] font-semibold text-gray-400">Jpeg, png are allowed</p>
                    </label>
                </div>

                <!-- Crop Modal -->
                <div x-show="showCropModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75 p-4">
                    <div class="bg-white rounded-2xl p-6 max-w-2xl w-full flex flex-col shadow-2xl">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-gray-900">Crop Image (1:1 Ratio)</h3>
                            <button type="button" @click="cancelCrop" class="text-gray-500 hover:text-red-500"><i class="ph ph-x text-2xl"></i></button>
                        </div>
                        <div class="w-full bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center" style="height: 60vh;">
                            <img x-ref="cropImage" class="max-w-full max-h-full block">
                        </div>
                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" @click="cancelCrop" class="px-6 py-2 rounded-lg border-2 border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition">Cancel</button>
                            <button type="button" @click="saveCrop" class="px-6 py-2 rounded-lg bg-[#C60632] text-white font-bold hover:bg-red-800 transition">Crop & Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-12 flex justify-end items-center gap-4" x-data="{ showDeleteModal: false }">
            @if($product->exists)
                <button type="submit" class="bg-[#C60632] hover:bg-red-800 transition text-white px-10 py-3.5 rounded-xl text-sm font-extrabold uppercase tracking-wider shadow-sm">
                    UPDATE
                </button>
                <button type="button" @click="showDeleteModal = true" class="bg-black hover:bg-gray-900 transition text-white px-10 py-3.5 rounded-xl text-sm font-extrabold uppercase tracking-wider shadow-sm">
                    DELETE
                </button>

                <!-- Delete Confirmation Modal -->
                <div x-show="showDeleteModal" style="display: none; background-color: rgba(0, 0, 0, 0.75);" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-3xl p-8 max-w-sm w-full flex flex-col shadow-2xl items-center text-center">
                        <div class="w-20 h-20 bg-red-50 text-[#C60632] rounded-full flex items-center justify-center mb-5">
                            <i class="ph ph-trash text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Delete Product?</h3>
                        <p class="text-gray-500 font-medium text-sm mb-8 leading-relaxed">Are you absolutely sure you want to delete this product? This action cannot be undone.</p>
                        <div class="flex gap-3 w-full">
                            <button type="button" @click="showDeleteModal = false" class="flex-1 px-4 py-3 rounded-xl border-2 border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition">Cancel</button>
                            <button type="button" onclick="document.getElementById('deleteForm').submit()" class="flex-1 px-4 py-3 rounded-xl bg-black text-white font-bold hover:bg-gray-900 transition">Yes, Delete</button>
                        </div>
                    </div>
                </div>
            @else
                <button type="submit" class="bg-[#C60632] hover:bg-red-800 transition text-white px-10 py-3.5 rounded-xl text-sm font-extrabold uppercase tracking-wider shadow-sm">
                    ADD PRODUCT
                </button>
            @endif
            <a href="{{ route('admin.products.index') }}" class="bg-white border-2 border-gray-300 hover:bg-gray-50 transition text-gray-800 px-10 py-3.5 rounded-xl text-sm font-extrabold uppercase tracking-wider flex items-center justify-center">
                CANCEL
            </a>
        </div>
    </form>

    @if($product->exists)
    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" id="deleteForm" class="hidden">
        @csrf
        @method('DELETE')
    </form>
    @endif
</x-layout.admin>
