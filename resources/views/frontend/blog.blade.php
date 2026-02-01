@extends('layouts.frontend-2')
@section('title','Blog')
@section('content')

<!-- Hero (Blog) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $aboutImage = $allCoverImages
            ->where('name', 'blog')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($aboutImage && $aboutImage->cover_image)
         <img src="{{ asset('storage/' . $aboutImage->cover_image) }}" alt="Grow Up Blogs">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Grow Up Blogs">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Outstanding Projects We Have Implemented</span>
         <h1 class="page-header__title">Blog</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Grow Up Blogs</li>
         </ol>
      </nav>
   </div>
</section>

 @if(!empty($blogs) && $blogs->isNotEmpty())
<section class="blog-six-area">
   <div class="container">
      <div class="section-six-wrapper text-center" data-aos="fade-up" data-aos-duration="5000">
         <h6 class="sub-title-main"><i class="fa-solid fa-user-graduate"></i>News & Blog</h6>
         <h2 class="title-animation mb-5">Latest from <span>ROSA Properties</span></h2>
      </div>
      <div class="row">
         @foreach($blogs as $blog)
            @php
               $img    = $blog->image ? asset('storage/'.$blog->image) : asset('frontend/assets/images/blog.webp');
               $date   = \Carbon\Carbon::parse($blog->date ?? $blog->created_at)->format('F d, Y');
               $author = $blog->author ?: 'Admin';
            @endphp
            <div class="col-xl-4 col-lg-6 col-md-6">
               <div class="blog-six-wrapper" data-aos="fade-up" data-aos-duration="1000">
                  <div class="blog-six-thumb">
                     <a href="{{ route('blog.details', $blog->slug) }}">
                        <img src="{{ $img }}" alt="{{ $blog->title }}">
                     </a>
                  </div>
                  <div class="blog__single-inner">
                     <div class="blog__single-meta mb-0">
                        <p><i class="icon-user"></i> By {{ $author }}</p>
                        <p><i class="fa-solid fa-calendar-days"></i> {{ $date }}</p>
                     </div>
                     <div class="blog__single-content mb-0">
                        <h5 class="mb-2">
                           <a href="{{ route('blog.details', $blog->slug) }}">
                              {{ \Illuminate\Support\Str::words($blog->title, 12, ' ...') }}
                           </a>
                        </h5>
                     </div>
                  </div>
               </div>
            </div>
         @endforeach
      </div>
   </div>
</section>
@else
<section class="blog-six-area">
   <div class="container">
      <div class="section-six-wrapper text-center" data-aos="fade-up" data-aos-duration="5000">
         <h6 class="sub-title-main"><i class="fa-solid fa-user-graduate"></i>News & Blog</h6>
         <h2 class="title-animation mb-5">Latest from <span>ROSA Properties</span></h2>
         <p class="mt-2">No blog posts found.</p>
      </div>
   </div>
</section>
@endif

