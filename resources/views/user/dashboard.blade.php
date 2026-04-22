@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            @include('user.partials.sidebar')
        </div>

        <!-- Main -->
        <div class="col-lg-9">
            <h4 class="mb-1">Welcome back, {{ auth()->user()->name }}! 👋</h4>
            <p class="text-muted mb-4">Here's what's happening with your account.</p>

            <!-- Stats -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3">
                        <div style="font-size:2rem;">📦</div>
                        <div class="fw-700 fs-4">{{ $stats['orders'] }}</div>
                        <div class="small text-muted">Orders</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3">
                        <div style="font-size:2rem;">🛍️</div>
                        <div class="fw-700 fs-4">{{ $stats['products'] }}</div>
                        <div class="small text-muted">Listed</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3">
                        <div style="font-size:2rem;">🔄</div>
                        <div class="fw-700 fs-4">{{ $stats['swaps_sent'] }}</div>
                        <div class="small text-muted">Swaps</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3">
                        <div style="font-size:2rem;">❤️</div>
                        <div class="fw-700 fs-4">{{ $stats['wishlist'] }}</div>
                        <div class="small text-muted">Wishlist</div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-700">Recent Orders</span>
                    <a href="{{ route('user.orders') }}" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentOrders as $order)
                    <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                        <div class="flex-fill">
                            <div class="fw-600 small">{{ $order->order_number }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $order->created_at->format('d M Y') }}</div>
                        </div>
                        <div class="fw-600 small">LKR {{ number_format($order->total) }}</div>
                        @php $colors=['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                        <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                        <a href="{{ route('user.order.show', $order) }}" class="btn btn-sm btn-outline-secondary">View</a>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-bag-x fs-2 d-block mb-2"></i>No orders yet.
                        <a href="{{ route('products.index') }}" class="btn btn-success btn-sm mt-2">Start Shopping</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
