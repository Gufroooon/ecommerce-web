<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCategories = Category::where('is_featured', true)->take(4)->get();
        $flashSaleProducts = Product::with(['category', 'brand', 'images', 'primaryImage', 'variants'])
            ->where('is_flash_sale', true)
            ->take(4)
            ->get();

        $featuredProducts = Product::with(['category', 'brand', 'images', 'primaryImage', 'variants'])
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $brands = Brand::all();

        return view('home', compact('featuredCategories', 'flashSaleProducts', 'featuredProducts', 'brands'));
    }
}
