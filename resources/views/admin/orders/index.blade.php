@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Sales</p>
                <h1 class="mb-1">
                    @if(Request::is('backend/orderAccept')) Accepted Orders
                    @elseif(Request::is('backend/orderComplete')) Completed Orders
                    @else Orders
                    @endif
                </h1>
                <p class="text-muted mb-0">Review customer orders, track status, and view order details.</p>
            </div>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Orders</li>
        </ol>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h5 class="mb-0">Order List</h5>
                        <small class="text-muted">
                            @if(Request::is('backend/orderAccept'))
                                Orders that have been accepted
                            @elseif(Request::is('backend/orderComplete'))
                                Orders that have been completed
                            @else
                                Pending orders awaiting review
                            @endif
                        </small>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <a href="{{route('backend.orders')}}" class="btn btn-sm {{ Request::is('backend/orders') ? 'btn-secondary' : 'btn-outline-secondary' }}">
                            <i class="fas fa-clock me-1"></i>Pending
                        </a>
                        <a href="{{route('backend.orderAccept')}}" class="btn btn-sm {{ Request::is('backend/orderAccept') ? 'btn-primary' : 'btn-outline-primary' }}">
                            <i class="fas fa-check me-1"></i>Accepted
                        </a>
                        <a href="{{route('backend.orderComplete')}}" class="btn btn-sm {{ Request::is('backend/orderComplete') ? 'btn-success' : 'btn-outline-success' }}">
                            <i class="fas fa-circle-check me-1"></i>Completed
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 70px;">#</th>
                                <th>Voucher No</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th class="text-end pe-4" style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @forelse($order_data as $order)
                                @if($order != null)
                                    <tr>
                                        <td class="ps-4 text-muted">{{$i++}}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{$order->vocher_no}}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $order->user->name ?? 'Unknown' }}</div>
                                        </td>
                                        <td class="text-muted">{{ $order->created_at ? $order->created_at->format('M d, Y') : '-' }}</td>
                                        <td>
                                            <span class="badge rounded-pill
                                            @if($order->status == 'Pending')
                                            {{'text-bg-secondary'}}
                                            @elseif($order->status == 'Accept')
                                            {{'text-bg-primary'}}
                                            @else
                                            {{'text-bg-success'}}
                                            @endif
                                            ">{{$order->status}}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if(isset($order->payment) && !empty($order->payment->logo))
                                                    <img src="{{$order->payment->logo}}" width="40" height="40" alt="{{ $order->payment->name ?? 'Payment' }}" class="rounded border bg-light p-1" style="object-fit: contain;">
                                                @endif
                                                <span class="small text-muted">{{ $order->payment->name ?? '-' }}</span>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{route('backend.orders.detail', $order->vocher_no)}}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i>Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                            <p class="mb-1 fw-semibold">No orders found</p>
                                            <p class="mb-0 small">Orders in this status will appear here.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            @if(collect($order_data)->filter()->isEmpty() && collect($order_data)->isNotEmpty())
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                            <p class="mb-1 fw-semibold">No orders found</p>
                                            <p class="mb-0 small">Orders in this status will appear here.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
