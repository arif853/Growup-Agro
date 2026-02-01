@extends('layouts.frontend-2')
@section('title','Product Details')
<style>
    .main-content .content-inner .rating-wrap {
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        gap: 18px;
        align-items: center;
        margin-bottom: 16px;
    }

    .blog-bot {
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 0;
        margin: 0;
        border-bottom: 1px solid var(--Border);
        border-top: 1px solid var(--Border);
    }

    .blog-bot .share {
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 10px 0px;
    }

    .blog-bot .share .icon {
        width: 43px;
        height: 43px;
        border-radius: 50%;
        background-color: var(--Primary);
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
    }

    .blog-bot .share p.mr-23 {
        margin-right: 23px;
    }

    .blog-bot .share .icon i {
        color: var(--White);
    }

    .product-tags .tags-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        /* or use var(--Dark) */
        margin-bottom: 8px;
    }

    .s-tab {
        background: #fff;
    }

    .tags-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 8px;
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .tags-list li a {
        display: inline-block;
        font-size: 14px;
        padding: 6px 14px;
        border-radius: 20px;
        background-color: #f5f5f5;
        /* subtle background */
        border: 1px solid var(--Border-4, #ddd);
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease-in-out;
    }

    .tags-list li a:hover {
        background-color: var(--Primary, #007bff);
        color: var(--White, #fff);
        border-color: var(--Primary, #007bff);
    }

    .tags-list {
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        gap: 9px 8px;
        flex-wrap: wrap;
    }

    .tags-list li a {
        display: block;
        letter-spacing: 1px;
        padding: 10px 20px 8px 22px;
        border-radius: 17.5px;
        border: 1px solid var(--Border-4);
    }

    .tags-list li a:hover {
        background-color: var(--Bg);
        color: var(--White);
        border-color: var(--Bg);
    }

    .wg-tabs.style-2 {
        margin-top: 29px !important;
        border-radius: 20px;
        border: 1px solid var(--Border);
        padding: 0px 130px 72px !important;
    }


    .wg-tabs.style-2 .menu-tab {
        padding: 5px 0px !important;
        margin-top: -32px;
        margin-bottom: 38px;
        gap: 14px;
        background: white !important;
    }

    .wg-tabs.style-2 .menu-tab .item a {
        font-size: 16px !important;
        background-color: var(--Bg-9) !important;
        color: #0d401c !important;
        border-radius: 27.5px !important;
        padding: 20px 56px 20px 52px !important;
    }

    .wg-tabs .menu-tab .item a {
        padding-bottom: 15px;
        position: relative;
        font-size: 18px;
        font-weight: 500;
        font-family: "Work Sans", sans-serif;
        display: block;
    }

    .wg-tabs.style-2 .menu-tab .item.active a {
        background-color: #0d401c !important;
        color: var(--White) !important;
    }

    .wg-tabs.style-2 .menu-tab .item:hover a {
        background-color: #0d401c !important;
        color: var(--White) !important;
    }
    .product-section .swiper-wrapper{
height: 400px !important;
    }
    .product-section .custom{
height: 130px !important;
    }
</style>
@section('content')
<!-- Hero (Product Details) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $tradingCover = ($allCoverImages ?? collect())
            ->where('name', 'trading')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($tradingCover && $tradingCover->cover_image)
         <img src="{{ asset('storage/' . $tradingCover->cover_image) }}" alt="Product Details">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Product Details">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Outstanding Product We Have Implemented</span>
         <h1 class="page-header__title">Product Details</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Grow Up Product</li>
         </ol>
      </nav>
   </div>
</section>

<!-- Main-content -->
<div class="container my-5">
    <div class="row">
        <!-- Product Images -->
        <div class="col-md-6">
            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach ($product->images as $key => $image)
                    <div class="carousel-item @if($key==0) active @endif">
                        <img src="{{ asset('storage/' . $image->image) }}" class="d-block w-100" alt="{{ $product->product_name }}">
                    </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>

                <!-- Thumbnails -->
                <div class="d-flex mt-3">
                    @foreach ($product->images as $key => $image)
                    <div class="me-2" style="width: 60px; cursor: pointer;" data-bs-target="#productCarousel" data-bs-slide-to="{{ $key }}">
                        <img src="{{ asset('storage/' . $image->image) }}" class="img-fluid">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-6">
            <h3 class="fw-bold">{{ $product->product_name }}</h3>
            <div class="mb-2">
                <span class="text-warning">
                    @for($i=0;$i<5;$i++)
                        <i class="fa-solid fa-star"></i>
                    @endfor
                </span>
                <span class="ms-2">(1 customer review)</span>
            </div>
            <h4 class="text-success">৳ {{ $product->selling_price }} Tk</h4>
            <p>{!! Str::limit($product->description, 200) !!}</p>
            <p class="text-success">
                <i class="fa-solid fa-check-circle"></i>
                Available: {{ $product->stock_quantity }} {{ $product->unit }}
            </p>

            @auth('customer')
            <a href="#" class="btn btn-primary mb-2">Buy Now</a>
            @else
            <a href="{{ route('checkout', $product->slug) }}" class="btn btn-primary mb-2">Buy Now</a>
            @endauth

            <!-- Wishlist and Compare -->
            <div class="d-flex gap-2">
                <a href="#wishlist" class="btn btn-outline-secondary"><i class="fa-solid fa-heart"></i> Wishlist</a>
                <a href="#" class="btn btn-outline-secondary"><i class="fa-solid fa-repeat"></i> Compare</a>
            </div>

            <ul class="list-unstyled mt-3">
                @if ($product->sku)
                <li>SKU: {{ $product->sku }}</li>
                @endif
                <li>Category: <a href="#">{{ $product->productCategory->category_name }}</a></li>
                <li>Subcategory: <a href="#">{{ $product->subCategory->category_name }}</a></li>
            </ul>

            <div class="mt-3">
                {!! $product->video_url !!}
            </div>

            @if (!empty($product->tags))
            @php
            $tags = array_map('trim', explode(',', $product->tags));
            @endphp
            <div class="mt-3">
                <strong>Tags:</strong>
                @foreach($tags as $tag)
                <a href="#" class="badge bg-secondary">{{ $tag }}</a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Tabs Section -->
<div class="container my-5">
    <ul class="nav nav-tabs" id="productTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">Description</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="additional-tab" data-bs-toggle="tab" data-bs-target="#additional" type="button" role="tab">Additional Information</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="review-tab" data-bs-toggle="tab" data-bs-target="#review" type="button" role="tab">Review (1)</button>
        </li>
    </ul>
    <div class="tab-content border p-3" id="productTabContent">
        <div class="tab-pane fade show active" id="description" role="tabpanel">
            <h5>About {{ $product->product_name }}</h5>
            <p>{!! $product->description !!}</p>
        </div>
        <div class="tab-pane fade" id="additional" role="tabpanel">
            <table class="table table-bordered">
                <tr>
                    <th>Min Order</th>
                    <td>{{ $product->min_quantity }}</td>
                </tr>
                <tr>
                    <th>SKU</th>
                    <td>{{ $product->sku }}</td>
                </tr>
                <tr>
                    <th>Availability</th>
                    <td>In Stock ({{ $product->stock_quantity }} {{ $product->unit }})</td>
                </tr>
            </table>
        </div>
        <div class="tab-pane fade" id="review" role="tabpanel">
            <h5>Comments</h5>
            <div class="mb-3">
                <strong>Christine Rose</strong> <small>July 29, 2024</small>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
            </div>
            <form>
                <div class="mb-2">
                    <input type="text" class="form-control mb-2" placeholder="Name*" required>
                    <input type="email" class="form-control" placeholder="Email*" required>
                </div>
                <div class="mb-2">
                    <textarea class="form-control" placeholder="Your Review..." required></textarea>
                </div>
                <button class="btn btn-primary">Post Review</button>
            </form>
        </div>
    </div>
</div>

@endsection
