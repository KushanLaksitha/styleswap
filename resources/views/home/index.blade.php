@extends('layouts.app')
@section('title', 'StyleSwap – Sustainable Fashion Marketplace')

@section('content')
<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="eco-tag mb-3"><i class="bi bi-recycle"></i> Sustainable Fashion</div>
                <h1 class="mb-3">Fashion That <br><em>Loves the Planet</em></h1>
                <p class="lead mb-4">Buy new, sell pre-loved, or swap items you no longer need. Join thousands of eco-conscious shoppers.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg px-4 fw-600">
                        <i class="bi bi-shop me-2"></i>Shop Now
                    </a>
                    <a href="{{ route('swap.index') }}" class="btn btn-lg px-4 fw-600" style="background:var(--gold);color:#fff;border:none;">
                        <i class="bi bi-arrow-left-right me-2"></i>Start Swapping
                    </a>
                </div>
                <div class="mt-4 d-flex gap-4">
                    <div><div class="fw-700 fs-5 text-white">10K+</div><div class="small opacity-75">Items Listed</div></div>
                    <div><div class="fw-700 fs-5 text-white">5K+</div><div class="small opacity-75">Happy Users</div></div>
                    <div><div class="fw-700 fs-5 text-white">2K+</div><div class="small opacity-75">Successful Swaps</div></div>
                </div>
            </div>
            <div class="col-lg-6 text-center d-none d-lg-block">
                <div style="background:rgba(255,255,255,.1);border-radius:20px;padding:40px;backdrop-filter:blur(10px);">
                    <i class="bi bi-bag-heart" style="font-size:8rem;opacity:.6;color:#fff;"></i>
                    <p class="mt-3 opacity-75 fw-500">Swap • Buy • Sell</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORIES -->
<section class="py-5" style="background:var(--cream)">
    <div class="container">
        <h2 class="section-title text-center">Browse Categories</h2>
        <p class="section-subtitle text-center">Find your style</p>
        <div class="row g-3 justify-content-center">
            @foreach($categories as $cat)
            <div class="col-6 col-md-3 col-lg-2">
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="text-decoration-none">
                    <div class="card text-center p-3 h-100 category-card" style="transition:.2s">
                        <div style="font-size:2rem;margin-bottom:8px;">{{ $cat->icon ?? '👗' }}</div>
                        <div class="fw-600 text-dark" style="font-size:.9rem;">{{ $cat->name }}</div>
                        <div class="text-muted small">{{ $cat->products_count }} items</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
@if($featuredProducts->count())
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">Featured Picks</h2>
                <p class="section-subtitle mb-0">Curated by our team</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-success">View All</a>
        </div>
        <div class="row g-3">
            @foreach($featuredProducts as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- SWAP SECTION -->
@if($swapItems->count())
<section class="py-5" style="background:linear-gradient(135deg,#ecfdf5,#f0fdf4);">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="section-title mb-1">🔄 Available for Swap</h2>
                <p class="section-subtitle mb-0">Trade your clothes, not money</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('swap.index') }}" class="btn btn-outline-success">Browse All Swaps</a>
            </div>
        </div>
        <div class="row g-3">
            @foreach($swapItems as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- HOW IT WORKS -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-2">How StyleSwap Works</h2>
        <p class="section-subtitle text-center">Simple, sustainable, smart</p>
        <div class="row g-4 mt-2">
            <div class="col-md-4 text-center">
                <div style="width:72px;height:72px;background:#ecfdf5;border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;">🛍️</div>
                <h5>Browse & Buy</h5>
                <p class="text-muted small">Shop thousands of new and pre-loved fashion items. Filter by size, brand, condition, and price.</p>
            </div>
            <div class="col-md-4 text-center">
                <div style="width:72px;height:72px;background:#fef3c7;border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;">🔄</div>
                <h5>Swap Items</h5>
                <p class="text-muted small">See something you love? Offer one of your items in exchange. Admin verified for safety.</p>
            </div>
            <div class="col-md-4 text-center">
                <div style="width:72px;height:72px;background:#ede9fe;border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;">♻️</div>
                <h5>Save the Planet</h5>
                <p class="text-muted small">Every swap and second-hand purchase reduces fashion waste. Together we make fashion sustainable.</p>
            </div>
        </div>
    </div>
</section>

<!-- NEW ARRIVALS -->
@if($newArrivals->count())
<section class="py-5" style="background:var(--cream)">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">New Arrivals</h2>
                <p class="section-subtitle mb-0">Fresh drops this week</p>
            </div>
            <a href="{{ route('products.index', ['condition' => 'new']) }}" class="btn btn-outline-success">View All</a>
        </div>
        <div class="row g-3">
            @foreach($newArrivals as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
