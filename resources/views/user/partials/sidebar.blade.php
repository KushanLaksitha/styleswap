<div class="card">
    <!-- Profile header -->
    <div class="card-body text-center p-4" style="background:linear-gradient(135deg,var(--green-dark),var(--green-mid));border-radius:12px 12px 0 0;">
        <img src="{{ auth()->user()->avatar_url }}" width="72" height="72"
             class="rounded-circle border border-3 border-white mb-2" alt="">
        <div class="text-white fw-700">{{ auth()->user()->name }}</div>
        <div class="text-white small opacity-75">{{ auth()->user()->email }}</div>
        @if(auth()->user()->seller_verified)
            <span class="badge bg-warning text-dark mt-1"><i class="bi bi-patch-check-fill me-1"></i>Verified Seller</span>
        @endif
    </div>

    <!-- Nav links -->
    <div class="list-group list-group-flush rounded-bottom">
        <a href="{{ route('dashboard') }}"
           class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('user.orders') }}"
           class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ request()->routeIs('user.orders*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> My Orders
        </a>
        <a href="{{ route('user.products') }}"
           class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ request()->routeIs('user.products') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> My Products
        </a>
        <a href="{{ route('user.swaps') }}"
           class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ request()->routeIs('user.swaps') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Swap Requests
        </a>
        <a href="{{ route('user.wishlist') }}"
           class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ request()->routeIs('user.wishlist') ? 'active' : '' }}">
            <i class="bi bi-heart"></i> Wishlist
        </a>
        <a href="{{ route('products.create') }}"
           class="list-group-item list-group-item-action d-flex align-items-center gap-2 text-success fw-600">
            <i class="bi bi-plus-circle"></i> Sell an Item
        </a>
        <a href="{{ route('user.profile') }}"
           class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ request()->routeIs('user.profile') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Profile Settings
        </a>
    </div>
</div>

<style>
.list-group-item.active {
    background: var(--green-mid) !important;
    border-color: var(--green-mid) !important;
    color: #fff !important;
}
.list-group-item { font-size: .9rem; font-weight: 500; }
</style>
