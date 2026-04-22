@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<div class="container py-5" style="max-width:900px;">
    <h4 class="mb-4 fw-700"><i class="bi bi-credit-card me-2"></i>Checkout</h4>

    <form method="POST" action="{{ route('cart.order') }}">
        @csrf
        <div class="row g-4">
            <!-- Shipping -->
            <div class="col-lg-7">
                <div class="card p-4 mb-4">
                    <h6 class="fw-700 mb-3">Shipping Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-600">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_name" class="form-control @error('shipping_name') is-invalid @enderror"
                                   value="{{ old('shipping_name', auth()->user()->name) }}" required>
                            @error('shipping_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-600">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_phone" class="form-control @error('shipping_phone') is-invalid @enderror"
                                   value="{{ old('shipping_phone', auth()->user()->phone) }}" required>
                            @error('shipping_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-600">Delivery Address <span class="text-danger">*</span></label>
                            <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror"
                                      rows="3" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                            @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-600">Order Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="card p-4">
                    <h6 class="fw-700 mb-3">Payment Method</h6>
                    <div class="d-flex flex-column gap-3">
                        <label class="d-flex align-items-center gap-3 p-3 border rounded cursor-pointer" style="cursor:pointer;">
                            <input type="radio" name="payment_method" value="cod" {{ old('payment_method','cod')=='cod'?'checked':'' }} required>
                            <div>
                                <div class="fw-600">Cash on Delivery</div>
                                <div class="small text-muted">Pay when your order arrives</div>
                            </div>
                            <span class="ms-auto badge bg-success">Free</span>
                        </label>
                        <label class="d-flex align-items-center gap-3 p-3 border rounded" style="cursor:pointer;">
                            <input type="radio" name="payment_method" value="dummy" {{ old('payment_method')=='dummy'?'checked':'' }}>
                            <div>
                                <div class="fw-600">Online Payment (Demo)</div>
                                <div class="small text-muted">Simulated payment for demo purposes</div>
                            </div>
                            <span class="ms-auto" style="font-size:1.5rem;">💳</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-5">
                <div class="card p-4 sticky-top" style="top:80px;">
                    <h6 class="fw-700 mb-3">Order Summary</h6>
                    @foreach($cartItems as $item)
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ $item->product->image_url }}" width="46" height="46"
                             class="rounded" style="object-fit:cover;" alt="">
                        <div class="flex-fill small">
                            <div class="fw-600">{{ Str::limit($item->product->name, 28) }}</div>
                            <div class="text-muted">Qty: {{ $item->quantity }}</div>
                        </div>
                        <div class="small fw-600">LKR {{ number_format($item->subtotal) }}</div>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Subtotal</span><span>LKR {{ number_format($total) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-3">
                        <span class="text-muted">Shipping</span><span class="text-success fw-600">Free</span>
                    </div>
                    <div class="d-flex justify-content-between fw-700 fs-6 mb-4">
                        <span>Total</span>
                        <span style="color:var(--green-mid)">LKR {{ number_format($total) }}</span>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-600 py-2">
                        <i class="bi bi-check-circle me-2"></i>Place Order
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-2 btn-sm">Back to Cart</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
