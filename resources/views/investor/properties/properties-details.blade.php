@extends('layouts.investor')
@section('title','Properties Details')
@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }

    .info-row {
        padding-bottom: 4px;
        transition: border-color 0.3s ease;
    }

    .info-row:hover {
        color: #6c757d !important;
    }

    /* Fixed sidebar only on large screens */
    @media (min-width: 992px) {
        .custom-fixed-sidebar {
            position: fixed;
            top: 90px;
            /* adjust as needed */
            right: 30px;
            width: 25%;
            /* z-index: 1030; */
        }
    }

    @media (max-width: 991.98px) {
        .custom-fixed-sidebar {
            position: static;
            width: 100%;
        }
    }

    <style>.select2-dropdown {
        z-index: 99999 !important;
    }

    .info-row:hover {
        color: #6c757d !important;
    }


    /*------------ tabs ---------------- */
    .wg-tabs .menu-tab {
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 41px;
        margin-bottom: 25px;
        white-space: nowrap;
    }

    .wg-tabs .menu-tab.mb-61 {
        margin-bottom: 65px;
    }

    .wg-tabs .menu-tab.mb-65 {
        margin-bottom: 65px;
    }

    .wg-tabs .menu-tab .item a {
        padding-bottom: 10px 15px;
        position: relative;
        font-size: 18px;
        font-weight: 500;
        font-family: "Work Sans", sans-serif;
        display: block;
    }

    li {
        list-style: none;
    }

    .portfolio-wrap {
        max-width: 100%;
        margin: 0 auto;
        padding: 20px 0;
    }

    .grid-isotope-3 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        padding: 20px;
        /* space between items */
    }

    .grid-isotope-3 .item {
        width: 100%;
        padding: 0;
    }

    .box-portfolio {
        position: relative;
        z-index: 0;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        background-color: #fff;
        transition: transform 0.3s ease;
    }

    .box-portfolio.style-3 .image {
        height: 230px;
        position: relative;
        border-radius: 15px 15px 0 0;
        overflow: hidden;
    }

    .box-portfolio .image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .box-portfolio .content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 15px;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.6), transparent);
        color: #fff;
        text-align: center
    }

    .box-portfolio.style-3 .content-2:hover {
        background-color: #348101;
    }

    .content-2 {
        padding: 15px 15px 0px;
        font-size: 14px;
        line-height: 1.6;
    }

    .order-meta-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .order-meta-list li {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
    }

    .project-button-2 {
        padding: 10px 20px;
        background-color: #348101;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.3s ease;
        width: 100%;
        text-align: center;
    }

    .project-button-2:hover {
        background-color: #348101;
        color: #fff !important;
    }

    .box-portfolio.style-3:hover .content-2 {

        background-color: #348101;
    }


    .box-portfolio.style-3:hover .content-2 .text-main-2 {

        color: #fff !important;
    }

    .box-portfolio.style-3:hover .content-2 .text-small-2 {
        color: #fff !important;
    }

    .box-portfolio.style-3:hover .project-button-2 {

        background-color: #aecc00;

    }

    .order-meta-list li {
        display: flex;
        flex-direction: column;
        gap: 2px;
        text-align: start;
    }

    .text-small-2 {
        font-size: 12px;
        line-height: 16px;
        margin-bottom: 0px !important;
    }

    .text-main-2 {
        margin-bottom: 0px !important;
    }

    .order-meta-list {
        display: flex;
        align-items: center;
        gap: 25px;
        justify-content: space-between;
    }

    .badge {
        border-radius: 5px;
        margin-left: auto;
        line-height: 1;
        padding: 5px 9px;
        vertical-align: middle;
        font-weight: 400;
        font-size: 11px;
        border: 1px solid #31ce36;
        height: fit-content !important;
    }

    .select2-dropdown {
        z-index: 99999 !important;
    }

    .info-row:hover {
        color: #6c757d !important;
    }


    /*------------ tabs ---------------- */
    .wg-tabs .menu-tab {
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 41px;
        margin-bottom: 25px;
        white-space: nowrap;
    }

    .wg-tabs .menu-tab.mb-61 {
        margin-bottom: 65px;
    }

    .wg-tabs .menu-tab.mb-65 {
        margin-bottom: 65px;
    }

    .wg-tabs .menu-tab .item a {
        padding-bottom: 10px 15px;
        position: relative;
        font-size: 18px;
        font-weight: 500;
        font-family: "Work Sans", sans-serif;
        display: block;
    }

    li {
        list-style: none;
    }

    .portfolio-wrap {
        max-width: 100%;
        margin: 0 auto;
        padding: 20px 0;
    }

    .grid-isotope-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;

        /* space between items */
    }

    .grid-isotope-3 .item {
        width: 100%;
        padding: 0;
    }

    .box-portfolio {
        position: relative;
        z-index: 0;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        background-color: #fff;
        transition: transform 0.3s ease;
    }



    .box-portfolio.style-3 .image {
        height: 230px;
        position: relative;
        border-radius: 15px 15px 0 0;
        overflow: hidden;
    }

    .box-portfolio .image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .box-portfolio .content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 15px;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.6), transparent);
        color: #fff;
        text-align: center
    }

    .box-portfolio.style-3 .content-2:hover {
        background-color: #348101;
    }

    .content-2 {
        padding: 15px 15px 0px;
        font-size: 14px;
        line-height: 1.6;
    }

    .order-meta-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .order-meta-list li {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
    }

    .project-button-1 {
        background-color: #aecc00;
        font-size: 15px;
        color: #fff;
        font-weight: 400;
        text-align: center;
        width: 100%;
        padding: 10px 0;
    }

    .project-button-2 {
        background-color: #348101;
        border-radius: 17px 0 0 0;
        font-size: 15px;
        color: #fff;
        font-weight: 400;
        text-align: center;
        width: 48%;
        padding: 10px 0;
    }



    .project-button-1:hover {
        background-color: #348101;
        color: #fff !important;
    }

    .project-button-2:hover {
        background-color: #aecc00;
        color: #fff !important;
    }

    .box-portfolio.style-3:hover .content-2 {

        background-color: #348101;
    }


    .box-portfolio.style-3:hover .content-2 .text-main-2 {

        color: #fff !important;
    }

    .box-portfolio.style-3:hover .content-2 .text-small-2 {
        color: #fff !important;
    }

    .box-portfolio.style-3:hover .project-button-2 {

        background-color: #aecc00;

    }

    .box-portfolio.style-3:hover .project-button-box {

        background-color: #348101;

    }

    .order-meta-list li {
        display: flex;
        flex-direction: column;
        gap: 2px;
        text-align: start;
    }

    .text-small-2 {
        font-size: 12px;
        line-height: 16px;
        margin-bottom: 0px !important;
    }

    .text-main-2 {
        margin-bottom: 0px !important;
    }

    .order-meta-list {
        display: flex;
        align-items: center;
        gap: 25px;
        justify-content: space-between;
    }

    .badge {
        border-radius: 5px;
        margin-left: auto;
        line-height: 1;
        padding: 5px 9px;
        vertical-align: middle;
        font-weight: 400;
        font-size: 11px;
        border: 1px solid #31ce36;
        height: fit-content !important;
    }

    .details-card {
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        /* subtle shadow */
        border: 1px solid #e0e0e0;
        background-color: #fff;
    }

    .details-card .card-header {
        background-color: #235130;
        color: #fff;
        padding: 1rem 1.25rem;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .details-card .card-body {
        border-radius: 0 0 15px 15px;
        border: none;
        /* remove internal border */
        padding: 1.25rem;
        background-color: #fdfdfd;
    }

    .img-thumbnail {
        background-color: transparent;
        border: var(--bs-border-width) solid none !important;
        border-radius: 20px;
    }

    .project-title {
        position: relative;
        margin-bottom: 30px;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 7px;
        font-size: 32px;
        font-weight: 600;
        line-height: 40px;
        margin-top: 20px;
    }

    .wrap.s2 {
        padding-bottom: 20px;
    }

    .tips {

        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;

    }

    .wg-tips {
        width: 100%;
        padding: 15px 25px 18px;
        background-color: #f1f8e8;
        border-radius: 10px;
    }

    .wg-tips .caption {
        font-size: 20px;
        line-height: 25px;
        color: var(--Text-2);
        text-transform: uppercase;
        font-weight: 600;
        border-bottom: 1px solid #f1f8e8;
        width: fit-content;
        margin-bottom: 12px;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <!-- Left: Description Card -->
            <div class=" col-lg-8">
                <div class="card mb-4 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="post-div mb-3">
                            <div class="row g-2">
                                <div class="col-12 d-flex justify-content-center">
                                    @if($propertypackage?->image)
                                    <div class="w-100">
                                        <img src="{{ asset('storage/' . $propertypackage?->image) }}" alt="image"
                                            class="img-fluid img-thumbnail object-fit-cover w-100"
                                            style="height: 450px">
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class=" project-title mb-4 px-3 pt-3 d-flex align-items-center justify-content-between">
                            <h2 class="text-dark   fw-bold mb-1">
                                {{$propertypackage?->package_name??''}}</h2>
                            <div class="fs-14">
                                <span class="badge bg-primary">Category: {{$propertypackage?->property?->property_name??''}}</span>
                            </div>
                        </div>

                        <div class="mb-3">

                            <span class="text-1 text-justify">
                                {!! $propertypackage->description !!}
                            </span>


                            {{-- @if ($project?->projectDetail?->project_overview_check == 1)
                            <span>{!! $project->projectDetail->project_overview !!}</span>
                            @endif --}}


                        </div>

                    </div>
                </div>

            </div>

            <!-- Right: Investment Info -->
            <div class="col-lg-4 col-12 mt-4 mt-lg-0">
                <div id="fixed-right-sidebar" class="custom-fixed-sidebar">
                    <div class="details-card card  pt-0 pb-0 shadow-sm rounded">
                        <div class="card-header">
                            <h4 class="fw-semibold  text-light text-center">Details of {{$propertypackage?->package_name??''}}</h4>

                        </div>
                        <div class="card-body">
                            <div class="row text-secondary g-2 info-row">
                                <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                    <strong>Property:</strong>
                                    <span>{{$propertypackage?->package_name??''}}</span>
                                </div>
                                <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                    <strong>Property category:</strong>
                                    <span>{{$propertypackage?->property?->property_name??''}}</span>
                                </div>
                                {{-- <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                    <strong>Price:</strong>
                                    <span>৳ {{ $propertypackage?->selling_price ?? 'N/A' }}</span>
                                </div>
                                <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                    <strong>Available:</strong>
                                    <span>{{ $propertypackage?->stock_quantity ?? 'N/A' }} {{ $product?->unit ?? 'N/A'}}
                                    </span>
                                </div> --}}



                                {{-- <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                    <strong>Projected:</strong> <span>{{ $project?->projected ?? 'N/A' }}</span>
                                </div> --}}
                                {{-- <div class="col-12 border-bottom pb-2">
                                    <div class="row">
                                        <div class="col-6 d-flex justify-content-between">
                                            <strong>ROI:</strong>
                                            <span>Annually 0%</span>
                                        </div>
                                        <div class="col-6 d-flex justify-content-between">
                                            <strong>Status:</strong>
                                            <span class="text-success fw-semibold">0</span>
                                        </div>
                                    </div>
                                </div> --}}

                            </div>
                        </div>

                        <div class="project-button-box mb-0 pb-0 d-flex justify-content-between align-items-center">

                            <a href="#" class="project-button-1" data-bs-toggle="modal" data-bs-target="#make-product-order">
                                Buy Now
                            </a>
                        </div>
                    </div>
                    {{-- @if ($product?->video_url)
                    <div class="card pt-3 shadow-sm rounded mb-3">
                        <div class="card-body d-flex align-items-center justify-content-between flex-wrap p-3 pt-0">
                            <div class="w-100" >
                                    {!! $product->video_url !!}
                                </div>
                        </div>
                    </div>
                    @endif --}}
                </div>
            </div>
        </div> <!-- row end -->

        {{-- normal modal --}}
        <!-- Order Modal -->
{{-- <div class="modal fade" id="make-product-order" tabindex="-1" aria-labelledby="makeProductOrderLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><!-- made it wide for full form -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="makeProductOrderLabel">Place Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <!-- Your Order Form -->
                <form action="{{ route('investor.product-details.place-order') }}" method="GET" id="orderForm">
                    @csrf
                    <div class="row">
                        <!-- Left Section -->
                        <div class="" style="display: none;">
                            <div class="tf-page-checkout">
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
                                    <div class="mb-2">
                                        <input type="text" name="name" placeholder="Full Name *"
                                            value="{{ old('name', $user->name ?? '') }}">
                                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <input type="text" name="phone" placeholder="Phone Number *"
                                            value="{{ old('phone', $user->phone ?? '') }}">
                                        @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="mb-2">
                                        <input type="email" name="email" placeholder="Email Address *"
                                            value="{{ old('email', $user->email ?? '') }}">
                                        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    @if (!auth('customer')->check() && !auth('investor')->check())
                                        <div class="input-group password-container mb-2">
                                            <input type="password" name="password" placeholder="Password *"
                                                class="form-control password-input">
                                            <span class="input-group-text toggle-password" style="cursor: pointer;">
                                                <i class="bx bx-low-vision hide-icon fs-14"></i>
                                                <i class="bx bx-show-alt show-icon fs-14" style="display: none;"></i>
                                            </span>
                                        </div>
                                        @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    @endif
                                    <div class="mb-2">
                                        <input type="text" name="billing_address" placeholder="Billing Address *"
                                            value="{{ old('billing_address', $user->address ?? '') }}">
                                        @error('billing_address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>

                                    @if (auth('customer')->check() || auth('investor')->check())
                                        <div class="mb-2">
                                            <textarea name="comment" placeholder="Additional Info" style="height: 100px;">{{ old('comment') }}</textarea>
                                            @error('comment')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Right Section -->
                        <div class="col-lg-12">
                            <div class="tf-sidebar-cart">
                                <div class="box-order">
                                    <p class="title text-main-2 fw-bold">Your order details</p>
                                    <ul class="review-order-list">
                                        <li class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center w-60">
                                                <div class="image me-2 w-40">
                                                    <img class="w-100" src="{{ asset('storage/' . $product->images->first()->image) }}"
                                                        alt="" style="height:auto;">
                                                </div>
                                                <a href="#" class="link text-def fw-medium w-60">
                                                    1 × {{ $product->product_name }}
                                                </a>
                                            </div>
                                            <p class="text-def text-main-2 fw-medium mb-0 w-40 text-end">
                                                ৳ {{ $product->selling_price }} Tk
                                            </p>
                                        </li>
                                    </ul>

                                    <div class="subtotal d-flex justify-content-between align-items-center">
                                        <p>Subtotal</p>
                                        <p class="total text-main-2">৳ {{ $product->selling_price }} Tk</p>
                                    </div>
                                    <h5 class="total-order has-bt fw-medium d-flex justify-content-between align-items-center">
                                        <span>Total</span>
                                        <span class="total">৳ {{ $product->selling_price }} Tk</span>
                                    </h5>
                                    <div class="payment-box has-bt" id="accordionPayMethod">
                                        <div class="payment-item">
                                            <label for="delivery-method3"
                                                class="payment-header radio-item collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#accordionPayMethod-Three"
                                                aria-controls="accordionPayMethod-Three" aria-expanded="false">
                                                <input type="radio" name="payment-method" class="tf-check-rounded" checked
                                                    id="delivery-method3">
                                                <span class="text-def text-main-2 fw-medium">Cash on delivery</span>
                                            </label>
                                            <div id="accordionPayMethod-Three" class="collapse show"
                                                data-bs-parent="#accordionPayMethod">
                                                <p class="text-small sub-payment">
                                                    Pay with cash upon delivery.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <input type="hidden" name="customer_id"
                                        value="{{ auth('customer')->check() ? auth('customer')->id() : null }}">
                                    <input type="hidden" name="investor_id"
                                        value="{{ auth('investor')->check() ? auth('investor')->id() : null }}">
                                    <input type="hidden" name="total_price" value="{{ $product->selling_price }}">
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer border-0">
                        <div class="modal-button-box">
                            <a href="#" class="cancel-button-1" data-bs-dismiss="modal">
                                <i class="bx bx-x bx-flashing"></i> Cancel
                            </a>
                            <button type="submit" class="submit-button-1">
                                <i class="bx bx-upload bx-flashing"></i> Place Order
                            </button>
                        </div>
                    </div>
                </form>
                <!-- End Order Form -->
            </div>
        </div>
    </div>
</div> --}}

        <style>
            .related-header {
                padding: 10px 0px;
                background: azure;
                border-radius: 8px;
                margin-bottom: 12px;
                border: 1px dashed;
                text-align: center;
            }
            .related-header h3{
                font-size: 24px;
                font-weight: 600;
                color: #000;
            }
        </style>
    </div>

</div>
@endsection

@push('scripts')

<script>
    $(document).ready(function() {
    $('.remaining-days').each(function() {
        const startDate = new Date($(this).data('start-date'));
        const opportunityDays = parseInt($(this).data('opportunity-days'));
        const today = new Date();

        // Normalize dates
        startDate.setHours(0, 0, 0, 0);
        today.setHours(0, 0, 0, 0);

        // Calculate end date (start date + opportunity days)
        const endDate = new Date(startDate);
        endDate.setDate(startDate.getDate() + opportunityDays);

        let remainingDays = 0;

        if (today < startDate) {
            const daysUntilStart = Math.ceil((startDate - today) / (1000 * 60 * 60 * 24));
            remainingDays = daysUntilStart + opportunityDays;
        } else if (today >= endDate) {
            remainingDays = 0; // Investment period ended
        } else {
            remainingDays = Math.ceil((endDate - today) / (1000 * 60 * 60 * 24));
        }

        $(this).text(remainingDays + ' days');
    });
});




$(document).ready(function () {
    const $input = $("input[name='invest_amount']");
    const $select = $("#investment_media");

    const originalMin = parseFloat($input.attr("min"));
    const originalMax = parseFloat($input.attr("max"));

    $select.on("change", function () {
        const selected = $(this).val();

        if (selected === "1") {
            // Wallet selected - enable min/max
            $input.attr("min", originalMin);
            $input.attr("max", originalMax);

            $input.on("change", validateInput);
        } else {
            // SurjoPay selected - remove min/max
            $input.removeAttr("min");
            $input.removeAttr("max");

            $input.off("change", validateInput); // remove validation
        }
    });

    function validateInput() {
        const val = parseFloat($input.val());
        if (val < originalMin) {
            $input.val(originalMin);
        } else if (val > originalMax) {
            $input.val(originalMax);
        }
    }
});

</script>
@endpush
