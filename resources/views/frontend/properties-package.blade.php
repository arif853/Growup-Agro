@extends('layouts.frontend-2')
@section('title','Package')
@section('content')
<!-- Hero (All Packages of Property) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $propCover = ($allCoverImages ?? collect())
            ->where('name', 'properties')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($propCover && $propCover->cover_image)
         <img src="{{ asset('storage/' . $propCover->cover_image) }}" alt="{{ $property->property_name }} packages">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="{{ $property->property_name }} packages">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Outstanding Properties We Have Implemented</span>
         <h1 class="page-header__title">All Packages of {{ $property->property_name }}</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Grow Up Properties</li>
         </ol>
      </nav>
   </div>
</section>


 <!-- Our Properties -->
<div class="s-blog-post has-img-item">
    <div class="tf-container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading-section has-text text-center">
                    <div class="img-item">
                        <p class="sub-title">
                            <i class='bx bxs-leaf'></i>GrowUp Agrotech
                        </p>
                    </div>
                    <p class="title text-anime-style-2">
                        Our Properties
                    </p>
                </div>
            </div>
            <div class="col-lg-12">
                    <ul class=" portfolio-wrap grid-isotope-3">
                        <li class="grid-sizer"></li>
                        @foreach ($propertypackages as $propertypackage)
                            <li class="item cox {{$propertypackage->property_id}}">
                                <div class="box-portfolio ">
                                    <div class="image">
                                        <img src="{{ asset('storage/' . $propertypackage->image) }}"
                                            data-src="{{ asset('storage/' . $propertypackage->image) }}" alt=""
                                            class=" lazyload transition">
                                    </div>
                                    <div class="content">
                                        <p class="sub font-farmhouse text-upper">{{$propertypackage->property->property_name}}</p>
                                        <a href="{{ route('properties.details', $propertypackage->slug) }}"
                                            class="title fs-23 font-worksans fw-6 hover-text-secondary">{{$propertypackage->package_name}}</a>
                                    </div>
                                </div>
                            </li>
                        @endforeach

                    </ul>
            </div>
        </div>
    </div>
</div>
<!-- Our Properties -->
@endsection

