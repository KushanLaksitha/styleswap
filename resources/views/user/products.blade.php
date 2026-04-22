{{-- ============= user/products.blade.php ============= --}}
@extends('layouts.app')
@section('title', 'My Products')
@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('user.partials.sidebar')</div>
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">My Products</h4>
                <a href="{{ route('products.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>List New Item
                </a>
            </div>

            @forelse($products as $product)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $product->image_url }}" width="64" height="64"
                             class="rounded" style="object-fit:cover;" alt="">
                        <div class="flex-fill">
                            <div class="fw-700">{{ $product->name }}</div>
                            <div class="small text-muted">{{ $product->category->name }} · {{ $product->condition_label }}</div>
                            <div class="small fw-600 mt-1" style="color:var(--green-mid)">LKR {{ number_format($product->price) }}</div>
                        </div>
                        @php $statusColors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger']; @endphp
                        <span class="badge bg-{{ $statusColors[$product->status] }}">{{ ucfirst($product->status) }}</span>
                        @if($product->featured)<span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Featured</span>@endif
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('user.product.delete', $product) }}"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-grid-3x3" style="font-size:4rem;color:#d1d5db;"></i>
                <h5 class="mt-3 text-muted">No products listed yet</h5>
                <a href="{{ route('products.create') }}" class="btn btn-success mt-2">List Your First Item</a>
            </div>
            @endforelse
            @if($products->hasPages())<div class="mt-3">{{ $products->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
