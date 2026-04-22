{{-- ADMIN USERS: resources/views/admin/users/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Users')
@section('page-title', 'User Management')
@section('content')
<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name or email..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="role" class="form-select form-select-sm">
                <option value="">All Roles</option>
                <option value="user" {{ request('role')=='user'?'selected':'' }}>User</option>
                <option value="seller" {{ request('role')=='seller'?'selected':'' }}>Seller</option>
            </select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Filter</button></div>
        <div class="col-md-2"><a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a></div>
    </form>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover admin-table mb-0">
            <thead class="table-light">
                <tr><th>User</th><th>Role</th><th>Status</th><th>Products</th><th>Orders</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $user->avatar_url }}" width="36" height="36" class="rounded-circle" alt="">
                            <div>
                                <div class="fw-600 small">{{ $user->name }}</div>
                                <div class="text-muted" style="font-size:.72rem;">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $user->role === 'seller' ? 'bg-info' : 'bg-secondary' }}">
                            {{ ucfirst($user->role) }}
                            @if($user->seller_verified) <i class="bi bi-check-circle-fill"></i> @endif
                        </span>
                    </td>
                    <td><span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($user->status) }}</span></td>
                    <td class="small">{{ $user->products_count }}</td>
                    <td class="small">{{ $user->orders_count }}</td>
                    <td class="small text-muted">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $user->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                    <i class="bi bi-{{ $user->status === 'active' ? 'pause' : 'play' }}-fill"></i>
                                </button>
                            </form>
                            @if(!$user->seller_verified)
                            <form method="POST" action="{{ route('admin.users.verify-seller', $user) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-info" title="Verify as Seller"><i class="bi bi-patch-check"></i></button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete user?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="card-footer">{{ $users->links() }}</div>@endif
</div>
@endsection
