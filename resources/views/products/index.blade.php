@extends('layouts.app')
@section('title', 'Shop – StyleSwap')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <!-- FILTER SIDEBAR -->
        <div class="col-lg-3">
            <div class="card filter-card p-3 sticky-top" style="top:80px;">
                <h5 class="filter-title mb-3"><i class="bi bi-funnel me-2"></i>Filters</h5>
                <form method="GET" action="{{ route('products.index') }}" id="filterForm">
                    <!-- Search -->
                    <div class="mb-3">
                        <label class="form-label small fw-600">Search</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Brand, name..." value="{{ request('search') }}">
                    </div>
                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label small fw-600">Category</label>
                        <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Condition -->
                    <div class="mb-3">
                        <label class="form-label small fw-600">Condition</label>
                        <select name="condition" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Any Condition</option>
                            <option value="new" {{ request('condition')=='new' ? 'selected':'' }}>Brand New</option>
                            <option value="like_new" {{ request('condition')=='like_new' ? 'selected':'' }}>Like New</option>
                            <option value="good" {{ request('condition')=='good' ? 'selected':'' }}>Good</option>
                            <option value="fair" {{ request('condition')=='fair' ? 'selected':'' }}>Fair</option>
                        </select>
                    </div>
                    <!-- Type -->
                    <div class="mb-3">
                        <label class="form-label small fw-600">Listing Type</label>
                        <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Types</option>
                            <option value="sell" {{ request('type')=='sell' ? 'selected':'' }}>For Sale</option>
                            <option value="swap" {{ request('type')=='swap' ? 'selected':'' }}>For Swap</option>
                            <option value="both" {{ request('type')=='both' ? 'selected':'' }}>Sale & Swap</option>
                        </select>
                    </div>
                    <!-- Price -->
                    <div class="mb-3">
                        <label class="form-label small fw-600">Price Range (LKR)</label>
                        <div class="d-flex gap-2">
                            <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
                            <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
                        </div>
                    </div>
                    <!-- Brand -->
                    @if($brands->count())
                    <div class="mb-3">
                        <label class="form-label small fw-600">Brand</label>
                        <select name="brand" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Brands</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand }}" {{ request('brand')==$brand ? 'selected':'' }}>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-sm flex-fill">Apply</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- PRODUCTS GRID -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0">{{ $products->total() }} Products</h4>
                    @if(request('search'))
                        <small class="text-muted">Results for "{{ request('search') }}"</small>
                    @endif
                </div>
                <div class="d-flex align-items-center gap-2">
                    <label class="small text-muted">Sort:</label>
                    <select name="sort" class="form-select form-select-sm" style="width:auto" onchange="window.location.href='?'+new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)),sort:this.value})">
                        <option value="latest" {{ request('sort','latest')=='latest' ? 'selected':'' }}>Latest</option>
                        <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected':'' }}>Price: Low–High</option>
                        <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected':'' }}>Price: High–Low</option>
                        <option value="popular" {{ request('sort')=='popular' ? 'selected':'' }}>Most Popular</option>
                    </select>
                </div>
            </div>

            @if($products->count())
                <div class="row g-3">
                    @foreach($products as $product)
                        @include('products.partials.card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-bag-x" style="font-size:4rem;color:#d1d5db;"></i>
                    <h5 class="mt-3 text-muted">No products found</h5>
                    <p class="text-muted">Try adjusting your filters</p>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-success">Clear Filters</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
