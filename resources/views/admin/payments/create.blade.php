@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Settings</p>
                <h1 class="mb-1">Create Payment</h1>
                <p class="text-muted mb-0">Add a new payment method for customer checkout.</p>
            </div>
            <a href="{{route('backend.payments.index')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Payments
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('backend.payments.index') }}">Payments</a></li>
            <li class="breadcrumb-item active">Create</li>
        </ol>

        <div class="row">
            <div class="col-12 col-lg-8 col-xl-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Payment Details</h5>
                        <small class="text-muted">Enter the payment method name and logo</small>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{route('backend.payments.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Payment Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{old('name')}}" placeholder="e.g. KBZ Pay">
                                @error('name')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="logo" class="form-label fw-semibold">Logo <span class="text-danger">*</span></label>
                                <input type="file" accept="image/*" class="form-control @error('logo') is-invalid @enderror" name="logo" id="logo">
                                <div class="form-text">Upload a clear logo image (JPG/PNG).</div>
                                @error('logo')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="fas fa-save me-1"></i> Save Payment
                                </button>
                                <a href="{{route('backend.payments.index')}}" class="btn btn-light border">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xl-5">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3"><i class="fas fa-circle-info text-primary me-2"></i>Tips</h6>
                        <ul class="text-muted small mb-0 ps-3">
                            <li class="mb-2">Use the official payment provider name for clarity.</li>
                            <li class="mb-2">A square logo works best in lists and checkout.</li>
                            <li>You can update the name or logo later.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
