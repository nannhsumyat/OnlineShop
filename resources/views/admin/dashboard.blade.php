@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Admin Overview</p>
                <h1 class="mb-1">Dashboard</h1>
                <p class="text-muted mb-0">Track orders, revenue, and catalog activity at a glance.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('backend.orders') }}" class="btn btn-primary">
                    <i class="fas fa-receipt me-1"></i> View Orders
                </a>
                <a href="{{ route('backend.items.create') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-plus me-1"></i> Add Item
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div>
                                <p class="text-muted text-uppercase small fw-semibold mb-1">Total Orders</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($totalOrders ?? 0) }}</h3>
                            </div>
                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between small">
                            <span class="text-muted">{{ number_format($pendingOrders ?? 0) }} pending</span>
                            <a href="{{ route('backend.orders') }}" class="text-decoration-none">View</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div>
                                <p class="text-muted text-uppercase small fw-semibold mb-1">Total Revenue</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($totalRevenue ?? 0) }}</h3>
                            </div>
                            <div class="rounded-3 bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="fas fa-coins"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between small">
                            <span class="text-muted">From recorded orders</span>
                            <a href="{{ route('backend.payments.index') }}" class="text-decoration-none">Payments</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div>
                                <p class="text-muted text-uppercase small fw-semibold mb-1">Products</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($totalItems ?? 0) }}</h3>
                            </div>
                            <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="fas fa-box-open"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between small">
                            <span class="text-muted">{{ number_format($totalCategories ?? 0) }} categories</span>
                            <a href="{{ route('backend.items.index') }}" class="text-decoration-none">Manage</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div>
                                <p class="text-muted text-uppercase small fw-semibold mb-1">Customers</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($totalUsers ?? 0) }}</h3>
                            </div>
                            <div class="rounded-3 bg-info bg-opacity-10 text-info d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between small">
                            <span class="text-muted">Registered users</span>
                            @if(Auth::check() && Auth::user()->role == 'Super Admin')
                                <a href="{{ route('backend.users.index') }}" class="text-decoration-none">View</a>
                            @else
                                <span class="text-muted">Admin access</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-xl-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0">Recent Orders</h5>
                            <small class="text-muted">Latest order vouchers and their status</small>
                        </div>
                        <a href="{{ route('backend.orders') }}" class="btn btn-sm btn-outline-primary">All Orders</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Voucher</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(($recentOrders ?? collect()) as $order)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-semibold text-dark">{{ $order->vocher_no ?? '-' }}</div>
                                                <div class="small text-muted">{{ $order->payment_name ?? '-' }}</div>
                                            </td>
                                            <td>{{ $order->user_name ?? 'Unknown' }}</td>
                                            <td class="text-muted">{{ $order->created_at ? $order->created_at->format('M d, Y') : '-' }}</td>
                                            <td>{{ $order->items_count ?? 0 }}</td>
                                            <td class="fw-semibold">{{ number_format($order->total ?? 0) }}</td>
                                            <td>
                                                @php $status = $order->status ?? 'Pending'; @endphp
                                                <span class="badge rounded-pill
                                                    @if($status == 'Pending') text-bg-secondary
                                                    @elseif($status == 'Accept') text-bg-primary
                                                    @elseif($status == 'Complete') text-bg-success
                                                    @else text-bg-light border
                                                    @endif">
                                                    {{ $status }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                @if(!empty($order->vocher_no))
                                                    <a href="{{ route('backend.orders.detail', $order->vocher_no) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                                @else
                                                    <span class="text-muted small">N/A</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                                    <p class="mb-1 fw-semibold">No orders yet</p>
                                                    <p class="mb-0 small">New customer orders will appear here.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Quick Actions</h5>
                        <small class="text-muted">Common admin tasks</small>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('backend.items.create') }}" class="btn btn-outline-primary text-start">
                                <i class="fas fa-plus-circle me-2"></i>Add New Item
                            </a>
                            <a href="{{ route('backend.categories.index') }}" class="btn btn-outline-primary text-start">
                                <i class="fas fa-tags me-2"></i>Manage Categories
                            </a>
                            <a href="{{ route('backend.payments.index') }}" class="btn btn-outline-primary text-start">
                                <i class="fas fa-credit-card me-2"></i>Manage Payments
                            </a>
                            <a href="{{ route('backend.orders') }}" class="btn btn-outline-primary text-start">
                                <i class="fas fa-clipboard-list me-2"></i>Review Orders
                            </a>
                            @if(Auth::check() && Auth::user()->role == 'Super Admin')
                                <a href="{{ route('backend.users.index') }}" class="btn btn-outline-primary text-start">
                                    <i class="fas fa-user-shield me-2"></i>Manage Users
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-0">Store Snapshot</h5>
                            <small class="text-muted">Status at a glance</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <span class="text-muted">Completed orders</span>
                            <span class="fw-semibold text-success">{{ number_format($completedOrders ?? 0) }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <span class="text-muted">Pending orders</span>
                            <span class="fw-semibold text-warning">{{ number_format($pendingOrders ?? 0) }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <span class="text-muted">Payment methods</span>
                            <span class="fw-semibold">{{ number_format($totalPayments ?? 0) }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between py-2">
                            <span class="text-muted">Low stock items (&le; 5)</span>
                            <span class="fw-semibold {{ ($lowStockItems ?? collect())->count() > 0 ? 'text-danger' : 'text-success' }}">{{ ($lowStockItems ?? collect())->count() }}</span>
                        </div>

                        @if(($lowStockItems ?? collect())->count() > 0)
                            <div class="mt-3 pt-3 border-top">
                                <p class="small text-muted fw-semibold mb-2">Needs attention</p>
                                <ul class="list-unstyled mb-0">
                                    @foreach($lowStockItems as $item)
                                        <li class="d-flex align-items-center justify-content-between py-1 gap-2">
                                            <span class="small text-truncate" title="{{ $item->name }}">{{ $item->name }}</span>
                                            <span class="badge text-bg-danger">{{ $item->in_stock }} left</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection