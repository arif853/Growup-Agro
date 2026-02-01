@extends('layouts.frontend-2')
@section('title','Terms and Conditions')
@section('content')
<style>
    /* Hero Section Styles */
    .hero {
        position: relative;
        color: #fff;
        text-align: center;
        padding: 100px 0;
        overflow: hidden;
    }

    .hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -2;
    }

    .hero-bg::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6); /* Dark overlay */
        z-index: -1;
    }

    .hero-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-page-title .page-header__title {
        font-size: 3rem;
        font-weight: 700;
    }

    .breadcrumb {
        background-color: transparent;
        justify-content: center;
    }

    .breadcrumb-item a {
        color: #f8f9fa;
    }

    .breadcrumb-item.active {
        color: #adb5bd;
    }

    /* Main Content Section Styles */
    .s-blog-post {
        padding: 80px 0;
        background: #fff;
    }

    .heading-section .sub-title {
        color: #007bff;
        font-weight: 600;
    }

    .heading-section .title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-top: 10px;
    }

    /* Styles for the main policy content */
    .policy-content-wrapper {
        max-width: 800px; /* Optimal width for readability */
        margin: 40px auto 0;
        font-family: 'Poppins', sans-serif;
        color: #333;
        line-height: 1.8 !important;
    }

    .policy-content-wrapper h1,
    .policy-content-wrapper h2,
    .policy-content-wrapper h3 {
        font-weight: 600;
        margin-top: 2rem;
        margin-bottom: 1rem;
        color: #212529;
    }

    .policy-content-wrapper h1 { font-size: 2rem; }
    .policy-content-wrapper h2 { font-size: 1.75rem; }
    .policy-content-wrapper h3 { font-size: 1.5rem; }

    .policy-content-wrapper p {
        margin-bottom: 1.5rem;
    }

    .policy-content-wrapper ul {
        list-style-type: disc;
        padding-left: 25px;
        margin-bottom: 1.5rem;
    }

    .policy-content-wrapper li {
        margin-bottom: 0.75rem;
    }

    .policy-content-wrapper a {
        color: #007bff;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .policy-content-wrapper a:hover {
        color: #0056b3;
        text-decoration: underline;
    }

    .policy-content-wrapper strong {
        font-weight: 600;
    }

    .policy-content-wrapper div{
        line-height: 30px !important;
    }
</style>
<!-- Hero (Terms & Conditions) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $termsCover = ($allCoverImages ?? collect())
            ->where('name', 'terms')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($termsCover && $termsCover->cover_image)
         <img src="{{ asset('storage/' . $termsCover->cover_image) }}" alt="Terms & Conditions">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Terms & Conditions">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">Please read our usage terms</span>
         <h1 class="page-header__title">Terms & Conditions</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Terms & Conditions</li>
         </ol>
      </nav>
   </div>
</section>

<section class="s-blog-post">
    <div class="tf-container">
        <div class="row">
            <div class="col-lg-12">
                <div class="policy-content-wrapper">
                    {!! $term->description ?? 'Terms content not available.' !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
