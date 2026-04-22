@extends('layouts.app')
@section('title', 'My Cart')
@section('content')
<div class="container py-5">
    <h4 class="mb-4 fw-700"><i class="bi bi-bag me-2"></i>Shopping Cart</h4>

    @if($cartItems->count())
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                @foreach($cartItems as $item)
                <div class="p-3 d-flex align-items-center gap-3 border-bottom">
                    <img src="{{ $item->product->image_url }}" width="80" height="80"
                         class="rounded" style="object-fit:cover;" alt="">
                    <div class="flex-fill">
                        <a href="{{ route('products.show', $item->product) }}" class="fw-700 text-dark text-decoration-none">{{ $item->product->name }}</a>
                        <div class="small text-muted">{{ $item->product->category->name }} · {{ $item->product->condition_label }}</div>
                        <div class="fw-600 mt-1" style="color:var(--green-mid)">LKR {{ number_format($item->product->price) }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex align-items-center gap-1">
                            @csrf @method('PATCH')
                            <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                    class="btn btn-sm btn-outline-secondary" style="width:30px;padding:0;">−</button>
                            <span class="fw-600 px-2">{{ $item->quantity }}</span>
                            <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                    class="btn btn-sm btn-outline-secondary" style="width:30px;padding:0;">+</button>
                        </form>
                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                    <div class="fw-700 text-end" style="min-width:90px;">LKR {{ number_format($item->subtotal) }}</div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4">
                <h6 class="fw-700 mb-3">Order Summary</h6>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Subtotal ({{ $cartItems->count() }} items)</span>
                    <span>LKR {{ number_format($total) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Shipping</span>
                    <span class="text-success">Free</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-700 mb-4">
                    <span>Total</span>
                    <span style="color:var(--green-mid);font-size:1.1rem;">LKR {{ number_format($total) }}</span>
                </div>
                <a href="{{ route('cart.checkout') }}" class="btn btn-success w-100 fw-600">
                    <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2 btn-sm">Continue Shopping</a>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="bi bi-bag-x" style="font-size:5rem;color:#d1d5db;"></i>
        <h5 class="mt-3 text-muted">Your cart is empty</h5>
        <a href="{{ route('products.index') }}" class="btn btn-success mt-2">Start Shopping</a>
    </div>
    @endif
</div>
@endsection
