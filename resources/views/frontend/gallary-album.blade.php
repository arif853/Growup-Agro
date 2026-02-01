@extends('layouts.frontend-2')
@section('title','Gallary Album')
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
<!-- Hero (Gallery Album) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $cover = $allCoverImages
            ->where('name', 'gallary')->where('status', 1)->first()
            ?? $allCoverImages->where('name', 'gallery')->where('status', 1)->first();
      @endphp

      @if ($cover && $cover->cover_image)
         <img src="{{ asset('storage/' . $cover->cover_image) }}" alt="Gallery Album">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Gallery Album">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">Our Precise Gallary Album</span>
         <h1 class="page-header__title">GrowUp Gallary</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">Gallary</a></li>
            <li class="breadcrumb-item active" aria-current="page">Album</li>
         </ol>
      </nav>
   </div>
</section>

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
                    <p class="title tf-animate-2">Our Album</p>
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
                                            <a href="{{ route('gallary.page', $album->slug) }}" class="#">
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
