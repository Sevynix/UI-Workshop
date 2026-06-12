<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function home()
    {
        $products = Product::take(5)->get(); // 5 popular products
        $specialOffers = Product::whereNotNull('discount_label')->take(5)->get();
        return view('welcome', compact('products', 'specialOffers'));
    }

    public function menu(Request $request)
    {
        $query = Product::query();
        $activeFilters = [];

        // Search Filter
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
            $activeFilters[] = 'Search: "' . $request->search . '"';
        }

        // Category Filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
            $categoryName = Category::find($request->category)?->name;
            if ($categoryName) $activeFilters[] = $categoryName;
        }

        // Price Filter
        if ($request->filled('price')) {
            if ($request->price === 'under_50') {
                $query->where('price', '<', 50000);
                $activeFilters[] = 'Under Rp50k';
            } elseif ($request->price === '50_to_100') {
                $query->whereBetween('price', [50000, 100000]);
                $activeFilters[] = 'Rp50k - Rp100k';
            } elseif ($request->price === 'over_100') {
                $query->where('price', '>', 100000);
                $activeFilters[] = 'Over Rp100k';
            }
        }

        // Rating Filter
        if ($request->filled('rating')) {
            if ($request->rating === '4') {
                $query->where('rating', '>=', 4);
                $activeFilters[] = '4+ Stars';
            } elseif ($request->rating === '5') {
                $query->where('rating', '=', 5);
                $activeFilters[] = '5 Stars';
            }
        }

        // Sorting
        if ($request->sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest(); // Default latest
        }

        $perPage = $request->input('show', 16);
        $products = $query->paginate($perPage)->withQueryString();

        $activeFiltersText = count($activeFilters) > 0 ? implode(', ', $activeFilters) : 'All Products';

        if ($request->ajax()) {
            return view('partials.product_grid', [
                'products' => $products,
                'activeFilters' => $activeFiltersText
            ])->render();
        }

        $categories = Category::all();
        return view('menu', [
            'products' => $products,
            'categories' => $categories,
            'activeFilters' => $activeFiltersText
        ]);
    }

    public function details($id)
    {
        $product = Product::findOrFail($id);
        $relatedProducts = Product::where('id', '!=', $id)->take(4)->get();
        return view('details', compact('product', 'relatedProducts'));
    }
}
