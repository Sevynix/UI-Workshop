<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->withCount('orderItems as sales_count')
            ->paginate(9);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $product = new Product();
        $categories = \App\Models\Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except(['image_file', 'tags_input', 'cropped_image']);
        $data['slug'] = \Illuminate\Support\Str::slug($request->name);
        
        $originalSlug = $data['slug'];
        $count = 1;
        while (\App\Models\Product::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $count;
            $count++;
        }
        
        // Handle tags
        if ($request->filled('tags_input')) {
            $data['tags'] = $request->tags_input; // Assume JS serializes this as JSON
        }

        // Handle Image
        if ($request->filled('cropped_image')) {
            $imageParts = explode(';base64,', $request->cropped_image);
            if (count($imageParts) == 2) {
                $imageBase64 = base64_decode($imageParts[1]);
                $imageName = time() . '_' . uniqid() . '.jpg';
                file_put_contents(public_path('images/product/' . $imageName), $imageBase64);
                $data['image'] = $imageName;
            }
        } elseif ($request->hasFile('image_file')) {
            $imageName = time() . '.' . $request->image_file->extension();
            $request->image_file->move(public_path('images/product'), $imageName);
            $data['image'] = $imageName;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }

    public function edit(Product $product)
    {
        $categories = \App\Models\Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except(['image_file', 'tags_input', 'cropped_image']);
        
        if ($product->name !== $request->name) {
            $data['slug'] = \Illuminate\Support\Str::slug($request->name);
            
            $originalSlug = $data['slug'];
            $count = 1;
            while (\App\Models\Product::where('slug', $data['slug'])->where('id', '!=', $product->id)->exists()) {
                $data['slug'] = $originalSlug . '-' . $count;
                $count++;
            }
        } else {
            $data['slug'] = $product->slug;
        }
        
        if ($request->filled('tags_input')) {
            $data['tags'] = $request->tags_input;
        }

        if ($request->filled('cropped_image')) {
            $imageParts = explode(';base64,', $request->cropped_image);
            if (count($imageParts) == 2) {
                $imageBase64 = base64_decode($imageParts[1]);
                $imageName = time() . '_' . uniqid() . '.jpg';
                file_put_contents(public_path('images/product/' . $imageName), $imageBase64);
                $data['image'] = $imageName;
            }
        } elseif ($request->hasFile('image_file')) {
            $imageName = time() . '.' . $request->image_file->extension();
            $request->image_file->move(public_path('images/product'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }
}
