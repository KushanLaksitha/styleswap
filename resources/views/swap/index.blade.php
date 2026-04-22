@extends('layouts.app')
@section('title', 'Browse Swaps')
@section('content')
<div class="container py-5">
    <!-- Swap Hero Banner -->
    <div class="rounded-3 p-4 mb-5 text-center" style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);border:1px solid #6ee7b7;">
        <div style="font-size:2.5rem;">🔄</div>
        <h3 class="fw-700 mt-2" style="color:var(--green-dark)">StyleSwap Exchange</h3>
        <p class="text-muted mb-3">Found something you love? Offer one of your items in exchange. <br>All swaps are reviewed and verified by our admin team.</p>
        <a href="{{ route('products.create') }}" class="btn btn-success px-4">
            <i class="bi bi-plus-circle me-2"></i>List Your Item for Swap
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-700 mb-0">{{ $swapItems->total() }} Items Available for Swap</h5>
    </div>

    @if($swapItems->count())
    <div class="row g-3">
        @foreach($swapItems as $product)
            @include('products.partials.card', ['product' => $product])
        @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $swapItems->links() }}</div>
    @else
    <div class="text-center py-5">
        <i class="bi bi-arrow-left-right" style="font-size:4rem;color:#d1d5db;"></i>
        <h5 class="mt-3 text-muted">No swap items available yet.</h5>
    </div>
    @endif
</div>
@endsection
