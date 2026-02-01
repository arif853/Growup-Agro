@extends('layouts.frontend-2')
@section('title', 'Gallery - '.$album->album_name)
@push('style')
<link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/member.css">
<style>
    .s-our-history .content-section .heading-section p{
        color: #fff;
    }
    .heading-section.style-3 .sub-title {
        color: var(--Secondary) !important;
    }
    .gallery-img {
        transition: transform 0.3s ease;
        height: 250px;
        width: 100%;
        object-fit: cover;
    }
    .gallery-img:hover {
        transform: scale(1.03);
    }
    .gallery-item {
        margin-bottom: 20px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .lightbox img {
        max-height: 80vh;
    }
    .no-images {
        padding: 50px 0;
        text-align: center;
    }
</style>
@endpush
@section('content')
<!-- Hero (Gallery Album Details) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $globalCover = ($allCoverImages ?? collect())
            ->where('name', 'gallary')->where('status', 1)->first()
            ?? ($allCoverImages ?? collect())->where('name', 'gallery')->where('status', 1)->first();
      @endphp

      @if(!empty($album->cover_image))
         <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->album_name }}">
      @elseif($globalCover && $globalCover->cover_image)
         <img src="{{ asset('storage/' . $globalCover->cover_image) }}" alt="Gallery">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Gallery">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">Gallery Album: {{ $album->album_name }}</span>
         <h1 class="page-header__title">{{ $album->album_name }} Photos</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('gallary.album.page') }}">Gallery</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $album->album_name }}</li>
         </ol>
      </nav>
   </div>
</section>


<!-- Main-content -->
<div class="main-content pb-0 pt-0">
    @if(!empty($gallaries) && $gallaries->isNotEmpty())
    <section class="s-blog-post has-img-item">
        <div class="s-img-item item-1 d-none">
            <img src="{{ asset('frontend') }}/assets/images/page-title-top2.png" alt="">
        </div>
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-12">
                    <div class="heading-section has-text text-center">
                        <p class="sub-title"><i class='bx bxs-leaf'></i> {{ $album->album_name }} Gallery</p>
                        <p class="title tf-animate-2">Photo Collection</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="tf-container w-1290">
            <div class="row">
                @foreach ($gallaries as $gallery)
                <div class="col-xl-4 col-md-4 col-lg-4 col-6 mb-4">
                    <div class="gallery-item">
                        <a href="{{ $gallery->gallery_image ? asset('storage/' . $gallery->gallery_image) : asset('frontend/assets/images/default.jpg') }}"
                           data-lightbox="gallery-{{ $album->id }}"
                           data-title="{{ $album->album_name }}">
                            <img class="gallery-img"
                                 src="{{ $gallery->gallery_image ? asset('storage/' . $gallery->gallery_image) : asset('frontend/assets/images/default.jpg') }}"
                                 alt="Gallery Image from {{ $album->album_name }}">
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @else
    <section class="s-blog-post has-img-item">
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-12">
                    <div class="no-images">
                        <i class="fas fa-images fa-3x mb-3" style="color: #ccc;"></i>
                        <h4>No images in this album yet</h4>
                        <p>Check back later or browse our other galleries</p>
                        <a href="{{ route('gallary.album.page') }}" class="tf-btn gap-30 m-auto mt-5">
                            <span class="text-style cl-primary">View All Albums</span>
                            <div class="icon"><i class="bx bxs-chevron-right"></i></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
</div>
<!-- /.Main-content -->
@endsection
