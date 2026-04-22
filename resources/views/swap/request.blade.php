@extends('layouts.app')
@section('title', 'Request Swap')
@section('content')
<div class="container py-5" style="max-width:760px;">
    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>

    <h4 class="fw-700 mb-1">Request a Swap</h4>
    <p class="text-muted mb-4">Choose one of your items to offer in exchange.</p>

    <!-- Item being requested -->
    <div class="card p-4 mb-4" style="border:2px solid var(--green-light);">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $product->image_url }}" width="80" height="80"
                 class="rounded" style="object-fit:cover;" alt="">
            <div>
                <div class="small text-muted mb-1">You want this item</div>
                <div class="fw-700 fs-6">{{ $product->name }}</div>
                <div class="small text-muted">{{ $product->category->name }} · {{ $product->condition_label }}</div>
                <div class="fw-600 mt-1" style="color:var(--green-mid)">LKR {{ number_format($product->price) }}</div>
                <div class="small text-muted">Owned by <strong>{{ $product->user->name }}</strong></div>
            </div>
        </div>
    </div>

    <div class="text-center my-3" style="font-size:1.8rem;">⇄</div>

    @if($myProducts->count())
    <form method="POST" action="{{ route('swap.request.send', $product) }}">
        @csrf
        <div class="card p-4 mb-4">
            <h6 class="fw-700 mb-3">Choose your item to offer</h6>
            <div class="row g-3">
                @foreach($myProducts as $myItem)
                <div class="col-md-6">
                    <label class="d-block" style="cursor:pointer;">
                        <input type="radio" name="offered_product_id" value="{{ $myItem->id }}"
                               class="d-none swap-radio" required>
                        <div class="card p-3 swap-option-card" style="border:2px solid #e5e7eb;transition:.2s;">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $myItem->image_url }}" width="56" height="56"
                                     class="rounded" style="object-fit:cover;" alt="">
                                <div>
                                    <div class="fw-600 small">{{ $myItem->name }}</div>
                                    <div class="small text-muted">{{ $myItem->condition_label }}</div>
                                    <div class="small fw-600" style="color:var(--green-mid)">LKR {{ number_format($myItem->price) }}</div>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
                @endforeach
            </div>
        </div>

        <div class="card p-4 mb-4">
            <label class="form-label small fw-600">Message to Owner (optional)</label>
            <textarea name="message" class="form-control" rows="3"
                      placeholder="Introduce yourself or describe why you want to swap...">{{ old('message') }}</textarea>
        </div>

        <div class="swap-info-box mb-4">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-shield-check text-success fs-5 mt-1"></i>
                <div>
                    <div class="fw-600 small">Admin-Verified Swaps</div>
                    <div class="small text-muted">Your swap request will be reviewed by our team before being approved. Both parties will be notified once approved.</div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-success px-4 fw-600">
                <i class="bi bi-arrow-left-right me-2"></i>Send Swap Request
            </button>
            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
    @else
    <div class="card p-4 text-center">
        <i class="bi bi-bag-x" style="font-size:3rem;color:#d1d5db;"></i>
        <h6 class="mt-3 fw-700">No items to offer</h6>
        <p class="text-muted small">You need to have at least one approved swap-eligible item to send a swap request.</p>
        <a href="{{ route('products.create') }}" class="btn btn-success btn-sm mt-2">List an Item</a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.swap-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.swap-option-card').forEach(c => {
            c.style.borderColor = '#e5e7eb';
            c.style.background = '#fff';
        });
        if (this.checked) {
            this.closest('label').querySelector('.swap-option-card').style.borderColor = 'var(--green-mid)';
            this.closest('label').querySelector('.swap-option-card').style.background = '#f0fdf4';
        }
    });
});
</script>
@endpush
