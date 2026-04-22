<div class="col-6 col-md-4 col-lg-3">
    <div class="card product-card h-100">
        <div class="card-img-wrap">
            <a href="{{ route('products.show', $product) }}">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
            </a>
            <!-- Condition Badge -->
            <span class="condition-badge {{ match($product->condition) {
                'new' => 'bg-success text-white',
                'like_new' => 'bg-info text-white',
                'good' => 'bg-warning text-dark',
                default => 'bg-secondary text-white'
            } }}">{{ $product->condition_label }}</span>
            <!-- Swap Badge -->
            @if($product->available_for_swap)
                <span class="swap-badge">🔄 Swap</span>
            @endif
            <!-- Wishlist button -->
            @auth
            <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="position-absolute bottom-0 end-0 m-2">
                @csrf
                <button type="submit" class="btn btn-sm rounded-circle" style="width:32px;height:32px;padding:0;background:rgba(255,255,255,.85);border:none;" title="Wishlist">
                    <i class="bi bi-heart{{ $product->isInWishlist() ? '-fill text-danger' : '' }}"></i>
                </button>
            </form>
            @endauth
        </div>
        <div class="card-body p-3">
            <div class="text-muted small mb-1">{{ $product->category->name ?? '' }}</div>
            <h6 class="card-title mb-1">
                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
            </h6>
            @if($product->brand)
                <div class="text-muted small mb-2">{{ $product->brand }}@if($product->size) · {{ $product->size }}@endif</div>
            @endif
            <div class="d-flex align-items-center justify-content-between mt-auto">
                <span class="price">LKR {{ number_format($product->price, 2) }}</span>
                <form method="POST" action="{{ route('cart.add', $product) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-success" title="Add to Cart">
                        <i class="bi bi-bag-plus"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
