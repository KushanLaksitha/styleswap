@extends('layouts.admin')
@section('title', 'Swap Requests')
@section('page-title', 'Swap Management')

@section('content')
<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach(['pending','approved','rejected','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Filter</button></div>
        <div class="col-md-2"><a href="{{ route('admin.swaps.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a></div>
    </form>
</div>

<div class="row g-4">
    @forelse($swaps as $swap)
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-{{ $swap->status_badge }} me-2">{{ ucfirst($swap->status) }}</span>
                        <span class="small text-muted">{{ $swap->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        @if($swap->status === 'pending')
                        <!-- Approve Modal Trigger -->
                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal{{ $swap->id }}">
                            <i class="bi bi-check-lg me-1"></i>Approve
                        </button>
                        <!-- Reject Modal Trigger -->
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $swap->id }}">
                            <i class="bi bi-x-lg me-1"></i>Reject
                        </button>
                        @elseif($swap->status === 'approved')
                        <form method="POST" action="{{ route('admin.swaps.complete', $swap) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-info text-white">
                                <i class="bi bi-check2-all me-1"></i>Mark Completed
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <div class="row g-3 align-items-center">
                    <!-- Requester's offered item -->
                    <div class="col-md-5">
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:#f8f9fa;">
                            <img src="{{ $swap->offeredProduct->image_url }}" width="64" height="64"
                                 class="rounded" style="object-fit:cover;" alt="">
                            <div>
                                <div class="text-muted small mb-1">Offered by <strong>{{ $swap->requester->name }}</strong></div>
                                <div class="fw-700">{{ $swap->offeredProduct->name }}</div>
                                <div class="small text-muted">LKR {{ number_format($swap->offeredProduct->price) }} · {{ $swap->offeredProduct->condition_label }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Arrow -->
                    <div class="col-md-2 text-center">
                        <div class="fw-700" style="font-size:1.5rem;color:var(--gold)">⇄</div>
                        <div class="small text-muted">Swap</div>
                    </div>

                    <!-- Owner's requested item -->
                    <div class="col-md-5">
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:#f0fdf4;">
                            <img src="{{ $swap->requestedProduct->image_url }}" width="64" height="64"
                                 class="rounded" style="object-fit:cover;" alt="">
                            <div>
                                <div class="text-muted small mb-1">Owned by <strong>{{ $swap->owner->name }}</strong></div>
                                <div class="fw-700">{{ $swap->requestedProduct->name }}</div>
                                <div class="small text-muted">LKR {{ number_format($swap->requestedProduct->price) }} · {{ $swap->requestedProduct->condition_label }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($swap->message)
                <div class="mt-3 p-2 rounded" style="background:#fef9e7;border:1px solid #fde68a;">
                    <span class="small text-muted"><i class="bi bi-chat-quote me-1"></i><strong>Message:</strong> {{ $swap->message }}</span>
                </div>
                @endif
                @if($swap->admin_note)
                <div class="mt-2 p-2 rounded" style="background:#ecfdf5;border:1px solid #6ee7b7;">
                    <span class="small text-muted"><i class="bi bi-shield me-1"></i><strong>Admin Note:</strong> {{ $swap->admin_note }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal{{ $swap->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Approve Swap</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form method="POST" action="{{ route('admin.swaps.approve', $swap) }}">
                    @csrf @method('PATCH')
                    <div class="modal-body">
                        <p>Approve swap between <strong>{{ $swap->offeredProduct->name }}</strong> ⇄ <strong>{{ $swap->requestedProduct->name }}</strong>?</p>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Admin Note (optional)</label>
                            <textarea name="admin_note" class="form-control" rows="3" placeholder="Add a note for both parties..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve Swap</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal{{ $swap->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Reject Swap</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form method="POST" action="{{ route('admin.swaps.reject', $swap) }}">
                    @csrf @method('PATCH')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-600">Reason for rejection</label>
                            <textarea name="admin_note" class="form-control" rows="3" placeholder="Explain why this swap is rejected..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="bi bi-arrow-left-right" style="font-size:3rem;color:#d1d5db;"></i>
            <h6 class="mt-3 text-muted">No swap requests found.</h6>
        </div>
    </div>
    @endforelse
</div>

@if($swaps->hasPages())
    <div class="mt-4">{{ $swaps->links() }}</div>
@endif
@endsection
