@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Management</p>
                <h1 class="mb-1">Users</h1>
                <p class="text-muted mb-0">Manage user accounts, roles, and access.</p>
            </div>
            <a href="{{route('backend.users.create')}}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add User
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Users</li>
        </ol>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">User List</h5>
                    <small class="text-muted">All registered users and administrators</small>
                </div>
                <span class="badge text-bg-light border">{{ $users->total() }} total</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 70px;">#</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th class="text-end pe-4" style="width: 180px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @forelse($users as $user)
                            <tr>
                                <td class="ps-4 text-muted">{{$i++}}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if(!empty($user->profile))
                                            <img src="{{$user->profile}}" alt="{{ $user->name }}" class="rounded-circle border bg-light" style="width: 44px; height: 44px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle border bg-light text-muted d-inline-flex align-items-center justify-content-center fw-semibold" style="width: 44px; height: 44px;">
                                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                            <div class="small text-muted">ID #{{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td class="text-muted">{{ $user->phone ?? '-' }}</td>
                                <td>
                                    @php $role = $user->role ?? 'User'; @endphp
                                    <span class="badge rounded-pill
                                        @if($role == 'Super Admin') text-bg-danger
                                        @elseif($role == 'Admin') text-bg-primary
                                        @else text-bg-secondary
                                        @endif">
                                        {{ $role }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                        <a href="{{route('backend.users.edit', $user->id)}}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-pen me-1"></i>Edit
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete" data-id="{{$user->id}}">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-2x mb-3 d-block"></i>
                                        <p class="mb-1 fw-semibold">No users found</p>
                                        <p class="mb-3 small">Create a user to get started.</p>
                                        <a href="{{route('backend.users.create')}}" class="btn btn-primary btn-sm">Add User</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($users->hasPages())
            <div class="card-footer bg-white py-3">
                {{$users->links()}}
            </div>
            @endif
        </div>
    </div>


<!-- Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-light">
        <h1 class="modal-title fs-5" id="exampleModalLabel"><i class="fas fa-triangle-exclamation me-2"></i>Delete User</h1>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Are you sure you want to delete this user? This action cannot be undone.</p>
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
                $('#deleteForm').attr('action', `users/${id}`);
                $('#deleteModal').modal('show');
            })
        })
    </script>
@endsection
