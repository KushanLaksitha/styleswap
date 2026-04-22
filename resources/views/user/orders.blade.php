@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('user.partials.sidebar')</div>
        <div class="col-lg-9">
            <h4 class="mb-4">My Orders</h4>

            @forelse($orders as $order)
            <div class="card mb-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-700">{{ $order->order_number }}</span>
                        <span class="text-muted small ms-2">{{ $order->created_at->format('d M Y') }}</span>
                    </div>
                    @php $colors=['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                    <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($order->items->take(3) as $item)
                        <img src="{{ $item->product->image_url }}" width="56" height="56"
                             class="rounded" style="object-fit:cover;" alt="{{ $item->product->name }}" title="{{ $item->product->name }}">
                        @endforeach
                        @if($order->items->count() > 3)
                            <div class="d-flex align-items-center justify-content-center rounded bg-light"
                                 style="width:56px;height:56px;font-size:.8rem;color:#6b7280;">
                                +{{ $order->items->count() - 3 }}
                            </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="small text-muted">{{ $order->items->count() }} item(s)</span>
                            <span class="fw-700 ms-3">LKR {{ number_format($order->total) }}</span>
                        </div>
                        <a href="{{ route('user.order.show', $order) }}" class="btn btn-sm btn-outline-success">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-bag-x" style="font-size:4rem;color:#d1d5db;"></i>
                <h5 class="mt-3 text-muted">No orders yet</h5>
                <a href="{{ route('products.index') }}" class="btn btn-success mt-2">Start Shopping</a>
            </div>
            @endforelse

            @if($orders->hasPages())
                <div class="mt-3">{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
