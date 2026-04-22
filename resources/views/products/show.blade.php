@extends('layouts.app')
@section('title', $product->name . ' – StyleSwap')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Shop</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($product->name, 40) }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- IMAGE -->
        <div class="col-lg-5">
            <div class="card p-2" style="border-radius:16px;">
                <img src="{{ $product->image_url }}" class="img-fluid rounded" alt="{{ $product->name }}" style="max-height:480px;object-fit:cover;width:100%;">
            </div>
            @if($product->gallery && count($product->gallery))
            <div class="d-flex gap-2 mt-2">
                @foreach($product->gallery as $img)
                    <img src="{{ asset('storage/'.$img) }}" width="72" height="72" class="rounded border" style="object-fit:cover;cursor:pointer;" onclick="document.querySelector('.main-img').src=this.src">
                @endforeach
            </div>
            @endif
        </div>

        <!-- DETAILS -->
        <div class="col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-success">{{ $product->condition_label }}</span>
                @if($product->available_for_swap)<span class="badge" style="background:var(--gold)">🔄 Swap Available</span>@endif
                @if($product->featured)<span class="badge bg-info">⭐ Featured</span>@endif
            </div>

            <h1 style="font-size:1.7rem;font-weight:700;" class="mb-2">{{ $product->name }}</h1>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stars">
                    @for($i=1;$i<=5;$i++)
                        <i class="bi bi-star{{ $i <= round($product->average_rating) ? '-fill' : '' }}"></i>
                    @endfor
                </div>
                <span class="text-muted small">({{ $product->approvedReviews->count() }} reviews)</span>
                <span class="text-muted small"><i class="bi bi-eye me-1"></i>{{ $product->views }} views</span>
            </div>

            <div class="price mb-3" style="font-size:1.8rem;">LKR {{ number_format($product->price, 2) }}</div>

            <!-- Details Table -->
            <table class="table table-sm mb-4" style="max-width:360px;">
                @if($product->brand)<tr><th class="text-muted fw-normal">Brand</th><td>{{ $product->brand }}</td></tr>@endif
                @if($product->size)<tr><th class="text-muted fw-normal">Size</th><td>{{ $product->size }}</td></tr>@endif
                @if($product->color)<tr><th class="text-muted fw-normal">Color</th><td>{{ $product->color }}</td></tr>@endif
                <tr><th class="text-muted fw-normal">Category</th><td>{{ $product->category->name }}</td></tr>
                <tr><th class="text-muted fw-normal">Listed by</th><td>{{ $product->user->name }}</td></tr>
            </table>

            <p class="text-muted mb-4">{{ $product->description }}</p>

            <!-- ACTION BUTTONS -->
            <div class="d-flex gap-3 flex-wrap">
                @if(in_array($product->type, ['sell', 'both']))
                    @auth
                    <form method="POST" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <button class="btn btn-success btn-lg px-4">
                            <i class="bi bi-bag-plus me-2"></i>Add to Cart
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-success btn-lg px-4">
                        <i class="bi bi-bag-plus me-2"></i>Add to Cart
                    </a>
                    @endauth
                @endif

                @if($product->available_for_swap)
                    @auth
                    <a href="{{ route('swap.request.form', $product) }}" class="btn btn-lg px-4" style="background:var(--gold);color:#fff;border:none;font-weight:600;">
                        <i class="bi bi-arrow-left-right me-2"></i>Request Swap
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-lg px-4" style="background:var(--gold);color:#fff;border:none;">
                        <i class="bi bi-arrow-left-right me-2"></i>Request Swap
                    </a>
                    @endauth
                @endif

                @auth
                <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                    @csrf
                    <button class="btn btn-outline-danger btn-lg px-3" title="Wishlist">
                        <i class="bi bi-heart{{ $product->isInWishlist() ? '-fill' : '' }}"></i>
                    </button>
                </form>
                @endauth
            </div>
        </div>
    </div>

    <!-- REVIEWS -->
    <div class="row mt-5">
        <div class="col-lg-8">
            <h4 class="mb-4">Customer Reviews</h4>

            @auth
            <div class="card p-4 mb-4">
                <h6 class="mb-3">Write a Review</h6>
                <form method="POST" action="{{ route('products.review', $product) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-600">Rating</label>
                        <div class="d-flex gap-2">
                            @for($i=1;$i<=5;$i++)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required>
                                <label class="form-check-label" for="star{{ $i }}">{{ $i }}★</label>
                            </div>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm">Submit Review</button>
                </form>
            </div>
            @endauth

            @forelse($product->approvedReviews as $review)
            <div class="card p-3 mb-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="{{ $review->user->avatar_url }}" width="36" height="36" class="rounded-circle" alt="">
                    <div>
                        <div class="fw-600 small">{{ $review->user->name }}</div>
                        <div class="stars small">
                            @for($i=1;$i<=5;$i++)<i class="bi bi-star{{ $i<=$review->rating ? '-fill' : '' }}"></i>@endfor
                        </div>
                    </div>
                    <span class="ms-auto text-muted small">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                <p class="mb-0 small text-muted">{{ $review->comment }}</p>
            </div>
            @empty
            <p class="text-muted">No reviews yet. Be the first to review!</p>
            @endforelse
        </div>
    </div>

    <!-- RELATED PRODUCTS -->
    @if($related->count())
    <div class="mt-5">
        <h4 class="mb-4">Related Products</h4>
        <div class="row g-3">
            @foreach($related as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
