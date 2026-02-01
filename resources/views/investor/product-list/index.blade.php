@extends('layouts.investor')
@section('title','Product List')
@section('content')
<style>
    .row {
        margin-right: -15px !important;
        margin-left: -15px !important;
    }

    .col-3 {
        width: 25%;
    }

    .col-lg-3 {
        width: 25%;
    }

    .col-md-3 {
        width: 25%;
    }

    .col-xl-3 {
        width: 25%;
    }

    .shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    }

    .rounded-4 {
        border-radius: 0.5rem !important;
    }

    .overflow-hidden {
        overflow: hidden !important;
    }

    .h-100 {
        height: 100% !important;
    }

    .position-relative {
        position: relative !important;
    }

    .p-0 {
        padding: 0 !important;
    }

    .d-flex {
        display: flex !important;
    }

    .flex-column {
        flex-direction: column !important;
    }

    .p-3 {
        padding: 1rem !important;
    }

    .mb-2 {
        margin-bottom: 0.5rem !important;
    }

    .text-muted {
        color: #6c757d !important;
    }

    .small {
        font-size: 1em;
    }

    .list-unstyled {
        padding-left: 0;
        list-style: none;
    }

    .flex-wrap {
        flex-wrap: wrap !important;
    }

    .gap-1 {
        gap: 0.25rem !important;
    }

    .gap-3 {
        gap: 1rem !important;
    }

    .align-items-center {
        align-items: center !important;
    }

    .fw-6 {
        font-weight: 600;
    }

    .mt-auto {
        margin-top: auto !important;
    }

    .justify-content-between {
        justify-content: space-between !important;
    }

    .btn {
        display: inline-block;
        font-weight: 400;
        line-height: 1.5;
        color: #212529;
        text-align: center;
        text-decoration: none;
        vertical-align: middle;
        cursor: pointer;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
        background-color: transparent;
        border: 1px solid transparent;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        border-radius: 0.25rem;
        transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 1rem !important;
        border-radius: 0.2rem;
    }

    .article-blog-item.style-2.type-3 {
        gap: 0px;
    }

    .article-blog-item.style-2.type-3 .image img {
        max-height: 348px;
        height: 100%;
    }

    .article-blog-item.style-2.type-3 .content {
        text-align: center;
        padding: 10px 20px 20px;
        border-radius: 0 0 10px 10px;
        border: 1px dashed #cfd9d2;
        background: var(--White);
        height: 114px !important;
    }

    .article-blog-item.style-2.type-3 .content .entry-meta {
        border: unset;
        padding-bottom: 0px;
        gap: 18px;
        justify-content: space-between;
        margin-bottom: 5px;
    }

    .article-blog-item.style-2.type-3 .content .entry-meta::after {
        content: none;
    }

    .article-blog-item.style-2.type-3 .content .entry-meta li:not(:last-child)::after {
        content: none;
    }

    .article-blog-item.style-2.type-3 .content .title {
        font-size: 17px;
        line-height: 22px;
        text-align: start;
        color: #348101;
    }

    .img-hover .hover-item {
        overflow: hidden;
    }

    .img-hover .hover-item img {
        width: 100%;
        transform: scale(1);
        transition: all 1s ease-in-out;
    }

    .img-hover:hover .hover-item img {
        transform: scale(1.15);
    }

    .product {
        height: 240px;
    }

    .project-button-1 {
        background-color: #aecc00;
        border-radius: 0 17px 0 0;
        font-size: 15px;
        color: #fff;
        font-weight: 400;
        text-align: center;
        width: 48%;
        padding: 10px 0;
    }

    .project-button-1:hover {
        background-color: #aecc00;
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

    .project-button-2:hover {
        background-color: #aecc00;
    }

</style>
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Product
                                List</h4>
                        </div>
                        {{-- <div class="row table-search-box pt-3 pb-2">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <select class="form-select form-control custom-input " id="defaultSelect">
                                    <option>All Customer</option>
                                    <option>Option2</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" id="sku" name="sku" placeholder="Customer Phone">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" id="sku" name="sku" placeholder="Order ID">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" id="sku" name="sku" placeholder="SKU">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                            <select class="form-select form-control custom-input " id="defaultSelect">
                                <option>Order Status</option>
                                <option>Option2</option>
                            </select>
                            </div>
                        </div>
                        <div class="col-sm-1">
                                <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                        </div>
                    </div> --}}
                    </div>

                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($products as $product)
            <div class="col-xl-3 col-md-3 col-lg-3 col-3 custom-col">
                <article
                    class="products article-blog-item type-3 style-2 img-hover rounded-4 shadow-sm overflow-hidden h-100">
                    <div class="image position-relative">
                        <div class="product">
                            <img class="lazyload h-100 w-100 object-fit-cover rounded"
                                data-src="{{ $product->images->first()?->image ? asset('storage/' . $product->images->first()->image) : asset('frontend/assets/images/default.jpg') }}"
                                src="{{ $product->images->first()?->image ? asset('storage/' . $product->images->first()->image) : asset('frontend/assets/images/default.jpg') }}"
                                alt="{{ $product->product_name }}">

                        </div>
                    </div>
                    <div class="content p-0 d-flex flex-column h-100">
                        <div class="p-3">
                            <ul class="entry-meta list-unstyled d-flex flex-wrap gap-3 small text-muted mb-2">

                                <li class="d-flex align-items-center gap-1">
                                    <i class='bx bxs-purchase-tag' ></i> <span>{{$product->productCategory->category_name }}</span>
                                </li>
                            </ul>
                            <h3 class="title fw-6">
                                <a href="{{ route('investor.product-details', $product->slug) }}" class="#">
                                    {{ $product->product_name }}
                                </a>
                            </h3>
                        </div>
                        @if ($product->selling_price)
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <a href="#" class="btn btn-sm project-button-1" style="pointer-events: none;">
                                <i class='bx bx-money'></i> {{ number_format($product->selling_price, 2)}} Tk
                            </a>

                            <a href="{{ route('investor.product-details', $product->slug) }}"
                                class="btn btn-sm project-button-2 px-3">
                                <i class='bx bx-cart'></i> Order Now
                            </a>
                        </div>
                        @endif
                    </div>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
