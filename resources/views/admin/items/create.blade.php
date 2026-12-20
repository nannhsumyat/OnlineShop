@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mt-4 mb-4">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1" style="letter-spacing: .08em;">Catalog</p>
                <h1 class="mb-1">Create Item</h1>
                <p class="text-muted mb-0">Add a new product with pricing, stock, and category details.</p>
            </div>
            <a href="{{route('backend.items.index')}}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Items
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.items.index')}}">Items</a></li>
            <li class="breadcrumb-item active">Create</li>
        </ol>

        <form action="{{route('backend.items.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Item Information</h5>
                            <small class="text-muted">Basic product details shown to customers</small>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="codeNo" class="form-label fw-semibold">Code No <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code_no') is-invalid @enderror" name="code_no" id="codeNo" value="{{old('code_no')}}" placeholder="e.g. PRD-001">
                                    @error('code_no')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="name" class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{old('name')}}" placeholder="Product name">
                                    @error('name')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="price" class="form-label fw-semibold">Price <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('price') is-invalid @enderror" name="price" id="price" value="{{old('price')}}" placeholder="0.00">
                                    @error('price')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="discount" class="form-label fw-semibold">Discount</label>
                                    <input type="text" class="form-control @error('discount') is-invalid @enderror" name="discount" id="discount" value="{{old('discount')}}" placeholder="0">
                                    @error('discount')
                                    <div class="invalid-feedback">{{$message}}</div>
                                    @enderror
                                    <div class="form-text">Leave as 0 if there is no discount.</div>
                                </div>
                                <div class="col-12">
                                    <label for="description" class="form-label fw-semibold">Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="Describe the product...">{{old('description')}}</textarea>
                                    @error('description')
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
                            <h5 class="mb-0">Organization & Media</h5>
                            <small class="text-muted">Category, stock, and image</small>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label for="category" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">Choose Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}" {{old('category_id') == $category->id ? 'selected':''}}>{{$category->name}}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="inStock" class="form-label fw-semibold">In Stock <span class="text-danger">*</span></label>
                                <select name="in_stock" id="inStock" class="form-select @error('in_stock') is-invalid @enderror">
                                    <option value="1" {{ old('in_stock', '1') == '1' ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ old('in_stock') == '0' ? 'selected' : '' }}>No</option>
                                </select>
                                @error('in_stock')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="image" class="form-label fw-semibold">Product Image <span class="text-danger">*</span></label>
                                <input type="file" accept="image/*" class="form-control @error('image') is-invalid @enderror" name="image" id="image">
                                @error('image')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                                <div class="form-text">Upload a clear product image (JPG/PNG).</div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-save me-1"></i> Save Item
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
