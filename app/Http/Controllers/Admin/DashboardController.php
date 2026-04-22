<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\SwapRequest;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'    => User::where('role', '!=', 'admin')->count(),
            'total_products' => Product::count(),
            'total_orders'   => Order::count(),
            'total_revenue'  => Order::where('status', 'delivered')->sum('total'),
            'pending_products' => Product::where('status', 'pending')->count(),
            'pending_swaps'    => SwapRequest::where('status', 'pending')->count(),
            'pending_reviews'  => Review::where('approved', false)->count(),
        ];

        // Revenue by month (last 6 months)
        $revenueData = Order::where('status', 'delivered')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy(DB::raw('MONTH(created_at)'), DB::raw('YEAR(created_at)'))
            ->orderBy(DB::raw('YEAR(created_at)'), 'asc')
            ->orderBy(DB::raw('MONTH(created_at)'), 'asc')
            ->select(
                DB::raw('SUM(total) as revenue'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year')
            )->get();

        // Orders by status
        $orderStatus = Order::groupBy('status')
            ->select('status', DB::raw('count(*) as count'))
            ->pluck('count', 'status');

        $recentOrders = Order::with('user')->latest()->take(8)->get();
        $recentUsers  = User::where('role', '!=', 'admin')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'revenueData', 'orderStatus', 'recentOrders', 'recentUsers'
        ));
    }
}
