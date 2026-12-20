@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Management</p>
                <h1 class="mb-1">Edit User</h1>
                <p class="text-muted mb-0">Update account details, role, and profile photo.</p>
            </div>
            <a href="{{route('backend.users.index')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.users.index')}}">Users</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>

        <form action="{{route('backend.users.update', $user->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <h5 class="mb-0">User Information</h5>
                                <small class="text-muted">Editing: {{ $user->name }}</small>
                            </div>
                            <span class="badge text-bg-light border">ID #{{ $user->id }}</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{$user->name}}" placeholder="Full name">
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="phone" class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" id="phone" value="{{$user->phone}}" placeholder="Phone number">
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{$user->email}}" placeholder="user@example.com">
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="password" class="form-label fw-semibold">Password</label>
                                    <input type="text" class="form-control @error('password') is-invalid @enderror" name="password" id="password" value="{{$user->password}}" placeholder="Password">
                                    <div class="form-text">This field follows the existing user update form behavior.</div>
                                    @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                                    <select name="role" id="role" class="form-select @error('role') is-invalid @enderror">
                                        <option value="">Choose Role</option>
                                        <option value="User" {{$user->role == "User" ? 'selected':''}}>User</option>
                                        <option value="Admin" {{$user->role == "Admin" ? 'selected':''}}>Admin</option>
                                        <option value="Super Admin" {{$user->role == "Super Admin" ? 'selected':''}}>Super Admin</option>
                                    </select>
                                    @error('role')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Profile Photo</h5>
                            <small class="text-muted">Current photo or upload a new one</small>
                        </div>
                        <div class="card-body p-4">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="true">Current</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="new_profile-tab" data-bs-toggle="tab" data-bs-target="#new_profile-tab-pane" type="button" role="tab" aria-controls="new_profile-tab-pane" aria-selected="false">Upload New</button>
                                </li>
                            </ul>
                            <div class="tab-content border border-top-0 rounded-bottom p-3 bg-light-subtle" id="myTabContent">
                                <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                                    @if(!empty($user->profile))
                                        <img src="{{$user->profile}}" alt="{{ $user->name }}" class="img-thumbnail bg-white rounded" style="max-width: 180px; max-height: 180px; object-fit: cover;">
                                    @else
                                        <div class="text-muted small">No profile photo uploaded.</div>
                                    @endif
                                    <input type="hidden" name="old_profile" id="" value="{{$user->profile}}">
                                    <div class="form-text mt-2">Leave this tab selected to keep the current photo.</div>
                                </div>
                                <div class="tab-pane fade" id="new_profile-tab-pane" role="tabpanel" aria-labelledby="new_profile-tab" tabindex="0">
                                    <input type="file" accept="image/*" class="form-control @error('profile') is-invalid @enderror" name="profile" id="profile">
                                    <div class="form-text">Choose a new file to replace the current photo.</div>
                                </div>
                            </div>
                            @error('profile')
                            <div class="text-danger small mt-2">{{$message}}</div>
                            @enderror

                            <div class="mt-4 p-3 bg-light rounded border">
                                <div class="small text-muted mb-2 fw-semibold">Current role</div>
                                @php $role = $user->role ?? 'User'; @endphp
                                <span class="badge rounded-pill
                                    @if($role == 'Super Admin') text-bg-danger
                                    @elseif($role == 'Admin') text-bg-primary
                                    @else text-bg-secondary
                                    @endif">
                                    {{ $role }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-save me-1"></i> Update User
                                </button>
                                <a href="{{route('backend.users.index')}}" class="btn btn-light border">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
