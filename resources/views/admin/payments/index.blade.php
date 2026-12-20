@extends('layouts.admin')
@section('content')
<div class="container-fluid px-4">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
        <div>
            <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Settings</p>
            <h1 class="mb-1">Payments</h1>
            <p class="text-muted mb-0">Manage available payment methods and their logos.</p>
        </div>
        <a href="{{route('backend.payments.create')}}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add Payment
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Payments</li>
    </ol>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h5 class="mb-0">Payment Methods</h5>
                <small class="text-muted">All configured payment options</small>
            </div>
            <span class="badge text-bg-light border">{{ $payments->total() }} total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 80px;">#</th>
                            <th>Payment Method</th>
                            <th style="width: 140px;">Logo</th>
                            <th class="text-end pe-4" style="width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @forelse($payments as $payment)
                        <tr>
                            <td class="ps-4 text-muted">{{$i++}}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $payment->name }}</div>
                            </td>
                            <td>
                                @if(!empty($payment->logo))
                                    <img src="{{asset($payment->logo)}}" alt="{{ $payment->name }}" class="rounded border bg-light p-1" style="width: 56px; height: 56px; object-fit: contain;">
                                @else
                                    <div class="rounded border bg-light text-muted d-inline-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <a href="{{route('backend.payments.edit', $payment->id)}}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-pen me-1"></i>Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete" data-id="{{$payment->id}}">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-credit-card fa-2x mb-3 d-block"></i>
                                    <p class="mb-1 fw-semibold">No payment methods found</p>
                                    <p class="mb-3 small">Add a payment method to accept orders.</p>
                                    <a href="{{route('backend.payments.create')}}" class="btn btn-primary btn-sm">Add Payment</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($payments->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-light">
        <h1 class="modal-title fs-5" id="exampleModalLabel"><i class="fas fa-triangle-exclamation me-2"></i>Delete Payment</h1>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Are you sure you want to delete this payment method? This action cannot be undone.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <form action="" id="deleteForm" method="post" class="m-0">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
@section('script')
    <script>
        $(document).ready(function(){
            $('tbody').on('click', '.delete', function(){
                //alert('hello');
                let id = $(this).data('id');
                //console.log(id);
                $('#deleteForm').attr('action', `payments/${id}`);
                $('#deleteModal').modal('show');
            })
        })
    </script>
@endsection
