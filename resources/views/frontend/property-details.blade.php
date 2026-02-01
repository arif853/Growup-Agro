@extends('layouts.frontend-2')
@section('title','Property Details')

@section('content')
<style>
    .property .image {
        height: 500px !important;
    }
</style>
<!-- Hero (Property Detail) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $propCover = ($allCoverImages ?? collect())
            ->where('name', 'properties')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($propCover && $propCover->cover_image)
         <img src="{{ asset('storage/' . $propCover->cover_image) }}" alt="Property Detail">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Property Detail">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Outstanding Properties We Have Implemented</span>
         <h1 class="page-header__title">{{ $property->property_name ?? $propertypackage->package_name ?? 'Property Detail' }}</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Properties</li>
         </ol>
      </nav>
   </div>
</section>

<!-- Main-content -->
<div class="main-content page-blog-single">
    <div class="blog-single">
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-8">
                    <div class="content property">
                        <div class="swiper-container slider-service-detail">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="image">
                                        <img src="{{ asset('storage/' . $propertypackage->image) }}"
                                            data-src="{{ asset('storage/' . $propertypackage->image) }}" alt=""
                                            class="lazyload">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="image">
                                        <img src="{{ asset('storage/' . $propertypackage->image) }}"
                                            data-src="{{ asset('storage/' . $propertypackage->image) }}" alt=""
                                            class="lazyload">
                                    </div>
                                </div>
                            </div>
                            <div class="btn-service-detail btn-next style-2">
                                <i class="icon-arrow_right"></i>
                            </div>
                            <div class="btn-service-detail btn-prev style-2">
                                <i class="icon-arrow_left"></i>
                            </div>
                        </div>
                        <h2 class="title fw-7 text-anime-style-1">{{$propertypackage->package_name}}</h2>
                        <p class="text text-1">{!!$propertypackage->description!!}</p>
                        <div class="blog-bot">
                            {{-- <ul class="tags-list">
                                <li><a href="#">bread</a></li>
                                <li><a href="#">fruits</a></li>
                                <li><a href="#">healthy</a></li>
                            </ul> --}}
                            <div class="share">
                                <div class="icon">
                                    <i class="fa-solid fa-share-nodes"></i>
                                </div>
                                <p class="fw-5 font-worksans mr-23">
                                    Share:
                                </p>
                                <ul class="social-list style-2">
                                    <li class="item">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('properties.details', $propertypackage->slug)) }}"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="icon-facebook"></i>
                                        </a>
                                    </li>
                                    <li class="item">
                                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('properties.details', $propertypackage->slug)) }}&text={{ urlencode($propertypackage->title) }}"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="icon-twitter"></i>
                                        </a>
                                    </li>
                                    <li class="item">
                                        <a href="https://web.skype.com/share?url={{ urlencode(route('properties.details', $propertypackage->slug)) }}&text={{ urlencode($propertypackage->title) }}"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="fa-brands fa-skype"></i>
                                        </a>
                                    </li>
                                    <li class="item">
                                        <a href="https://t.me/share/url?url={{ urlencode(route('properties.details', $propertypackage->slug)) }}&text={{ urlencode($propertypackage->title) }}"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="fa-brands fa-telegram"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="tf-sidebar">
                        @if(!empty($otherPackages) && $otherPackages->isNotEmpty())
                        <div class="sidebar-item sb-category">
                            <h5 class="sb-title">
                                Other packages in {{$propertypackage->property->property_name}}
                            </h5>
                            <div class="sb-content">
                                <ul class="category-list">
                                    @foreach($otherPackages as $package)
                                    <li class="item">
                                        <a href="{{ route('properties.details', $propertypackage->slug) }}">
                                            {{ $package->package_name }}
                                        </a>
                                    </li>
                                    @endforeach

                                </ul>
                            </div>
                        </div>
                        @endif
                        <div class="sidebar-item sb-latest-new">
                            <h5 class="sb-title">
                                Other properties
                            </h5>
                            <div class="sb-content">
                                <ul class="latest-list">
                                    @foreach ($properties as $property)
                                    <li class="item img-hover">
                                        @if ($property->image)
                                        <div class="image hover-item">
                                            <img src="{{ asset('storage/' . $property->image) }}" alt="">
                                        </div>
                                        @endif
                                        <div class="content">
                                            <p class="date">{{$property->property_name}}</p>
                                            <a class="name-post "
                                                href="#">{{$property->location}}</a>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="sidebar-item  ">

                            <button type="submit" class="tf-btn m-auto  btn-buy-now" style="  padding: 10px 10px 10px 30px;
  border-radius: 6px;">
                                <span class="text-style">Order Now</span>
                                <span class="icon"><i class="bx bx-cart"></i></span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.Main-content -->
@endsection
