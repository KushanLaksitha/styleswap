<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['category', 'user'])
            ->approved()
            ->featured()
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::with(['category', 'user'])
            ->approved()
            ->where('condition', 'new')
            ->latest()
            ->take(8)
            ->get();

        $swapItems = Product::with(['category', 'user'])
            ->availableForSwap()
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::where('active', true)->withCount('products')->get();

        return view('home.index', compact(
            'featuredProducts', 'newArrivals', 'swapItems', 'categories'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $products = Product::with(['category', 'user'])
            ->approved()
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('brand', 'LIKE', "%{$query}%");
            })
            ->paginate(12);

        return view('products.index', compact('products', 'query'));
    }
}
