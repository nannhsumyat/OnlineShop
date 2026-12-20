@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Catalog</p>
                <h1 class="mb-1">Items</h1>
                <p class="text-muted mb-0">Manage products, pricing, stock, and category assignments.</p>
            </div>
            <a href="{{route('backend.items.create')}}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Item
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Items</li>
        </ol>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">Item List</h5>
                    <small class="text-muted">All products in your store</small>
                </div>
                <span class="badge text-bg-light border">{{ $items->total() }} total</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 70px;">#</th>
                                <th>Code</th>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th class="text-end pe-4" style="width: 180px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @forelse($items as $item)
                            <tr>
                                <td class="ps-4 text-muted">{{ $i++ }}</td>
                                <td><span class="fw-semibold text-dark">{{ $item->code_no }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if(!empty($item->image))
                                            <img src="{{ $item->image }}" alt="{{ $item->name }}" class="rounded border bg-light" style="width: 44px; height: 44px; object-fit: cover;">
                                        @else
                                            <div class="rounded border bg-light text-muted d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $item->name }}</div>
                                            @if(!empty($item->discount) && $item->discount > 0)
                                                <span class="badge rounded-pill text-bg-warning">Discount: {{ $item->discount }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill text-bg-light border text-dark">{{ $item->category->name ?? 'Uncategorized' }}</span>
                                </td>
                                <td class="fw-semibold">{{ number_format((float)$item->price, 0) }}</td>
                                <td>
                                    @if($item->in_stock == 1)
                                        <span class="badge rounded-pill text-bg-success">In Stock</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Out of Stock</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                        <a href="{{ route('backend.items.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-pen me-1"></i>Edit
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete" data-id="{{ $item->id }}">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-box-open fa-2x mb-3 d-block"></i>
                                        <p class="mb-1 fw-semibold">No items found</p>
                                        <p class="mb-3 small">Add your first product to start selling.</p>
                                        <a href="{{route('backend.items.create')}}" class="btn btn-primary btn-sm">Add Item</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($items->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $items->links() }}
            </div>
            @endif
        </div>
    </div>


<!-- Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-light">
        <h1 class="modal-title fs-5" id="exampleModalLabel"><i class="fas fa-triangle-exclamation me-2"></i>Delete Item</h1>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Are you sure you want to delete this item? This action cannot be undone.</p>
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
                $('#deleteForm').attr('action', `items/${id}`);
                $('#deleteModal').modal('show');
            })
        })
    </script>
@endsection
