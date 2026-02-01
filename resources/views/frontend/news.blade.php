@extends('layouts.frontend-2')
@section('title','News')
@section('content')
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
         <span class="hero-sub-title">See Our Latest</span>
         <h1 class="page-header__title">News &amp; Articles</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Grow Up News</li>
         </ol>
      </nav>
   </div>
</section>

@if(!empty($allnews) && $allnews->isNotEmpty())
<section class="blog fc-blog">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-xl-6">
            <div class="section-six-wrapper text-center" data-aos="fade-up" data-aos-duration="5000">
               <h6 class="sub-title-main"><i class="fa-solid fa-user-graduate"></i>News & Blog</h6>
               <h2 class="title-animation mb-5">Latest News & Blog</h2>
            </div>
         </div>
      </div>

      <div class="row">
         @foreach($allnews as $news)
            @php
               $img = $news->image ? asset('storage/'.$news->image) : asset('frontend/assets/images/blog.webp');
               $dateObj = \Carbon\Carbon::parse($news->date ?? $news->created_at);
               $month = strtoupper($dateObj->format('M'));
               $dayYear = $dateObj->format('d / y');
               $author = $news->author ?: 'Admin';
               $href = $news->description ? route('news.details', $news->slug) : ($news->news_url ?? '#');
               $target = $news->description ? '' : 'target="_blank" rel="noopener"';
            @endphp

            <div class="col-12 col-lg-6 col-xl-4">
               <div class="blog__single-wrapper" data-aos="fade-up" data-aos-duration="5000">
                  <div class="blog__single van-tilt">
                     <div class="blog__single-thumb">
                        <a href="{{ $href }}" {!! $target !!}>
                           <img src="{{ $img }}" alt="{{ $news->title }}">
                        </a>
                        <div class="tag">
                           <span>{{ $month }}</span>
                           <span>{{ $dayYear }}</span>
                        </div>
                     </div>
                     <div class="blog__single-inner">
                        <div class="blog__single-content">
                           <div class="blog__single-meta mb-0">
                              <p><i class="icon-user"></i>{{ $author }}</p>
                           </div>
                           <h6 class="blog-title">
                              <a href="{{ $href }}" {!! $target !!}>
                                 {{ \Illuminate\Support\Str::words($news->title, 14, ' ...') }}
                              </a>
                           </h6>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         @endforeach
      </div>
   </div>
</section>
@else
<section class="blog fc-blog">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-xl-6">
            <div class="section-six-wrapper text-center" data-aos="fade-up" data-aos-duration="5000">
               <h6 class="sub-title-main"><i class="fa-solid fa-user-graduate"></i>News & Blog</h6>
               <h2 class="title-animation mb-5">Latest News & Blog</h2>
               <p class="mt-2">No news found.</p>
            </div>
         </div>
      </div>
   </div>
</section>
@endif
