@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Management</p>
                <h1 class="mb-1">Create User</h1>
                <p class="text-muted mb-0">Add a new user account and assign a role.</p>
            </div>
            <a href="{{route('backend.users.index')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.users.index')}}">Users</a></li>
            <li class="breadcrumb-item active">Create</li>
        </ol>

        <form action="{{route('backend.users.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">User Information</h5>
                            <small class="text-muted">Basic account details</small>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{old('name')}}" placeholder="Full name">
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="phone" class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" id="phone" value="{{old('phone')}}" placeholder="Phone number">
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{old('email')}}" placeholder="user@example.com">
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('password') is-invalid @enderror" name="password" id="password" value="{{old('password')}}" placeholder="Enter password">
                                    @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                                    <select name="role" id="role" class="form-select @error('role') is-invalid @enderror">
                                        <option value="User" {{ old('role') == 'User' ? 'selected' : '' }}>User</option>
                                        <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="Super Admin" {{ old('role') == 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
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
                            <small class="text-muted">User avatar image</small>
                        </div>
                        <div class="card-body p-4">
                            <label for="profile" class="form-label fw-semibold">Profile Image <span class="text-danger">*</span></label>
                            <input type="file" accept="image/*" class="form-control @error('profile') is-invalid @enderror" name="profile" id="profile">
                            <div class="form-text">Upload a clear profile photo (JPG/PNG).</div>
                            @error('profile')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="mt-4 p-3 bg-light rounded border">
                                <div class="small text-muted mb-2 fw-semibold">Role guide</div>
                                <div class="small text-muted mb-1"><span class="badge text-bg-secondary me-1">User</span> Standard customer account</div>
                                <div class="small text-muted mb-1"><span class="badge text-bg-primary me-1">Admin</span> Can manage store content</div>
                                <div class="small text-muted"><span class="badge text-bg-danger me-1">Super Admin</span> Full access including users</div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-save me-1"></i> Save User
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
