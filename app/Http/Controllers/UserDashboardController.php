<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\SwapRequest;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $stats = [
            'orders'       => Order::where('user_id', $user->id)->count(),
            'products'     => Product::where('user_id', $user->id)->count(),
            'swaps_sent'   => SwapRequest::where('requester_id', $user->id)->count(),
            'wishlist'     => Wishlist::where('user_id', $user->id)->count(),
        ];
        $recentOrders = Order::where('user_id', $user->id)->latest()->take(5)->get();
        return view('user.dashboard', compact('stats', 'recentOrders'));
    }

    public function orders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('user.orders', compact('orders'));
    }

    public function orderShow(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);
        $order->load('items.product');
        return view('user.order-show', compact('order'));
    }

    public function products()
    {
        $products = Product::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('user.products', compact('products'));
    }

    public function productDelete(Product $product)
    {
        abort_if($product->user_id !== Auth::id(), 403);
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }

    public function swaps()
    {
        $sentRequests = SwapRequest::with(['requestedProduct', 'offeredProduct', 'owner'])
            ->where('requester_id', Auth::id())
            ->latest()->paginate(10);

        $receivedRequests = SwapRequest::with(['requestedProduct', 'offeredProduct', 'requester'])
            ->where('owner_id', Auth::id())
            ->latest()->paginate(10);

        return view('user.swaps', compact('sentRequests', 'receivedRequests'));
    }

    public function wishlist()
    {
        $wishlist = Wishlist::with('product.category')
            ->where('user_id', Auth::id())
            ->latest()->paginate(12);
        return view('user.wishlist', compact('wishlist'));
    }

    public function toggleWishlist(Product $product)
    {
        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($exists) {
            $exists->delete();
            $message = 'Removed from wishlist.';
            $wishlisted = false;
        } else {
            Wishlist::create(['user_id' => Auth::id(), 'product_id' => $product->id]);
            $message = 'Added to wishlist!';
            $wishlisted = true;
        }

        if (request()->ajax()) {
            return response()->json(['success' => true, 'wishlisted' => $wishlisted]);
        }
        return back()->with('success', $message);
    }

    public function profile()
    {
        return view('user.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'phone'  => 'nullable|string|max:20',
            'address'=> 'nullable|string|max:300',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $data = $request->only(['name', 'phone', 'address']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        Auth::user()->update($data);
        return back()->with('success', 'Profile updated!');
    }
}
