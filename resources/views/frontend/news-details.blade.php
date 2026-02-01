@extends('layouts.frontend-2')
@section('title','News Details')

@section('content')
<!-- Hero (News) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $newsCover = ($allCoverImages ?? collect())
            ->where('name', 'news')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($newsCover && $newsCover->cover_image)
         <img src="{{ asset('storage/' . $newsCover->cover_image) }}" alt="News">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="News">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Our Latest Updates</span>
         <h1 class="page-header__title">News</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">News</li>
         </ol>
      </nav>
   </div>
</section>

<!-- Main-content -->
<!-- ==== news details section (dynamic) ==== -->
<section class="blog-main cm-details">
  <div class="container">
    <div class="row gutter-60">
      <div class="col-12 col-xl-8">
        <div class="cm-details__content">
          {{-- Poster / Feature image --}}
          <div class="cm-details__poster" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
            @php
              $cover = $news->image ? asset('storage/'.$news->image) : asset('frontend/assets/images/blog.webp');
              $date  = \Carbon\Carbon::parse($news->date ?? $news->created_at)->format('d M Y');
              $meta2 = optional($news->newsCategory)->name ?: ($news->author ? 'By '.$news->author : null);
            @endphp
            <img src="{{ $cover }}" alt="{{ $news->title }}">
          </div>

          {{-- Meta --}}
          <div class="cm-details-meta">
            <p class="mb-0"><i class="fa-solid fa-calendar-days"></i>{{ $date }}</p>
            @if($meta2)
              <p class="mb-0"><i class="fa-solid fa-tag"></i>{{ $meta2 }}</p>
            @endif
          </div>

          {{-- Title + Body --}}
          <div class="cm-group">
            <h3 class="title-animation">{{ $news->title }}</h3>
            <div class="cm-details__body">
              {!! $news->description !!}
            </div>

            {{-- Tags (optional) --}}
            @if (!empty($news->tags))
              @php $tags = array_map('trim', explode(',', $news->tags)); @endphp
              <div class="mt-3">
                @foreach($tags as $tag)
                  <span class="badge bg-light text-dark me-2 mb-2"><i class="fa-solid fa-hashtag me-1"></i>{{ $tag }}</span>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>

      {{-- Sidebar --}}
      <div class="col-12 col-xl-4">
        <div class="blog-main__sidebar">
          <div class="cm-details__sidebar">

            {{-- Categories --}}
            @if(!empty($categories) && $categories->isNotEmpty())
              <div class="cm-sidebar-widget" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="80">
                <div class="intro"><h5>Categories</h5></div>
                <ul class="list-unstyled mb-0">
                  @foreach ($categories as $category)
                    <li class="mb-2">
                      <a href="javascript:void(0)" class="d-inline-flex align-items-center">
                        <i class="fa-solid fa-angles-right me-2 fs-12"></i>
                        <span class="{{ $news->news_category_id == $category->id ? 'fw-semibold text-primary' : '' }}">
                          {{ $category->name }}
                        </span>
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- Recent / Latest News --}}
            <div class="cm-sidebar-widget" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="120">
              <div class="intro"><h5>Latest News</h5></div>
              <div class="cm-sidebar-post">
                @foreach ($allnewses as $allnews)
                  @php
                    $thumb = $allnews->image ? asset('storage/'.$allnews->image) : asset('frontend/assets/images/blog.webp');
                    $pdate = \Carbon\Carbon::parse($allnews->date ?? $allnews->created_at)->format('F d, Y');
                    $href  = $allnews->description ? route('news.details', $allnews->slug) : ($allnews->news_url ?? '#');
                    $target = $allnews->description ? '' : 'target=_blank rel=noopener';
                  @endphp
                  <div class="single-item">
                    <div class="thumb">
                      <a href="{{ $href }}" {!! $target !!}>
                        <img src="{{ $thumb }}" alt="{{ $allnews->title }}">
                      </a>
                    </div>
                    <div class="content">
                      <p><i class="fa-solid fa-calendar-days"></i> <span>{{ $pdate }}</span></p>
                      <p>
                        <a href="{{ $href }}" {!! $target !!}>
                          {{ \Illuminate\Support\Str::words($allnews->title, 12, ' ...') }}
                        </a>
                      </p>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- ==== / news details section end ==== -->

<!-- /.Main-content -->
@endsection
