@extends('layouts.frontend-2')
@section('title','Payment Cancelled')
@section('content')
<!-- Page-title -->
<!-- Hero (News & Articles) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $newsCover = ($allCoverImages ?? collect())
            ->where('name', 'news')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($newsCover && $newsCover->cover_image)
         <img src="{{ asset('storage/' . $newsCover->cover_image) }}" alt="News & Articles">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="News & Articles">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <h1 class="page-header__title">Payment Cancelled</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Payment Cancelled</li>
         </ol>
      </nav>
   </div>
</section>
<!-- /.Page-title -->

<!-- Main-content -->
<div class="main-content p-15">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="order-confirmation-box text-center p-5">
                    <div class="icon-fail mb-4">
                        <i class="bx bx-block text-danger" style="font-size: 8rem;"></i>
                    </div>
                    <h2 class="mb-3 thank-you-title">Payment Cancelled!</h2>

                    <div class="actions mt-4">
                        <a href="{{ route('home.page') }}" class="tf-btn-nor style-1 text-light">
                            <i class="icon-doc-text"></i> Back To Home Page
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
