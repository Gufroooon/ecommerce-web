<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'primaryImage', 'variants']);

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(10);
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        $colors = Color::all();
        $sizes = Size::all();

        return view('admin.products.create', compact('categories', 'brands', 'colors', 'sizes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'description' => 'required|string',
            'primary_image_url' => 'required|url',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'description' => $request->description,
            'video_url' => $request->video_url,
            'is_featured' => $request->has('is_featured'),
            'is_flash_sale' => $request->has('is_flash_sale'),
            'flash_sale_end' => $request->flash_sale_end,
            'specs' => [
                'Upper Material' => $request->spec_upper ?? 'Knit Fabric',
                'Midsole' => $request->spec_midsole ?? 'Responsive Foam',
                'Outsole' => $request->spec_outsole ?? 'Rubber Grip',
            ]
        ]);

        // Primary Image
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $request->primary_image_url,
            'is_primary' => true,
        ]);

        // Secondary images if provided
        if ($request->filled('secondary_image_url')) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $request->secondary_image_url,
                'is_primary' => false,
            ]);
        }

        // Create initial stock variants
        $colors = Color::all();
        $sizes = Size::all();
        foreach ($colors as $color) {
            foreach ($sizes as $size) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'color_id' => $color->id,
                    'size_id' => $size->id,
                    'sku' => strtoupper(Str::slug($product->name)) . '-' . $color->id . '-' . $size->name,
                    'stock' => $request->default_stock ?? 15,
                    'additional_price' => 0,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk sepatu ' . $product->name . ' berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::with(['images', 'variants.color', 'variants.size'])->findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'description' => 'required|string',
        ]);

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'description' => $request->description,
            'is_featured' => $request->has('is_featured'),
            'is_flash_sale' => $request->has('is_flash_sale'),
        ]);

        // Update variant stock if submitted
        if ($request->has('stock')) {
            foreach ($request->stock as $variantId => $stockValue) {
                ProductVariant::where('id', $variantId)->update(['stock' => (int) $stockValue]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
