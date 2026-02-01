@extends('layouts.frontend-2')
@section('title','Plastic Album')
@push('style')
<link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/member.css">
@endpush
@section('content')
<style>
    .s-our-history .content-section .heading-section p{
        color: #fff;
    }
    .heading-section.style-3 .sub-title {
        color: var(--Secondary) !important;
    }
</style>
<!-- Page-title -->
<div class="page-title page-about-us">
    <div class="rellax" data-rellax-speed="5">
        @php
            $aboutImage = $allCoverImages
                ->where('name', 'plastic')
                ->where('status', 1)
                ->first();
        @endphp

        @if ($aboutImage && $aboutImage->cover_image)
            <img src="{{ asset('storage/' . $aboutImage->cover_image) }}" alt="">
        @else
            <img src="{{ asset('frontend') }}/assets/images/width-bg-1.jpg" alt="">
        @endif
    </div>
    <div class="content-wrap">
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-12">
                    <div class="content">
                        <p class="sub-title">
                            Our Precise Plastic Album
                        </p>
                        <h1 class="title">
                            GrowUp Plastic
                        </h1>
                        <div class="icon-img">
                            <img src="{{ asset('frontend') }}/assets/images/item/line-throw-title.png" alt="">
                        </div>
                        <div class="breadcrumb">
                            <a href="javascript:void(0)">Home</a>
                            <div class="icon">
                                <i class="icon-arrow-right1"></i>
                            </div>
                            <a href="javascript:void(0)">Plastic </a>
                            <div class="icon">
                                <i class="icon-arrow-right1"></i>
                            </div>
                            <a href="javascript:void(0)">Album</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.Page-title -->
<!-- Main-content -->
<div class="main-content pb-0 pt-0">
<style>
    .article-blog-item.style-2.type-3 .content {
        height: 60px !important;
    }
    .article-blog-item.style-2.type-3 .content .title {
        text-align: center !important;
    }
</style>
@if(!empty($albums) && $albums->isNotEmpty())
<section class="s-blog-post has-img-item">
    <div class="s-img-item item-1 d-none">
        <img src="{{ asset('frontend') }}/assets/images/page-title-top2.png" alt="">
    </div>
    <div class="tf-container w-1290">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading-section has-text text-center">
                    <p class="sub-title"><i class='bx bxs-leaf'></i> GrowUp Agrotech </p>
                    <p class="title tf-animate-2">Our Plastics</p>
                </div>
            </div>
        </div>
    </div>
    <div class="s-slide">
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-12">
                    <div class="slider-blog-post">
                        <div class="row">
                            @foreach ($albums as $album)
                            <div class="col-xl-4 col-md-4 col-lg-4 col-4 custom-col" style="margin-bottom: 35px;">
                                <article
                                    class="products article-blog-item type-3 style-2 img-hover rounded-4 shadow-sm overflow-hidden h-100">
                                    <div class="image position-relative">
                                        <div class="product">
                                            <img class="lazyload h-100 w-100 object-fit-cover rounded"
                                                data-src="{{ $album->album_image ? asset('storage/' . $album->album_image) : asset('frontend/assets/images/default.jpg') }}"
                                                src="{{ $album->album_image ? asset('storage/' . $album->album_image) : asset('frontend/assets/images/default.jpg') }}"
                                                alt="{{ $album->album_name }}">
                                        </div>
                                    </div>
                                    <div class="content p-3 d-flex flex-column h-100">
                                        {{-- <ul
                                            class="entry-meta list-unstyled d-flex flex-wrap gap-3 small text-muted mb-2">

                                            <li class="d-flex align-items-center gap-1">
                                                <i class="fa-solid fa-tag"></i> <span>{{ $product->productCategory->category_name }}</span>
                                            </li>
                                        </ul> --}}
                                        <h3 class="title fw-6">
                                            <a href="{{ route('plastic-gallary.page', $album->slug) }}" class="#">
                                                {{  $album->album_name }}
                                            </a>
                                        </h3>

                                    </div>
                                </article>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endif
</div>
<!-- /.Main-content -->
@endsection
