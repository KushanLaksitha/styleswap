@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<!-- STAT CARDS -->
<div class="row g-4 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-icon" style="background:#ecfdf5;color:#059669"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-icon" style="background:#eff6ff;color:#3b82f6"><i class="bi bi-box-seam-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">LKR {{ number_format($stats['total_revenue']) }}</div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-icon" style="background:#fef3c7;color:#d97706"><i class="bi bi-currency-dollar"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['pending_swaps'] }}</div>
                    <div class="stat-label">Pending Swaps</div>
                </div>
                <div class="stat-icon" style="background:#fce7f3;color:#db2777"><i class="bi bi-arrow-left-right"></i></div>
            </div>
            @if($stats['pending_swaps'] > 0)
                <a href="{{ route('admin.swaps.index', ['status'=>'pending']) }}" class="btn btn-sm btn-outline-danger mt-2">Review</a>
            @endif
        </div>
    </div>
</div>

<!-- ALERTS ROW -->
@if($stats['pending_products'] > 0 || $stats['pending_reviews'] > 0)
<div class="row g-3 mb-4">
    @if($stats['pending_products'] > 0)
    <div class="col-md-6">
        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-0">
            <span><i class="bi bi-clock-fill me-2"></i><strong>{{ $stats['pending_products'] }}</strong> products awaiting approval</span>
            <a href="{{ route('admin.products.index', ['status'=>'pending']) }}" class="btn btn-sm btn-warning">Review</a>
        </div>
    </div>
    @endif
    @if($stats['pending_reviews'] > 0)
    <div class="col-md-6">
        <div class="alert alert-info d-flex justify-content-between align-items-center mb-0">
            <span><i class="bi bi-chat-dots-fill me-2"></i><strong>{{ $stats['pending_reviews'] }}</strong> reviews awaiting approval</span>
        </div>
    </div>
    @endif
</div>
@endif

<!-- CHARTS ROW -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card p-4">
            <h6 class="fw-700 mb-3">Revenue – Last 6 Months</h6>
            <canvas id="revenueChart" height="100"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3">Orders by Status</h6>
            <canvas id="statusChart" height="200"></canvas>
        </div>
    </div>
</div>

<!-- TABLES ROW -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-700 mb-3">Recent Orders</h6>
                <table class="table table-sm admin-table">
                    <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none fw-600">{{ $order->order_number }}</a></td>
                            <td>{{ $order->user->name }}</td>
                            <td>LKR {{ number_format($order->total) }}</td>
                            <td><span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">View All Orders</a>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-700 mb-3">New Users</h6>
                @foreach($recentUsers as $user)
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ $user->avatar_url }}" width="36" height="36" class="rounded-circle" alt="">
                    <div class="flex-fill">
                        <div class="fw-600 small">{{ $user->name }}</div>
                        <div class="text-muted" style="font-size:.75rem;">{{ $user->email }}</div>
                    </div>
                    <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'secondary' }}">{{ $user->status }}</span>
                </div>
                @endforeach
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">View All Users</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Revenue Chart
const revenueData = @json($revenueData);
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: revenueData.map(d => months[d.month - 1] + ' ' + d.year),
        datasets: [{
            label: 'Revenue (LKR)',
            data: revenueData.map(d => d.revenue),
            borderColor: '#2d6a4f',
            backgroundColor: 'rgba(45,106,79,.1)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#2d6a4f',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
            x: { grid: { display: false } }
        }
    }
});

// Status Doughnut
const statusData = @json($orderStatus);
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: Object.keys(statusData).map(s => s.charAt(0).toUpperCase() + s.slice(1)),
        datasets: [{
            data: Object.values(statusData),
            backgroundColor: ['#fbbf24','#3b82f6','#8b5cf6','#10b981','#ef4444'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        cutout: '65%'
    }
});
</script>
@endpush
