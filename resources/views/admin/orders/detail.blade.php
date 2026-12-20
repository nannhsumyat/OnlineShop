@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Sales</p>
                <h1 class="mb-1">Order Details</h1>
                <p class="text-muted mb-0">Review the order summary, items, payment slip, and update status.</p>
            </div>
            <a href="{{route('backend.orders')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Orders
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('backend.orders') }}">Orders</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>

        <div class="row g-4">
            <div class="col-12 col-xl-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0">Order {{ $order_first->vocher_no }}</h5>
                            <small class="text-muted">Placed on {{ $order_first->created_at }}</small>
                        </div>
                        <span class="badge rounded-pill fs-6
                            @if($order_first->status == 'Pending') text-bg-secondary
                            @elseif($order_first->status == 'Accept') text-bg-primary
                            @else text-bg-success
                            @endif">
                            {{ $order_first->status }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <h6 class="text-uppercase text-muted small fw-semibold mb-3">Customer Details</h6>
                                <div class="mb-2">
                                    <span class="text-muted small d-block">Name</span>
                                    <span class="fw-semibold">{{ $order_first->user->name ?? '-' }}</span>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted small d-block">Phone</span>
                                    <span class="fw-semibold">{{ $order_first->user->phone ?? '-' }}</span>
                                </div>
                                <div class="mb-0">
                                    <span class="text-muted small d-block">Address</span>
                                    <span class="fw-semibold">-</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <h6 class="text-uppercase text-muted small fw-semibold mb-3">Order Info</h6>
                                <div class="mb-2">
                                    <span class="text-muted small d-block">Voucher No</span>
                                    <span class="fw-semibold">{{ $order_first->vocher_no }}</span>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted small d-block">Date</span>
                                    <span class="fw-semibold">{{ $order_first->created_at }}</span>
                                </div>
                                <div class="mb-0">
                                    <span class="text-muted small d-block">Payment Method</span>
                                    <span class="fw-semibold">{{ $order_first->payment->name ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Ordered Items</h5>
                        <small class="text-muted">Items included in this order</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" style="width: 70px;">#</th>
                                        <th>Item Name</th>
                                        <th>Price</th>
                                        <th>Discount</th>
                                        <th>Qty</th>
                                        <th class="text-end pe-4">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 1;
                                        $total = 0;
                                    @endphp
                                    @foreach($orders as $order)
                                        <tr>
                                            <td class="ps-4 text-muted">{{$i++}}</td>
                                            <td class="fw-semibold">{{ $order->item->name ?? '-' }}</td>
                                            <td>{{ number_format((float)($order->item->price ?? 0), 0) }}</td>
                                            <td>
                                                @if(!empty($order->item->discount) && $order->item->discount > 0)
                                                    <span class="badge rounded-pill text-bg-warning">{{ $order->item->discount }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>{{ $order->qty }}</td>
                                            <td class="text-end pe-4 fw-semibold">{{ number_format((float)$order->total, 0) }}</td>
                                        </tr>
                                        @php
                                            $total += $order->total;
                                        @endphp
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-light">
                                        <td colspan="5" class="ps-4 fw-bold">Total</td>
                                        <td class="text-end pe-4 fw-bold text-primary fs-5">{{ number_format((float)$total, 0) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Payment Slip</h5>
                        <small class="text-muted">Uploaded proof of payment</small>
                    </div>
                    <div class="card-body p-4 text-center">
                        @if(!empty($order_first->payment_slip))
                            <a href="{{$order_first->payment_slip}}" target="_blank" rel="noopener" class="d-block mb-2">
                                <img src="{{$order_first->payment_slip}}" alt="Payment slip" class="img-fluid rounded border bg-light" style="max-height: 360px; object-fit: contain;">
                            </a>
                            <small class="text-muted">Click image to open full size</small>
                        @else
                            <div class="text-muted py-4">
                                <i class="fas fa-receipt fa-2x mb-3 d-block"></i>
                                <p class="mb-0 small">No payment slip available.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Update Status</h5>
                        <small class="text-muted">Move the order to the next stage</small>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 p-3 bg-light rounded border">
                            <span class="text-muted small">Current status</span>
                            <span class="badge rounded-pill
                                @if($order_first->status == 'Pending') text-bg-secondary
                                @elseif($order_first->status == 'Accept') text-bg-primary
                                @else text-bg-success
                                @endif">
                                {{ $order_first->status }}
                            </span>
                        </div>

                        <form action="{{route('backend.orders.status', $order_first->vocher_no)}}" class="d-grid gap-2" method="post">
                            @csrf
                            @method('put')
                            @if($order_first->status == 'Pending')
                                <input type="hidden" name="status" value="Accept">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-check me-1"></i> Accept Order
                                </button>
                            @elseif($order_first->status == 'Accept')
                                <input type="hidden" name="status" value="Complete">
                                <button class="btn btn-success" type="submit">
                                    <i class="fas fa-circle-check me-1"></i> Mark as Complete
                                </button>
                            @else
                                <div class="alert alert-success mb-0 text-center" role="alert">
                                    <i class="fas fa-circle-check me-1"></i> This order is completed.
                                </div>
                            @endif
                        </form>
                        <a href="{{route('backend.orders')}}" class="btn btn-light border w-100 mt-2">Back to Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
