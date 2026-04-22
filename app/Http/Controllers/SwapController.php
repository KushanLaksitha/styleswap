<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SwapRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SwapController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $swapItems = Product::availableForSwap()
            ->with(['user', 'category'])
            ->where('user_id', '!=', Auth::id())
            ->paginate(12);

        return view('swap.index', compact('swapItems'));
    }

    public function requestForm(Product $product)
    {
        abort_if($product->user_id === Auth::id(), 403, 'Cannot swap with yourself.');
        abort_if(!$product->available_for_swap, 404);

        $myProducts = Product::where('user_id', Auth::id())
            ->approved()
            ->where(fn($q) => $q->where('type', 'swap')->orWhere('type', 'both'))
            ->get();

        return view('swap.request', compact('product', 'myProducts'));
    }

    public function sendRequest(Request $request, Product $product)
    {
        $request->validate([
            'offered_product_id' => 'required|exists:products,id',
            'message'            => 'nullable|string|max:500',
        ]);

        $offeredProduct = Product::findOrFail($request->offered_product_id);
        abort_if($offeredProduct->user_id !== Auth::id(), 403);

        // Check duplicate
        $exists = SwapRequest::where('requester_id', Auth::id())
            ->where('requested_product_id', $product->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already have a pending swap request for this item.');
        }

        SwapRequest::create([
            'requester_id'        => Auth::id(),
            'owner_id'            => $product->user_id,
            'requested_product_id'=> $product->id,
            'offered_product_id'  => $request->offered_product_id,
            'message'             => $request->message,
            'status'              => 'pending',
        ]);

        return redirect()->route('user.swaps')->with('success', 'Swap request sent! Waiting for admin approval.');
    }

    public function cancel(SwapRequest $swapRequest)
    {
        abort_if($swapRequest->requester_id !== Auth::id(), 403);
        abort_if($swapRequest->status !== 'pending', 400);

        $swapRequest->update(['status' => 'cancelled']);
        return back()->with('success', 'Swap request cancelled.');
    }
}
