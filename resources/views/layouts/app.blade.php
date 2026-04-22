<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StyleSwap') – Sustainable Fashion</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green-dark:  #1b4332;
            --green-mid:   #2d6a4f;
            --green-light: #52b788;
            --cream:       #f8f5f0;
            --warm-white:  #fdfcfa;
            --text-dark:   #1a1a1a;
            --text-muted:  #6b7280;
            --border:      #e8e2d9;
            --gold:        #d4a843;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--warm-white);
            color: var(--text-dark);
        }
        h1, h2, h3, h4, .brand-font { font-family: 'Playfair Display', serif; }

        /* NAVBAR */
        .navbar {
            background: var(--green-dark) !important;
            padding: 14px 0;
            border-bottom: 2px solid var(--green-mid);
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: #fff !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand span { color: var(--green-light); }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; transition: color .2s; }
        .nav-link:hover { color: var(--green-light) !important; }
        .navbar .btn-outline-light { border-color: rgba(255,255,255,0.4); font-size: .85rem; }
        .cart-badge {
            position: absolute; top: -6px; right: -8px;
            background: var(--gold); color: #fff;
            border-radius: 50%; width: 18px; height: 18px;
            font-size: 11px; display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }

        /* BUTTONS */
        .btn-primary, .btn-success {
            background: var(--green-mid) !important;
            border-color: var(--green-mid) !important;
            font-weight: 600;
        }
        .btn-primary:hover, .btn-success:hover {
            background: var(--green-dark) !important;
            border-color: var(--green-dark) !important;
        }
        .btn-outline-success {
            border-color: var(--green-mid) !important;
            color: var(--green-mid) !important;
            font-weight: 600;
        }
        .btn-outline-success:hover {
            background: var(--green-mid) !important;
            color: #fff !important;
        }

        /* CARDS */
        .card { border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 1px 8px rgba(0,0,0,.04); }
        .card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.09); transition: box-shadow .25s; }

        /* PRODUCT CARD */
        .product-card { overflow: hidden; transition: transform .25s, box-shadow .25s; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.11); }
        .product-card .card-img-wrap {
            height: 240px; overflow: hidden; background: var(--cream);
            position: relative;
        }
        .product-card .card-img-wrap img {
            width: 100%; height: 100%; object-fit: cover; transition: transform .4s;
        }
        .product-card:hover .card-img-wrap img { transform: scale(1.05); }
        .product-card .condition-badge {
            position: absolute; top: 10px; left: 10px;
            padding: 3px 10px; border-radius: 20px;
            font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;
        }
        .product-card .swap-badge {
            position: absolute; top: 10px; right: 10px;
            background: var(--gold); color: #fff;
            padding: 3px 10px; border-radius: 20px;
            font-size: .72rem; font-weight: 700;
        }
        .product-card .card-title {
            font-family: 'DM Sans', sans-serif;
            font-weight: 600; font-size: .95rem;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .product-card .price { color: var(--green-mid); font-weight: 700; font-size: 1.05rem; }

        /* SECTION HEADERS */
        .section-title {
            font-size: 1.8rem; font-weight: 700;
            color: var(--green-dark); margin-bottom: 6px;
        }
        .section-subtitle { color: var(--text-muted); margin-bottom: 2rem; }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, var(--green-dark) 0%, var(--green-mid) 60%, #74c69d 100%);
            color: #fff; padding: 100px 0 80px;
            position: relative; overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .hero h1 { font-size: 3rem; font-weight: 700; line-height: 1.2; }
        .hero .lead { font-size: 1.2rem; opacity: .88; }

        /* ALERTS */
        .alert-success { background: #d1fae5; border-color: #6ee7b7; color: #065f46; }

        /* FOOTER */
        footer {
            background: var(--green-dark); color: rgba(255,255,255,.8);
            padding: 50px 0 24px; margin-top: 80px;
        }
        footer h5 { color: #fff; font-family: 'Playfair Display', serif; margin-bottom: 16px; }
        footer a { color: rgba(255,255,255,.6); text-decoration: none; }
        footer a:hover { color: var(--green-light); }
        .footer-brand { font-size: 1.5rem; font-weight: 700; color: #fff; }
        .footer-brand span { color: var(--green-light); }
        .eco-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(82,183,136,.15); color: var(--green-light);
            border: 1px solid rgba(82,183,136,.3);
            padding: 4px 12px; border-radius: 20px; font-size: .8rem; font-weight: 600;
        }

        /* SIDEBAR FILTER */
        .filter-card { background: var(--cream); border: 1px solid var(--border); }
        .filter-title { font-size: 1rem; font-weight: 700; color: var(--green-dark); }

        /* STAR RATING */
        .stars { color: var(--gold); }
        .star-empty { color: #d1d5db; }

        /* SWAP BUBBLE */
        .swap-info-box {
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border: 1px solid #6ee7b7; border-radius: 12px; padding: 20px;
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .hero { padding: 60px 0 50px; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            Style<span>Swap</span> <span class="eco-tag ms-2"><i class="bi bi-leaf-fill"></i> Eco</span>
        </a>
        <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto gap-1 ms-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index', ['type'=>'swap']) }}">Swap</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index', ['category'=>'men']) }}">Men</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index', ['category'=>'women']) }}">Women</a></li>
            </ul>

            <!-- Search -->
            <form class="d-flex me-3" action="{{ route('search') }}" method="GET">
                <div class="input-group input-group-sm" style="width:220px">
                    <input type="text" name="q" class="form-control" placeholder="Search fashion..." value="{{ request('q') }}">
                    <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm position-relative">
                        <i class="bi bi-bag"></i>
                        @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count(); @endphp
                        @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <!-- Sell Button -->
                    <a href="{{ route('products.create') }}" class="btn btn-sm" style="background:var(--gold);color:#fff;font-weight:600;">
                        <i class="bi bi-plus-circle me-1"></i>Sell
                    </a>
                    <!-- User dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ Str::limit(auth()->user()->name, 12) }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.orders') }}"><i class="bi bi-box-seam me-2"></i>My Orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.products') }}"><i class="bi bi-grid me-2"></i>My Products</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.wishlist') }}"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                            @if(auth()->user()->isAdmin())
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-success fw-bold" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-check me-2"></i>Admin Panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm" style="background:var(--green-light);color:#fff;font-weight:600;">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- FLASH MESSAGES -->
@if(session('success'))
<div class="alert alert-success alert-dismissible m-0 rounded-0 text-center py-2" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible m-0 rounded-0 text-center py-2" role="alert">
    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- CONTENT -->
@yield('content')

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="footer-brand mb-2">Style<span>Swap</span></div>
                <p class="small opacity-75">Sustainable fashion marketplace. Buy, sell, and swap pre-loved clothing. Together we reduce fashion waste.</p>
                <div class="eco-tag"><i class="bi bi-recycle"></i> Carbon-conscious shopping</div>
            </div>
            <div class="col-md-2">
                <h5>Shop</h5>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('products.index') }}">All Products</a></li>
                    <li><a href="{{ route('products.index', ['category'=>'men']) }}">Men</a></li>
                    <li><a href="{{ route('products.index', ['category'=>'women']) }}">Women</a></li>
                    <li><a href="{{ route('products.index', ['category'=>'accessories']) }}">Accessories</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h5>Swap</h5>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('swap.index') }}">Browse Swaps</a></li>
                    <li><a href="{{ route('products.create') }}">List Item</a></li>
                    <li><a href="{{ route('user.swaps') }}">My Swaps</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Why StyleSwap?</h5>
                <ul class="list-unstyled small">
                    <li><i class="bi bi-leaf text-success me-2"></i>Eco-friendly fashion</li>
                    <li><i class="bi bi-shield-check text-success me-2"></i>Verified sellers</li>
                    <li><i class="bi bi-arrow-repeat text-success me-2"></i>Unique swap system</li>
                    <li><i class="bi bi-truck text-success me-2"></i>Fast delivery</li>
                </ul>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,.1)">
        <div class="d-flex justify-content-between align-items-center small opacity-50">
            <span>© {{ date('Y') }} StyleSwap. All rights reserved.</span>
            <span>Made with <i class="bi bi-heart-fill text-danger"></i> for sustainable fashion</span>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
