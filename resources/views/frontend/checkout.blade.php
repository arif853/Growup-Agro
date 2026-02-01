@extends('layouts.frontend-2')
@section('title','Checkout')
@section('content')
<!-- Hero (Checkout) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $cover = $allCoverImages
            ->where('name', 'checkout')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($cover && $cover->cover_image)
         <img src="{{ asset('storage/' . $cover->cover_image) }}" alt="Checkout">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Checkout">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Outstanding Product We Have Implemented</span>
         <h1 class="page-header__title">Checkout</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Checkout</li>
         </ol>
      </nav>
   </div>
</section>

<!-- Main-content -->
<div class="product-section main-content page-blog-single z-0">
    <div class="tf-container w-1290">
        <form action="{{ route('product.place-order') }}" method="POST" id="orderForm">
            @csrf
            <div class="row">
                <div class="col-lg-7">
                    <div class="tf-page-checkout">
                        @if (!auth('customer')->check() && !auth('investor')->check())
                            <div class="tf-cols">
                                <div class="cols-12 cols-md-6">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#customer-login" class="tf-btn-nor style-2 w-100">
                                        <i class="fa-solid fa-user"></i>
                                        Login as a Customer
                                    </a>
                                </div>
                                <div class="cols-12 cols-md-6">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#investor-login" class="tf-btn-nor style-2 w-100">
                                        <i class="fa-solid fa-user"></i>
                                        Login as a Investor
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="cols-12 cols-md-6">
                                @if (auth('customer')->check())
                                    <a href="{{ route('customer-logout') }}" class="tf-btn-nor style-2"><i class="fa-solid fa-user"></i>Logout (Customer)</a>
                                @elseif (auth('investor')->check())
                                    <a href="{{ route('investor-logout') }}" class="tf-btn-nor style-2">
                                        <i class="fa-solid fa-user"></i>
                                        Logout (Investor)
                                    </a>
                                @endif
                            </div>
                        @endif
                        @php
                            $user = null;
                            if (auth('customer')->check()) {
                                $user = auth('customer')->user();
                            } elseif (auth('investor')->check()) {
                                $user = auth('investor')->user();
                            }
                        @endphp

                        <div class="wrap">
                            <h5 class="title fw-bold">Billing details</h5>
                            <div>
                                <input type="text" name="name" placeholder="Full Name *" required="" value="{{ old('name', $user->name ?? '') }}"><br>
                                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <input type="text" name="phone" placeholder="Phone Number *" required="" value="{{ old('phone', $user->phone ?? '') }}"><br>
                                @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <input type="email" name="email" placeholder="Email Address *" required="" value="{{ old('email', $user->email ?? '') }}"><br>
                                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            @if (!auth('customer')->check() && !auth('investor')->check())
                                <div class="input-group password-container">
                                    <input type="password" name="password" placeholder="Password *" required="" class="form-control password-input">
                                    <span class="input-group-text toggle-password" style="cursor: pointer;">
                                        <i class="bx bx-low-vision hide-icon fs-14"></i>
                                        <i class="bx bx-show-alt show-icon fs-14" style="display: none;"></i>
                                    </span>
                                </div>
                                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            @endif
                            <div>
                                <input type="text" name="billing_address" placeholder="Billing Address *" required="" value="{{ old('billing_address', $user->address ?? '') }}"><br>
                                @error('billing_address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            @if (auth('customer')->check() || auth('investor')->check())
                            <div>
                                <textarea name="comment" placeholder="Additional Info" style="height: 100px;">{{ old('comment') }}</textarea><br>
                                @error('comment')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="tf-sidebar-cart">
                        <div class="box-order">
                            <p class="title text-main-2 fw-bold">Your order details</p>
                            <ul class="review-order-list ">
                                <li>
                                    <div class="product-thumb">
                                        <div class="image">
                                            <img src="{{ asset('storage/' . $product->images->first()->image) }}" alt="" class=" ls-is-cached lazyloaded">
                                        </div>
                                        <a href="#" class="link text-def fw-medium">
                                            1 × {{ $product->product_name }}
                                        </a>
                                    </div>
                                    <p class="text-def text-main-2 fw-medium">৳ {{$product->selling_price}} Tk</p>
                                </li>
                            </ul>
                            <div class="subtotal d-flex justify-content-between align-items-center">
                                <p>Subtotal</p>
                                <p class="total text-main-2">৳ {{$product->selling_price}} Tk</p>
                            </div>
                            <h5 class="total-order has-bt fw-medium d-flex justify-content-between align-items-center">
                                <span>Total</span>
                                <span class="total">৳ {{$product->selling_price}} Tk</span>
                            </h5>
                            <div class="payment-box has-bt" id="accordionPayMethod">
                                <div class="payment-item">
                                    <label for="delivery-method3" class="payment-header radio-item collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPayMethod-Three" aria-controls="accordionPayMethod-Three" aria-expanded="false">
                                        <input type="radio" name="payment-method" class="tf-check-rounded" checked id="delivery-method3">
                                        <span class="text-def text-main-2 fw-medium">Cash on delivery</span>
                                    </label>
                                    <div id="accordionPayMethod-Three" class="collapse show" data-bs-parent="#accordionPayMethod">
                                        <p class="text-small sub-payment">
                                            Pay with cash upon delivery.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="customer_id" value="{{ auth('customer')->check() ? auth('customer')->id() : null }}">
                            <input type="hidden" name="investor_id" value="{{ auth('investor')->check() ? auth('investor')->id() : null }}">
                            <input type="hidden" name="total_price" value="{{ $product->selling_price }}">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="box-btn">
                                <button type="submit" class="tf-btn-nor w-100 text-light" id="placeOrderBtn">
                                    Place Order
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@include('frontend.customer.login-register-modal')
@include('frontend.investor.login-modal')
@endsection


@push('script')
<!-- SweetAlert2 JS -->
{{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#orderForm').on('submit', function(e) {
        // Check if user is not logged in (both customer and investor)
        @if (!auth('customer')->check() && !auth('investor')->check())
            e.preventDefault(); // Prevent form submission

            Swal.fire({
                title: 'Login Required',
                text: 'Please login or register first to place an order.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Login',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                width: '400px',
                padding: '3em',
                customClass: {
                    popup: 'swal-wide', // Add custom class
                    title: 'swal-title',
                    content: 'swal-text',
                    confirmButton: 'swal-confirm',
                    cancelButton: 'swal-cancel'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show customer login modal
                    $('#customer-login').modal('show');
                }
            });
            return false;
        @endif
    });
});
</script> --}}

{{-- <style>
/* Custom CSS for SweetAlert */
.swal-wide {
    width: 400px !important;
    font-size: 1.4rem !important;
}
.swal-title {
    font-size: 2rem !important;
}
.swal-text {
    font-size: 1.2rem !important;
}
.swal-confirm, .swal-cancel {
    font-size: 1.4rem !important;
    padding: 10px 15px !important;
}
.swal2-icon {
	margin: 0.6em auto .6em;
}
</style> --}}

<script>
    $(document).ready(function() {
        $('.toggle-password').on('click', function() {
            // Find the password input relative to the clicked toggle
            var passwordField = $(this).siblings('.password-input');
            var hideIcon = $(this).find('.hide-icon');
            var showIcon = $(this).find('.show-icon');

            if (passwordField.attr('type') === 'password') {
                passwordField.attr('type', 'text');
                hideIcon.hide();
                showIcon.show();
            } else {
                passwordField.attr('type', 'password');
                hideIcon.show();
                showIcon.hide();
            }
        });
    });
</script>
@endpush
