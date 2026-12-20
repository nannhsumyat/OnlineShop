@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Catalog</p>
                <h1 class="mb-1">Edit Category</h1>
                <p class="text-muted mb-0">Update category details and image.</p>
            </div>
            <a href="{{route('backend.categories.index')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Categories
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.categories.index')}}">Categories</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>

        <div class="row">
            <div class="col-12 col-lg-8 col-xl-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0">Category Details</h5>
                            <small class="text-muted">Editing: {{ $category->name }}</small>
                        </div>
                        <span class="badge text-bg-light border">ID #{{ $category->id }}</span>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{route('backend.categories.update', $category->id)}}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{$category->name}}" placeholder="Category name">
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold d-block">Category Image</label>
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="image-tab" data-bs-toggle="tab" data-bs-target="#image-tab-pane" type="button" role="tab" aria-controls="image-tab-pane" aria-selected="true">Current Image</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="new_image-tab" data-bs-toggle="tab" data-bs-target="#new_image-tab-pane" type="button" role="tab" aria-controls="new_image-tab-pane" aria-selected="false">Upload New</button>
                                    </li>
                                </ul>
                                <div class="tab-content border border-top-0 rounded-bottom p-3 bg-light-subtle" id="myTabContent">
                                    <div class="tab-pane fade show active" id="image-tab-pane" role="tabpanel" aria-labelledby="image-tab" tabindex="0">
                                        @if(!empty($category->image))
                                            <img src="{{asset($category->image)}}" class="img-thumbnail bg-white" style="max-width: 220px; max-height: 220px; object-fit: cover;" alt="{{ $category->name }}">
                                        @else
                                            <div class="text-muted small">No image uploaded.</div>
                                        @endif
                                        <input type="hidden" name="old_image" id="" value="{{$category->image}}">
                                        <div class="form-text mt-2">Leave this tab selected to keep the current image.</div>
                                    </div>
                                    <div class="tab-pane fade" id="new_image-tab-pane" role="tabpanel" aria-labelledby="new_image-tab" tabindex="0">
                                        <input type="file" accept="image/*" class="form-control @error('image') is-invalid @enderror" name="image" id="image">
                                        <div class="form-text">Choose a new file to replace the current image.</div>
                                    </div>
                                </div>
                                @error('image')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="fas fa-save me-1"></i> Update Category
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
                        <h6 class="fw-semibold mb-3"><i class="fas fa-pen-to-square text-primary me-2"></i>Editing notes</h6>
                        <p class="text-muted small mb-2">Changes will apply to this category across the admin panel and storefront.</p>
                        <p class="text-muted small mb-0">If you don't upload a new image, the existing one will be kept.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
