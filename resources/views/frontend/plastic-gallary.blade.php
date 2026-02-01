@extends('layouts.frontend-2')
@section('title', 'Plastic Gallery - '.$album->album_name)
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
                            Plastic Gallery Album: {{ $album->album_name }}
                        </p>
                        <h1 class="title">
                            {{ $album->album_name }} Photos
                        </h1>
                        <div class="icon-img">
                            <img src="{{ asset('frontend') }}/assets/images/item/line-throw-title.png" alt="">
                        </div>
                        <div class="breadcrumb">
                            <a href="javascript:void(0)">Home</a>
                            <div class="icon">
                                <i class="icon-arrow-right1"></i>
                            </div>
                            <a href="{{ route('plastic-album.page') }}">Plastic Gallery</a>
                            <div class="icon">
                                <i class="icon-arrow-right1"></i>
                            </div>
                            <a href="javascript:void(0)">{{ $album->album_name }}</a>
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
    @if(!empty($gallaries) && $gallaries->isNotEmpty())
    <section class="s-blog-post has-img-item">
        <div class="s-img-item item-1 d-none">
            <img src="{{ asset('frontend') }}/assets/images/page-title-top2.png" alt="">
        </div>
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-12">
                    <div class="heading-section has-text text-center">
                        <p class="sub-title"><i class='bx bxs-leaf'></i> {{ $album->album_name }} Plastic Gallery</p>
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
                                 alt="Plastic Gallery Image from {{ $album->album_name }}">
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
                        <a href="{{ route('plastic-album.page') }}" class="tf-btn gap-30 m-auto mt-5">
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
