<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'user'])->approved();

        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->brand) {
            $query->where('brand', $request->brand);
        }
        if ($request->size) {
            $query->where('size', $request->size);
        }
        if ($request->condition) {
            $query->where('condition', $request->condition);
        }
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->search) {
            $search = $request->search;
            $query->where(fn($q) =>
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('brand', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
            );
        }

        $sort = $request->get('sort', 'latest');
        match($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular'    => $query->orderBy('views', 'desc'),
            default      => $query->latest(),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::where('active', true)->get();
        $brands     = Product::approved()->whereNotNull('brand')->distinct()->pluck('brand');

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    public function show(Product $product)
    {
        abort_if($product->status !== 'approved', 404);
        $product->increment('views');
        $product->load(['category', 'user', 'approvedReviews.user']);

        $related = Product::approved()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)->get();

        return view('products.show', compact('product', 'related'));
    }

    public function create()
    {
        $this->middleware('auth');
        $categories = Category::where('active', true)->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:20',
            'price'       => 'required|numeric|min:0',
            'brand'       => 'nullable|string|max:100',
            'size'        => 'nullable|string|max:20',
            'color'       => 'nullable|string|max:50',
            'condition'   => 'required|in:new,like_new,good,fair',
            'type'        => 'required|in:sell,swap,both',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery.*'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');
        $gallery   = [];

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('products', 'public');
            }
        }

        Product::create([
            'user_id'            => Auth::id(),
            'category_id'        => $request->category_id,
            'name'               => $request->name,
            'slug'               => Str::slug($request->name) . '-' . uniqid(),
            'description'        => $request->description,
            'price'              => $request->price,
            'stock'              => 1,
            'brand'              => $request->brand,
            'size'               => $request->size,
            'color'              => $request->color,
            'condition'          => $request->condition,
            'type'               => $request->type,
            'available_for_swap' => in_array($request->type, ['swap', 'both']),
            'status'             => 'pending',
            'image'              => $imagePath,
            'gallery'            => $gallery,
        ]);

        return redirect()->route('user.products')->with('success', 'Product submitted for approval!');
    }

    public function review(Request $request, Product $product)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $product->id],
            ['rating' => $request->rating, 'comment' => $request->comment, 'approved' => false]
        );

        return back()->with('success', 'Review submitted for approval.');
    }
}
