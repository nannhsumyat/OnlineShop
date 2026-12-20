@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Catalog</p>
                <h1 class="mb-1">Create Category</h1>
                <p class="text-muted mb-0">Add a new category to keep your products organized.</p>
            </div>
            <a href="{{route('backend.categories.index')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Categories
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.categories.index')}}">Categories</a></li>
            <li class="breadcrumb-item active">Create</li>
        </ol>

        <div class="row">
            <div class="col-12 col-lg-8 col-xl-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Category Details</h5>
                        <small class="text-muted">Enter the information for the new category</small>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{route('backend.categories.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{old('name')}}" placeholder="e.g. Electronics">
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="image" class="form-label fw-semibold">Category Image <span class="text-danger">*</span></label>
                                <input type="file" accept="image/*" class="form-control @error('image') is-invalid @enderror" name="image" id="image">
                                <div class="form-text">Recommended: clear image, JPG or PNG.</div>
                                @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="fas fa-save me-1"></i> Save Category
                                </button>
                                <a href="{{route('backend.categories.index')}}" class="btn btn-light border">Cancel</a>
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
                            <li class="mb-2">Use a short, descriptive name customers will recognize.</li>
                            <li class="mb-2">Choose an image that represents the category clearly.</li>
                            <li>You can edit category details later from the categories list.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
