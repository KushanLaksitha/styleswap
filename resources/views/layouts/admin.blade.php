<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') – StyleSwap</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0f2418;
            --sidebar-border: #1b3a28;
            --green-mid: #2d6a4f;
            --green-light: #52b788;
            --gold: #d4a843;
            --body-bg: #f4f6f4;
        }
        body { background: var(--body-bg); font-family: 'DM Sans', sans-serif; }
        #sidebar {
            width: 240px; min-height: 100vh; background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; z-index: 100;
            display: flex; flex-direction: column;
        }
        .sidebar-brand {
            padding: 22px 20px 16px;
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem; font-weight: 700; color: #fff;
            border-bottom: 1px solid var(--sidebar-border);
        }
        .sidebar-brand span { color: var(--green-light); }
        .sidebar-nav { padding: 12px 0; flex: 1; overflow-y: auto; }
        .sidebar-label {
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1.2px; color: rgba(255,255,255,.3);
            padding: 12px 20px 6px;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px; color: rgba(255,255,255,.7);
            text-decoration: none; font-weight: 500; font-size: .9rem;
            transition: all .2s; border-left: 3px solid transparent;
        }
        .sidebar-link:hover, .sidebar-link.active {
            color: #fff; background: rgba(255,255,255,.06);
            border-left-color: var(--green-light);
        }
        .sidebar-link i { font-size: 1rem; width: 20px; }
        .sidebar-link .badge { margin-left: auto; }
        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--sidebar-border);
            font-size: .8rem; color: rgba(255,255,255,.4);
        }
        #main-content {
            margin-left: 240px; min-height: 100vh;
        }
        .admin-topbar {
            background: #fff; padding: 14px 28px;
            border-bottom: 1px solid #e5e7eb;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .page-inner { padding: 28px; }
        .stat-card {
            background: #fff; border-radius: 12px;
            border: 1px solid #e5e7eb; padding: 22px;
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .stat-card .stat-value { font-size: 1.7rem; font-weight: 700; line-height: 1; }
        .stat-card .stat-label { color: #6b7280; font-size: .85rem; margin-top: 4px; }
        .admin-table th { font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: #6b7280; }
        .card { border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: none; }
        .btn-primary { background: var(--green-mid) !important; border-color: var(--green-mid) !important; font-weight: 600; }
        h1, h2, h3, h4 { font-family: 'DM Sans', sans-serif; font-weight: 700; }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<div id="sidebar">
    <div class="sidebar-brand">Style<span>Swap</span> <small class="fs-6 fw-normal opacity-50">Admin</small></div>
    <nav class="sidebar-nav">
        <div class="sidebar-label">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sidebar-label">Management</div>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Products
            @php $pendingP = \App\Models\Product::where('status','pending')->count(); @endphp
            @if($pendingP) <span class="badge bg-warning text-dark">{{ $pendingP }}</span> @endif
        </a>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Orders
        </a>
        <a href="{{ route('admin.swaps.index') }}" class="sidebar-link {{ request()->routeIs('admin.swaps*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Swaps
            @php $pendingS = \App\Models\SwapRequest::where('status','pending')->count(); @endphp
            @if($pendingS) <span class="badge bg-warning text-dark">{{ $pendingS }}</span> @endif
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <i class="bi bi-tag"></i> Categories
        </a>

        <div class="sidebar-label">Actions</div>
        <a href="{{ route('home') }}" class="sidebar-link">
            <i class="bi bi-house"></i> View Site
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </nav>
    <div class="sidebar-footer">
        Logged in as <strong class="text-white">{{ auth()->user()->name }}</strong>
    </div>
</div>

<!-- MAIN -->
<div id="main-content">
    <div class="admin-topbar">
        <h6 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h6>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ now()->format('D, d M Y') }}</span>
            <div class="d-flex align-items-center gap-2">
                <img src="{{ auth()->user()->avatar_url }}" width="32" height="32" class="rounded-circle" alt="">
                <span class="fw-600 small">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible rounded-0 m-0 py-2 text-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible rounded-0 m-0 py-2 text-center" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="page-inner">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
