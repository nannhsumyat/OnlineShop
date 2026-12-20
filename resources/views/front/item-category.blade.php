@extends('layouts.front')
@section('content')

        <!-- Hero -->
        <section class="page-hero">
            <div class="container px-4 px-lg-5">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('shop') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Category</li>
                    </ol>
                </nav>
                <div class="row align-items-end g-3">
                    <div class="col-lg-8">
                        <span class="hero-eyebrow"><i class="bi bi-grid"></i> Browse by category</span>
                        <h1 class="hero-title mb-2">Find what fits your style</h1>
                        <p class="hero-text mx-0">Explore products in this category and pick the right one for you.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <span class="badge rounded-pill text-bg-light px-3 py-2" style="color:#1f5c45 !important; background:#e8f1ed !important; font-weight:600;">
                            {{ $items->count() }} {{ Str::plural('item', $items->count()) }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Products -->
        <section class="section-block">
            <div class="container px-4 px-lg-5">
                <div class="section-header">
                    <div>
                        <span class="section-eyebrow">Category collection</span>
                        <h2 class="section-title">Products in this category</h2>
                        <p class="section-subtitle">Quality picks selected to match what you're looking for.</p>
                    </div>
                    <a href="{{ route('shop') }}" class="btn-brand-outline">
                        <i class="bi bi-arrow-left"></i> Back to shop
                    </a>
                </div>

                <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4">
                    @forelse($items as $item)
                        <div class="col">
                            <div class="product-card">
                                <a href="{{ route('shop-item', $item->id) }}" class="product-media">
                                    @if($item->discount > 0)
                                        <span class="product-badge">{{ $item->discount }}% OFF</span>
                                    @endif
                                    <img src="{{ $item->image }}" alt="{{ $item->name }}" loading="lazy" />
                                </a>
                                <div class="product-body">
                                    <p class="product-category">Category pick</p>
                                    <h3 class="product-name">
                                        <a href="{{ route('shop-item', $item->id) }}">{{ $item->name }}</a>
                                    </h3>
                                    <div class="product-price">
                                        @if($item->discount > 0)
                                            <span class="price-current">{{ number_format($item->price - ($item->price * ($item->discount / 100))) }} MMK</span>
                                            <span class="price-original">{{ number_format($item->price) }} MMK</span>
                                        @else
                                            <span class="price-current">{{ number_format($item->price) }} MMK</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="product-actions">
                                    <a class="btn-brand-outline" href="{{ route('shop-item', $item->id) }}">View detail</a>
                                    <div>
                                        <input type="hidden" class="qty" value="1">
                                        <button class="btn-brand w-100 addToCart" data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}" data-price="{{ $item->price }}" data-discount="{{ $item->discount }}"
                                        data-image="{{ $item->image }}">
                                            <i class="bi bi-bag-plus"></i>Add to cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="cart-card">
                                <div class="cart-empty">
                                    <i class="bi bi-grid"></i>
                                    <p>No products found in this category yet.</p>
                                    <a href="{{ route('shop') }}" class="btn-brand mt-3">Browse all products</a>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if(method_exists($items, 'links'))
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $items->links() }}
                    </div>
                @endif
            </div>
        </section>
@endsection
