{{-- resources/views/user/wishlist.blade.php --}}
@extends('layouts.app')
@section('title', 'My Wishlist')
@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('user.partials.sidebar')</div>
        <div class="col-lg-9">
            <h4 class="mb-4">My Wishlist ({{ $wishlist->total() }})</h4>
            @if($wishlist->count())
            <div class="row g-3">
                @foreach($wishlist as $item)
                    @include('products.partials.card', ['product' => $item->product])
                @endforeach
            </div>
            <div class="mt-3">{{ $wishlist->links() }}</div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-heart" style="font-size:4rem;color:#d1d5db;"></i>
                <h5 class="mt-3 text-muted">Your wishlist is empty</h5>
                <a href="{{ route('products.index') }}" class="btn btn-success mt-2">Explore Products</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
