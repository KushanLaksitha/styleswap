<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SwapRequest;
use Illuminate\Http\Request;

class SwapController extends Controller
{
    public function index(Request $request)
    {
        $query = SwapRequest::with(['requester', 'owner', 'requestedProduct', 'offeredProduct']);
        if ($request->status) $query->where('status', $request->status);
        $swaps = $query->latest()->paginate(15)->withQueryString();
        return view('admin.swaps.index', compact('swaps'));
    }

    public function approve(Request $request, SwapRequest $swapRequest)
    {
        $swapRequest->update([
            'status'      => 'approved',
            'admin_note'  => $request->admin_note,
            'approved_at' => now(),
        ]);

        // Mark both products as unavailable for swap
        $swapRequest->requestedProduct->update(['available_for_swap' => false, 'stock' => 0]);
        $swapRequest->offeredProduct->update(['available_for_swap' => false, 'stock' => 0]);

        return back()->with('success', 'Swap approved!');
    }

    public function reject(Request $request, SwapRequest $swapRequest)
    {
        $swapRequest->update([
            'status'     => 'rejected',
            'admin_note' => $request->admin_note,
        ]);
        return back()->with('success', 'Swap rejected.');
    }

    public function complete(SwapRequest $swapRequest)
    {
        $swapRequest->update(['status' => 'completed']);
        return back()->with('success', 'Swap marked as completed!');
    }
}
