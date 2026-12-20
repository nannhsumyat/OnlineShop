@extends('layouts.front')
@section('content')

        <!-- Product detail -->
        <section class="section-block">
            <div class="container px-4 px-lg-5">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-decoration-none" style="color: var(--shop-muted);">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: var(--shop-text);">{{ $item->name }}</li>
                    </ol>
                </nav>

                <div class="product-detail-card">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-lg-6">
                            <div class="product-detail-media h-100">
                                <img src="{{ $item->image }}" alt="{{ $item->name }}" />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="product-detail-body">
                                <span class="product-meta"><i class="bi bi-upc-scan"></i> Code: {{ $item->code_no }}</span>
                                <h1 class="product-detail-title">{{ $item->name }}</h1>

                                <div class="product-detail-price">
                                    @if($item->discount > 0)
                                        <span class="price-current">{{ number_format($item->price - ($item->price * ($item->discount / 100))) }} MMK</span>
                                        <span class="price-original">{{ number_format($item->price) }} MMK</span>
                                        <span class="discount-pill">Save {{ $item->discount }}%</span>
                                    @else
                                        <span class="price-current">{{ number_format($item->price) }} MMK</span>
                                    @endif
                                </div>

                                <p class="product-description">{{ $item->description ?? 'A quality product selected for your everyday needs. Add it to your cart and enjoy a smooth shopping experience with reliable service.' }}</p>

                                <div class="detail-purchase">
                                    <div class="qty-control">
                                        <span class="qty-label">Qty</span>
                                        <input class="qty-input qty" id="inputQuantity" type="number" min="1" value="1" />
                                    </div>
                                    <button class="btn-brand addToCart" type="button" data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}" data-price="{{ $item->price }}" data-discount="{{ $item->discount }}"
                                        data-image="{{ $item->image }}">
                                        <i class="bi bi-bag-plus"></i>
                                        Add to cart
                                    </button>
                                </div>

                                <div class="product-perks">
                                    <div class="perk-item">
                                        <i class="bi bi-truck"></i>
                                        <div><strong>Convenient delivery</strong><span>Delivered to your doorstep</span></div>
                                    </div>
                                    <div class="perk-item">
                                        <i class="bi bi-shield-check"></i>
                                        <div><strong>Quality checked</strong><span>Carefully selected products</span></div>
                                    </div>
                                    <div class="perk-item">
                                        <i class="bi bi-arrow-repeat"></i>
                                        <div><strong>Easy returns</strong><span>Simple and hassle-free</span></div>
                                    </div>
                                    <div class="perk-item">
                                        <i class="bi bi-chat-dots"></i>
                                        <div><strong>Support ready</strong><span>We're here to help</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related products -->
        <section class="section-block pt-0">
            <div class="container px-4 px-lg-5">
                <div class="section-header">
                    <div>
                        <span class="section-eyebrow">You may also like</span>
                        <h2 class="section-title">Related products</h2>
                        <p class="section-subtitle">More items picked from the same collection.</p>
                    </div>
                </div>

                <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4">
                    @forelse($related_items as $item)
                        <div class="col">
                            <div class="product-card">
                                <a href="{{ route('shop-item', $item->id) }}" class="product-media">
                                    @if($item->discount > 0)
                                        <span class="product-badge">{{ $item->discount }}% OFF</span>
                                    @endif
                                    <img src="{{ $item->image }}" alt="{{ $item->name }}" loading="lazy" />
                                </a>
                                <div class="product-body">
                                    <p class="product-category">Related item</p>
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
                                    <i class="bi bi-bag"></i>
                                    <p>No related products found.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
@endsection
