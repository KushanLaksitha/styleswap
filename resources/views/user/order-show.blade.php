@extends('layouts.app')
@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('user.partials.sidebar')</div>
        <div class="col-lg-9">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('user.orders') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
                <h5 class="mb-0 fw-700">{{ $order->order_number }}</h5>
                @php $colors=['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
            </div>

            <!-- Delivery Progress -->
            @if($order->status !== 'cancelled')
            <div class="card mb-4 p-4">
                <h6 class="fw-700 mb-3">Delivery Status</h6>
                @php
                    $steps = ['pending','processing','shipped','delivered'];
                    $currentStep = array_search($order->status, $steps);
                @endphp
                <div class="d-flex align-items-center">
                    @foreach($steps as $i => $step)
                    <div class="text-center flex-fill">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center mb-1"
                             style="width:36px;height:36px;background:{{ $i <= $currentStep ? 'var(--green-mid)' : '#e5e7eb' }};color:{{ $i <= $currentStep ? '#fff' : '#9ca3af' }}">
                            @if($i < $currentStep)
                                <i class="bi bi-check-lg"></i>
                            @else
                                {{ $i + 1 }}
                            @endif
                        </div>
                        <div class="small {{ $i <= $currentStep ? 'fw-600 text-success' : 'text-muted' }}">{{ ucfirst($step) }}</div>
                    </div>
                    @if($i < count($steps)-1)
                        <div class="flex-fill" style="height:2px;background:{{ $i < $currentStep ? 'var(--green-mid)' : '#e5e7eb' }};margin-top:-20px;"></div>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header bg-white fw-700">Items</div>
                        <div class="card-body p-0">
                            @foreach($order->items as $item)
                            <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                                <img src="{{ $item->product->image_url }}" width="60" height="60"
                                     class="rounded" style="object-fit:cover;" alt="">
                                <div class="flex-fill">
                                    <div class="fw-600">{{ $item->product->name }}</div>
                                    <div class="small text-muted">Qty: {{ $item->quantity }} × LKR {{ number_format($item->price) }}</div>
                                </div>
                                <div class="fw-700" style="color:var(--green-mid)">LKR {{ number_format($item->subtotal) }}</div>
                            </div>
                            @endforeach
                            <div class="d-flex justify-content-between p-3 fw-700">
                                <span>Total</span>
                                <span style="color:var(--green-mid)">LKR {{ number_format($order->total) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-header bg-white fw-700">Shipping Info</div>
                        <div class="card-body small">
                            <p class="mb-1"><strong>{{ $order->shipping_name }}</strong></p>
                            <p class="mb-1">{{ $order->shipping_phone }}</p>
                            <p class="mb-0 text-muted">{{ $order->shipping_address }}</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header bg-white fw-700">Payment</div>
                        <div class="card-body small">
                            <p class="mb-1"><strong>Method:</strong> {{ strtoupper($order->payment_method) }}</p>
                            <p class="mb-0"><strong>Status:</strong>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
