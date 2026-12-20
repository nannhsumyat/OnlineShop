@extends('layouts.front')
@section('content')

        <!-- Hero -->
        <section class="page-hero">
            <div class="container px-4 px-lg-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <span class="hero-eyebrow"><i class="bi bi-stars"></i> Curated for everyday living</span>
                        <h1 class="hero-title">Shop quality products, beautifully made simple.</h1>
                        <p class="hero-text">Discover thoughtfully selected items at honest prices. Browse the collection and find something you'll love.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Products -->
        <section class="section-block">
            <div class="container px-4 px-lg-5">
                <div class="section-header">
                    <div>
                        <span class="section-eyebrow">Our Collection</span>
                        <h2 class="section-title">All Products</h2>
                        <p class="section-subtitle">Fresh picks and everyday essentials, all in one place.</p>
                    </div>
                    <div class="section-count">
                        @if(method_exists($items, 'total'))
                            Showing {{ $items->count() }} of {{ $items->total() }} products
                        @else
                            {{ $items->count() }} products
                        @endif
                    </div>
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
                                    <p class="product-category">Product</p>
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
                                    <i class="bi bi-box-seam"></i>
                                    <p>No products available at the moment. Please check back soon.</p>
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
