<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'primaryImage', 'variants']);

        // Search Keyword
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // Category Filter
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Brand Filter
        if ($request->filled('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        // Price Filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Size Filter
        if ($request->filled('size')) {
            $sizeName = $request->size;
            $query->whereHas('variants.size', function ($q) use ($sizeName) {
                $q->where('name', $sizeName);
            });
        }

        // Color Filter
        if ($request->filled('color')) {
            $colorId = $request->color;
            $query->whereHas('variants', function ($q) use ($colorId) {
                $q->where('color_id', $colorId);
            });
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(9)->withQueryString();
        $categories = Category::all();
        $brands = Brand::all();
        $colors = Color::all();
        $sizes = Size::all();

        return view('products.index', compact('products', 'categories', 'brands', 'colors', 'sizes'));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'brand', 'images', 'variants.color', 'variants.size', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::with(['category', 'brand', 'primaryImage'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        // Organize variants by color and size
        $variantsByColor = [];
        foreach ($product->variants as $variant) {
            $colorName = $variant->color ? $variant->color->name : 'Standard';
            $variantsByColor[$colorName][] = $variant;
        }

        return view('products.show', compact('product', 'relatedProducts', 'variantsByColor'));
    }
}
