@extends('layouts.admin')
@section('title', 'User: ' . $user->name)
@section('page-title', 'User Profile')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <h5 class="mb-0 fw-700">{{ $user->name }}</h5>
    <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($user->status) }}</span>
    <span class="badge {{ $user->role === 'seller' ? 'bg-info' : 'bg-secondary' }}">
        {{ ucfirst($user->role) }}
        @if($user->seller_verified) <i class="bi bi-check-circle-fill"></i> @endif
    </span>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4 text-center mb-4">
            <img src="{{ $user->avatar_url }}" width="90" height="90"
                 class="rounded-circle mx-auto border border-3" style="border-color:var(--green-mid)!important;" alt="">
            <h5 class="fw-700 mt-3 mb-1">{{ $user->name }}</h5>
            <p class="text-muted small mb-0">{{ $user->email }}</p>
            @if($user->phone)<p class="text-muted small mb-0">{{ $user->phone }}</p>@endif
            @if($user->address)<p class="text-muted small mt-1">{{ $user->address }}</p>@endif
            <div class="mt-3 d-flex gap-2 justify-content-center">
                <form method="POST" action="{{ route('admin.users.status', $user) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm {{ $user->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }}">
                        <i class="bi bi-{{ $user->status === 'active' ? 'pause' : 'play' }}-fill me-1"></i>
                        {{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                @if(!$user->seller_verified)
                <form method="POST" action="{{ route('admin.users.verify-seller', $user) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-outline-info">
                        <i class="bi bi-patch-check me-1"></i>Verify Seller
                    </button>
                </form>
                @endif
            </div>
        </div>

        <div class="card p-4">
            <h6 class="fw-700 mb-3">Account Info</h6>
            <table class="table table-sm mb-0">
                <tr><th class="text-muted fw-normal small">Joined</th><td class="small">{{ $user->created_at->format('d M Y') }}</td></tr>
                <tr><th class="text-muted fw-normal small">Products</th><td class="small">{{ $user->products->count() }}</td></tr>
                <tr><th class="text-muted fw-normal small">Orders</th><td class="small">{{ $user->orders->count() }}</td></tr>
                <tr><th class="text-muted fw-normal small">Seller</th><td class="small">{{ $user->seller_verified ? '✅ Verified' : '❌ Not verified' }}</td></tr>
            </table>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Products -->
        <div class="card mb-4">
            <div class="card-header bg-white fw-700">Products ({{ $user->products->count() }})</div>
            <div class="card-body p-0">
                @forelse($user->products->take(5) as $product)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <img src="{{ $product->image_url }}" width="44" height="44" class="rounded" style="object-fit:cover;" alt="">
                    <div class="flex-fill">
                        <div class="fw-600 small">{{ $product->name }}</div>
                        <div class="text-muted" style="font-size:.75rem;">{{ $product->category->name ?? '' }}</div>
                    </div>
                    <div class="small fw-600">LKR {{ number_format($product->price) }}</div>
                    @php $statusColors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger']; @endphp
                    <span class="badge bg-{{ $statusColors[$product->status] }}">{{ ucfirst($product->status) }}</span>
                </div>
                @empty
                <div class="p-3 text-muted small">No products listed.</div>
                @endforelse
            </div>
        </div>

        <!-- Orders -->
        <div class="card">
            <div class="card-header bg-white fw-700">Orders ({{ $user->orders->count() }})</div>
            <div class="card-body p-0">
                @forelse($user->orders->take(5) as $order)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="flex-fill">
                        <div class="fw-600 small">{{ $order->order_number }}</div>
                        <div class="text-muted" style="font-size:.75rem;">{{ $order->created_at->format('d M Y') }}</div>
                    </div>
                    <div class="small fw-600">LKR {{ number_format($order->total) }}</div>
                    @php $colors=['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                    <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">View</a>
                </div>
                @empty
                <div class="p-3 text-muted small">No orders placed.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
