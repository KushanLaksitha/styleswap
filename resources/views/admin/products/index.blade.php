@extends('layouts.admin')
@section('title', 'Products')
@section('page-title', 'Product Management')

@section('content')
<!-- Filter Bar -->
<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search product name..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
                <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover admin-table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Seller</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Condition</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $product->image_url }}" width="44" height="44" class="rounded" style="object-fit:cover;" alt="">
                            <div>
                                <div class="fw-600 small">{{ Str::limit($product->name, 35) }}</div>
                                <div class="text-muted" style="font-size:.72rem;">{{ $product->created_at->format('d M Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="small">{{ $product->user->name }}</td>
                    <td class="small">{{ $product->category->name }}</td>
                    <td class="small fw-600">LKR {{ number_format($product->price) }}</td>
                    <td><span class="badge bg-secondary small">{{ $product->condition }}</span></td>
                    <td>
                        @php $colors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger']; @endphp
                        <span class="badge bg-{{ $colors[$product->status] }}">{{ ucfirst($product->status) }}</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.products.featured', $product) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $product->featured ? 'btn-warning' : 'btn-outline-secondary' }}" title="Toggle Featured">
                                <i class="bi bi-star{{ $product->featured ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            @if($product->status === 'pending')
                            <form method="POST" action="{{ route('admin.products.approve', $product) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.products.reject', $product) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-danger" title="Reject"><i class="bi bi-x-lg"></i></button>
                            </form>
                            @endif
                            <a href="{{ route('products.show', $product) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="card-footer">{{ $products->links() }}</div>
    @endif
</div>
@endsection
