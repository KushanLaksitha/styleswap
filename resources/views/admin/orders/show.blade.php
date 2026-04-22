@extends('layouts.admin')
@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order Detail')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <h5 class="mb-0 fw-700">{{ $order->order_number }}</h5>
    @php
        $colors = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
    @endphp
    <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }} fs-6">{{ ucfirst($order->status) }}</span>
</div>

<div class="row g-4">
    <!-- ORDER ITEMS -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-white fw-700">Order Items</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $item->product->image_url }}" width="44" height="44"
                                         class="rounded" style="object-fit:cover;" alt="">
                                    <div>
                                        <div class="fw-600 small">{{ $item->product->name }}</div>
                                        @if($item->size)<div class="text-muted" style="font-size:.72rem;">Size: {{ $item->size }}</div>@endif
                                    </div>
                                </div>
                            </td>
                            <td class="small">LKR {{ number_format($item->price) }}</td>
                            <td class="small">{{ $item->quantity }}</td>
                            <td class="small fw-600">LKR {{ number_format($item->subtotal) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-700">Total:</td>
                            <td class="fw-700" style="color:var(--green-mid)">LKR {{ number_format($order->total) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Update Status -->
        <div class="card">
            <div class="card-header bg-white fw-700">Update Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-3 align-items-end">
                    @csrf @method('PATCH')
                    <div class="flex-fill">
                        <label class="form-label small fw-600">New Status</label>
                        <select name="status" class="form-select">
                            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>

    <!-- SIDEBAR INFO -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-white fw-700">Customer</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ $order->user->avatar_url }}" width="40" height="40" class="rounded-circle" alt="">
                    <div>
                        <div class="fw-600">{{ $order->user->name }}</div>
                        <div class="text-muted small">{{ $order->user->email }}</div>
                    </div>
                </div>
                <a href="{{ route('admin.users.show', $order->user) }}" class="btn btn-sm btn-outline-secondary w-100">View Profile</a>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-white fw-700">Shipping Details</div>
            <div class="card-body small">
                <p class="mb-1"><strong>Name:</strong> {{ $order->shipping_name }}</p>
                <p class="mb-1"><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
                <p class="mb-0"><strong>Address:</strong> {{ $order->shipping_address }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-700">Payment</div>
            <div class="card-body small">
                <p class="mb-1"><strong>Method:</strong> {{ strtoupper($order->payment_method) }}</p>
                <p class="mb-1"><strong>Status:</strong>
                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </p>
                <p class="mb-1"><strong>Ordered:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                @if($order->shipped_at)
                    <p class="mb-1"><strong>Shipped:</strong> {{ $order->shipped_at->format('d M Y') }}</p>
                @endif
                @if($order->delivered_at)
                    <p class="mb-0"><strong>Delivered:</strong> {{ $order->delivered_at->format('d M Y') }}</p>
                @endif
                @if($order->notes)
                    <hr><p class="mb-0 text-muted"><strong>Notes:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
