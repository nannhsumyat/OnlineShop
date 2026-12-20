@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Catalog</p>
                <h1 class="mb-1">Edit Item</h1>
                <p class="text-muted mb-0">Update product details, pricing, and availability.</p>
            </div>
            <a href="{{route('backend.items.index')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Items
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.items.index')}}">Items</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>

        <form action="{{route('backend.items.update', $item->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <h5 class="mb-0">Item Information</h5>
                                <small class="text-muted">Editing: {{ $item->name }}</small>
                            </div>
                            <span class="badge text-bg-light border">ID #{{ $item->id }}</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="codeNo" class="form-label fw-semibold">Code No <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code_no') is-invalid @enderror" name="code_no" id="codeNo" value="{{$item->code_no}}" placeholder="Code number">
                                    @error('code_no')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="name" class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{$item->name}}" placeholder="Product name">
                                    @error('name')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="price" class="form-label fw-semibold">Price <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('price') is-invalid @enderror" name="price" id="price" value="{{$item->price}}" placeholder="0.00">
                                    @error('price')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="discount" class="form-label fw-semibold">Discount</label>
                                    <input type="text" class="form-control @error('discount') is-invalid @enderror" name="discount" id="discount" value="{{$item->discount}}" placeholder="0">
                                    @error('discount')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="description" class="form-label fw-semibold">Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="Describe the product...">{{$item->description}}</textarea>
                                    @error('description')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Product Image</h5>
                            <small class="text-muted">Keep the current image or upload a new one</small>
                        </div>
                        <div class="card-body p-4">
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
                                    @if(!empty($item->image))
                                        <img src="{{$item->image}}" alt="{{ $item->name }}" class="img-thumbnail bg-white" style="max-width: 240px; max-height: 240px; object-fit: cover;">
                                    @else
                                        <div class="text-muted small">No image uploaded.</div>
                                    @endif
                                    <input type="hidden" name="old_image" id="" value="{{$item->image}}">
                                    <div class="form-text mt-2">Leave this tab selected to keep the current image.</div>
                                </div>
                                <div class="tab-pane fade" id="new_image-tab-pane" role="tabpanel" aria-labelledby="new_image-tab" tabindex="0">
                                    <input type="file" accept="image/*" class="form-control @error('image') is-invalid @enderror" name="image" id="image">
                                    <div class="form-text">Choose a new file to replace the current image.</div>
                                </div>
                            </div>
                            @error('image')
                            <div class="text-danger small mt-2">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Organization</h5>
                            <small class="text-muted">Category and availability</small>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label for="category" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">Choose Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}" {{$item->category_id == $category->id ? 'selected':''}}>{{$category->name}}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="inStock" class="form-label fw-semibold">In Stock <span class="text-danger">*</span></label>
                                <select name="in_stock" id="inStock" class="form-select @error('in_stock') is-invalid @enderror">
                                    <option value="1" {{$item->in_stock == 1 ? 'selected':''}}>Yes</option>
                                    <option value="0" {{$item->in_stock == 0 ? 'selected':''}}>No</option>
                                </select>
                                @error('in_stock')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="p-3 bg-light rounded border">
                                <div class="small text-muted mb-1">Current status</div>
                                @if($item->in_stock == 1)
                                    <span class="badge rounded-pill text-bg-success">In Stock</span>
                                @else
                                    <span class="badge rounded-pill text-bg-secondary">Out of Stock</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-save me-1"></i> Update Item
                                </button>
                                <a href="{{route('backend.items.index')}}" class="btn btn-light border">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
