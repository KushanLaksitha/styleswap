<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['user', 'category']);

        if ($request->status) $query->where('status', $request->status);
        if ($request->category) $query->where('category_id', $request->category);
        if ($request->search) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }

        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function approve(Product $product)
    {
        $product->update(['status' => 'approved']);
        return back()->with('success', "Product '{$product->name}' approved.");
    }

    public function reject(Request $request, Product $product)
    {
        $product->update(['status' => 'rejected']);
        return back()->with('success', "Product '{$product->name}' rejected.");
    }

    public function toggleFeatured(Product $product)
    {
        $product->update(['featured' => !$product->featured]);
        $status = $product->featured ? 'featured' : 'unfeatured';
        return back()->with('success', "Product {$status}.");
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }

    // Admin category management
    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:300',
            'icon'        => 'nullable|string|max:50',
        ]);

        Category::create([
            'name'        => $request->name,
            'slug'        => \Str::slug($request->name),
            'description' => $request->description,
            'icon'        => $request->icon,
        ]);

        return back()->with('success', 'Category created.');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
