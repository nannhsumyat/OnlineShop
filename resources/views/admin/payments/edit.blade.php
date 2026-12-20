@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Settings</p>
                <h1 class="mb-1">Edit Payment</h1>
                <p class="text-muted mb-0">Update payment method details and logo.</p>
            </div>
            <a href="{{route('backend.payments.index')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Payments
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('backend.payments.index') }}">Payments</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>

        <div class="row">
            <div class="col-12 col-lg-8 col-xl-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0">Payment Details</h5>
                            <small class="text-muted">Editing: {{ $payment->name }}</small>
                        </div>
                        <span class="badge text-bg-light border">ID #{{ $payment->id }}</span>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{route('backend.payments.update', $payment->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Payment Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{$payment->name}}" placeholder="Payment name">
                                @error('name')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold d-block">Logo</label>
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="image-tab" data-bs-toggle="tab" data-bs-target="#image-tab-pane" type="button" role="tab" aria-controls="image-tab-pane" aria-selected="true">Current Logo</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="new_image-tab" data-bs-toggle="tab" data-bs-target="#new_image-tab-pane" type="button" role="tab" aria-controls="new_image-tab-pane" aria-selected="false">Upload New</button>
                                    </li>
                                </ul>
                                <div class="tab-content border border-top-0 rounded-bottom p-3 bg-light-subtle" id="myTabContent">
                                    <div class="tab-pane fade show active" id="image-tab-pane" role="tabpanel" aria-labelledby="image-tab" tabindex="0">
                                        @if(!empty($payment->logo))
                                            <div class="p-3 bg-white border rounded d-inline-block">
                                                <img src="{{asset($payment->logo)}}" style="max-width: 180px; max-height: 180px; object-fit: contain;" alt="{{ $payment->name }}">
                                            </div>
                                        @else
                                            <div class="text-muted small">No logo uploaded.</div>
                                        @endif
                                        <input type="hidden" name="old_image" id="" value="{{$payment->logo}}">
                                        <div class="form-text mt-2">Leave this tab selected to keep the current logo.</div>
                                    </div>
                                    <div class="tab-pane fade" id="new_image-tab-pane" role="tabpanel" aria-labelledby="new_image-tab" tabindex="0">
                                        <input type="file" accept="image/*" class="form-control @error('logo') is-invalid @enderror" name="logo" id="logo">
                                        <div class="form-text">Choose a new file to replace the current logo.</div>
                                    </div>
                                </div>
                                @error('logo')
                                <div class="text-danger small mt-2">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="fas fa-save me-1"></i> Update Payment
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
                        <h6 class="fw-semibold mb-3"><i class="fas fa-pen-to-square text-primary me-2"></i>Editing notes</h6>
                        <p class="text-muted small mb-2">This payment method appears in the checkout/payment selection flow.</p>
                        <p class="text-muted small mb-0">If you don't upload a new logo, the existing one will be kept.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
