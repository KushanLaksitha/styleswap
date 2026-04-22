@extends('layouts.app')
@section('title', 'My Swap Requests')
@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('user.partials.sidebar')</div>
        <div class="col-lg-9">
            <h4 class="mb-4">My Swap Requests</h4>

            <!-- Tabs -->
            <ul class="nav nav-tabs mb-4">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#sent">Sent Requests ({{ $sentRequests->total() }})</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#received">Received ({{ $receivedRequests->total() }})</a></li>
            </ul>

            <div class="tab-content">
                <!-- SENT -->
                <div class="tab-pane fade show active" id="sent">
                    @forelse($sentRequests as $swap)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-{{ $swap->status_badge }}">{{ ucfirst($swap->status) }}</span>
                                <span class="small text-muted">{{ $swap->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="row g-3 align-items-center">
                                <div class="col-5">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $swap->offeredProduct->image_url }}" width="50" height="50" class="rounded" style="object-fit:cover;" alt="">
                                        <div>
                                            <div class="small text-muted">You offered</div>
                                            <div class="fw-600 small">{{ $swap->offeredProduct->name }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 text-center fw-700" style="color:var(--gold)">⇄</div>
                                <div class="col-5">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $swap->requestedProduct->image_url }}" width="50" height="50" class="rounded" style="object-fit:cover;" alt="">
                                        <div>
                                            <div class="small text-muted">You want</div>
                                            <div class="fw-600 small">{{ $swap->requestedProduct->name }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($swap->admin_note)
                            <div class="mt-2 p-2 rounded" style="background:#f0fdf4;border:1px solid #6ee7b7;">
                                <span class="small"><i class="bi bi-shield me-1"></i><strong>Admin:</strong> {{ $swap->admin_note }}</span>
                            </div>
                            @endif
                            @if($swap->status === 'pending')
                            <div class="mt-2">
                                <form method="POST" action="{{ route('swap.cancel', $swap) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Cancel Request</button>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-arrow-left-right fs-2 d-block mb-2"></i>No swap requests sent yet.
                        <a href="{{ route('swap.index') }}" class="btn btn-outline-success btn-sm mt-2">Browse Swap Items</a>
                    </div>
                    @endforelse
                </div>

                <!-- RECEIVED -->
                <div class="tab-pane fade" id="received">
                    @forelse($receivedRequests as $swap)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-{{ $swap->status_badge }}">{{ ucfirst($swap->status) }}</span>
                                <span class="small text-muted">From <strong>{{ $swap->requester->name }}</strong></span>
                            </div>
                            <div class="row g-3 align-items-center">
                                <div class="col-5">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $swap->offeredProduct->image_url }}" width="50" height="50" class="rounded" style="object-fit:cover;" alt="">
                                        <div>
                                            <div class="small text-muted">They offer</div>
                                            <div class="fw-600 small">{{ $swap->offeredProduct->name }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 text-center fw-700" style="color:var(--gold)">⇄</div>
                                <div class="col-5">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $swap->requestedProduct->image_url }}" width="50" height="50" class="rounded" style="object-fit:cover;" alt="">
                                        <div>
                                            <div class="small text-muted">They want</div>
                                            <div class="fw-600 small">{{ $swap->requestedProduct->name }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="small text-muted mt-2 mb-0">This swap is pending admin review.</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">No swap requests received yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
