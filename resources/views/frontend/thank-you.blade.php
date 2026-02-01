@extends('layouts.frontend-2')
@section('title','Thank You')
@section('content')
<!-- Hero (Thank You) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $thankCover = ($allCoverImages ?? collect())
            ->where('name', 'thank_you')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($thankCover && $thankCover->cover_image)
         <img src="{{ asset('storage/' . $thankCover->cover_image) }}" alt="Thank You">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Thank You">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">We appreciate your support</span>
         <h1 class="page-header__title">Thank You!</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Thank You</li>
         </ol>
      </nav>
   </div>
</section>


<!-- Main-content -->
<div class="main-content p-15">
    <div class="tf-container w-1290">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="order-confirmation-box text-center p-5">
                    <div class="icon-success mb-4">
                        <i class="bx bx-check-circle text-success" style="font-size: 8rem;"></i>
                    </div>
                    <h2 class="mb-3 thank-you-title">Thank you!</h2>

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
