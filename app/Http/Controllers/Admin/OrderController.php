<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');
        if ($request->status) $query->where('status', $request->status);
        if ($request->search) {
            $query->where('order_number', 'LIKE', "%{$request->search}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'LIKE', "%{$request->search}%"));
        }
        $orders = $query->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,processing,shipped,delivered,cancelled']);
        $data = ['status' => $request->status];
        if ($request->status === 'shipped')   $data['shipped_at']   = now();
        if ($request->status === 'delivered') $data['delivered_at'] = now();
        $order->update($data);
        return back()->with('success', 'Order status updated.');
    }
}
