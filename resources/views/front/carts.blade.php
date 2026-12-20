@extends('layouts.front')
@section('content')

        <!-- Cart hero -->
        <section class="page-hero">
            <div class="container px-4 px-lg-5">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('shop') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Cart</li>
                    </ol>
                </nav>
                <span class="hero-eyebrow"><i class="bi bi-bag-check"></i> Your shopping cart</span>
                <h1 class="hero-title mb-2">Review your items</h1>
                <p class="hero-text mx-0">Check your selections, adjust quantities, and complete your order when you're ready.</p>
            </div>
        </section>

        <!-- Cart content -->
        <section class="section-block">
            <div class="container px-4 px-lg-5">
                <div class="row g-4 g-lg-5 align-items-start">
                    <div class="col-lg-8">
                        <div class="cart-card">
                            <div class="cart-card-header">
                                <div>
                                    <h2>Cart items</h2>
                                    <p>Items you've added to your cart</p>
                                </div>
                                <a href="{{ route('shop') }}" class="btn-brand-outline">
                                    <i class="bi bi-arrow-left"></i> Continue shopping
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table cart-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Product</th>
                                            <th>Image</th>
                                            <th>Price</th>
                                            <th>Discount</th>
                                            <th>Qty</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody">
                                        <tr>
                                            <td colspan="7" class="p-0">
                                                <div class="cart-empty">
                                                    <i class="bi bi-bag"></i>
                                                    <p>Your cart is empty.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="checkout-card">
                            <h3>Order summary</h3>
                            <p class="checkout-sub">Complete your details to place the order.</p>

                            @guest
                                <div class="cart-empty py-4 px-0">
                                    <i class="bi bi-person-lock" style="font-size:2rem;"></i>
                                    <p class="mb-3">Please log in to continue with checkout.</p>
                                    <a href="/login" class="btn-brand w-100">Log in to checkout</a>
                                    <a href="/register" class="btn-brand-outline w-100 mt-2">Create an account</a>
                                </div>
                            @else
                                <form method="post" id="paymentForm" class="row g-3" enctype="multipart/form-data">
                                    @csrf
                                    <div class="col-12">
                                        <label for="payment_slip" class="form-label">Payment slip</label>
                                        <input type="file" name="payment_slip" id="payment_slip" class="form-control" accept="image/*">
                                        <div class="form-text">Upload a screenshot or photo of your payment.</div>
                                    </div>
                                    <div class="col-12">
                                        <label for="payment_method" class="form-label">Payment method</label>
                                        <select name="payment_method" id="payment_method" class="form-select">
                                            <option value="">Choose a payment method</option>
                                            @foreach($payments as $payment)
                                                <option value="{{ $payment->id }}">{{ $payment->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="address" class="form-label">Delivery address</label>
                                        <textarea name="address" id="address" class="form-control" rows="4" placeholder="Enter your full delivery address"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="checkout-note">
                                            <i class="bi bi-shield-check"></i>
                                            <span>Your order details will be submitted securely for confirmation.</span>
                                        </div>
                                    </div>
                                    <div class="col-12 d-grid mt-2">
                                        <button class="btn-brand" type="submit" id="order-now">
                                            <i class="bi bi-check2-circle"></i> Place order
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>


@endsection
@section('script')
    <script>
        $(document).ready(function(){
            //ajax set up
            $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
            });

            // $('#order-now').click(function(){
            //     let itemString = localStorage.getItem('shops');
            //     $.post("{{route('orderNow')}}", {data:itemString}, function(response){
            //         console.log(response);
            //     })
            // })

            $('#paymentForm').on('submit', function(e){
                e.preventDefault();
                var formData = new FormData(this);
                console.log(formData);
                let itemString = localStorage.getItem('shops');
                formData.append('orderItems', itemString);
                
                $.ajax({
                    type: 'POST',
                    url : "{{route('orderNow')}}",
                    data:formData,
                    processData:false,
                    contentType:false,
                    success:function(response){
                        console.log(response);
                        
                        if(response){
                            alert('Order Successful');
                            localStorage.clear('shops');
                            location.href='/';
                        }
                    }
                })
            })
        })
    </script>
@endsection
