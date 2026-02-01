@extends('layouts.frontend-2')
@section('title','Blog Details')
@section('content')
<!-- Hero (Blog List) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $aboutImage = $allCoverImages
            ->where('name', 'blog')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($aboutImage && $aboutImage->cover_image)
         <img src="{{ asset('storage/' . $aboutImage->cover_image) }}" alt="Blogs">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Blogs">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Our Most Popular Blogs</span>
         <h1 class="page-header__title">Blogs</h1>
      </div>

      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Blog</li>
         </ol>
      </nav>
   </div>
</section>

<!-- Main-content -->
<!-- ==== blog details section (dynamic) ==== -->
<section class="blog-main cm-details">
  <div class="container">
    <div class="row gutter-60">
      <div class="col-12 col-xl-8">
        <div class="cm-details__content">
          {{-- Poster / Feature image --}}
          <div class="cm-details__poster" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
            @php
              $cover = $blog->image ? asset('storage/'.$blog->image) : asset('frontend/assets/images/blog.webp');
              $date  = \Carbon\Carbon::parse($blog->date ?? $blog->created_at)->format('d M Y');
            @endphp
            <img src="{{ $cover }}" alt="{{ $blog->title }}">
          </div>

          {{-- Meta --}}
          <div class="cm-details-meta">
            <p class="mb-0">
              <i class="fa-solid fa-calendar-days"></i>{{ $date }}
            </p>
            @if(optional($blog->blogCategory)->name)
              <p class="mb-0">
                <i class="fa-solid fa-tag"></i>{{ $blog->blogCategory->name }}
              </p>
            @endif
            @if($blog->author)
              <p class="mb-0">
                <i class="fa-solid fa-user"></i>By {{ $blog->author }}
              </p>
            @endif
          </div>

          {{-- Title + Body --}}
          <div class="cm-group">
            <h3 class="title-animation">{{ $blog->title }}</h3>
            <div class="cm-details__body">
              {!! $blog->description !!}
            </div>

            {{-- Tags (optional) --}}
            @if (!empty($blog->tags))
              @php $tags = array_map('trim', explode(',', $blog->tags)); @endphp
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
            <div class="cm-sidebar-widget" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
              <div class="intro">
                <h5>Recent Posts</h5>
              </div>

              <div class="cm-sidebar-post">
                @foreach($allblogs as $allblog)
                  @php
                    $thumb = $allblog->image ? asset('storage/'.$allblog->image) : asset('frontend/assets/images/blog.webp');
                    $pdate = \Carbon\Carbon::parse($allblog->date ?? $allblog->created_at)->format('F d, Y');
                  @endphp
                  <div class="single-item">
                    <div class="thumb">
                      <a href="{{ route('blog.details', $allblog->slug) }}">
                        <img src="{{ $thumb }}" alt="{{ $allblog->title }}">
                      </a>
                    </div>
                    <div class="content">
                      <p><i class="fa-solid fa-calendar-days"></i> <span>{{ $pdate }}</span></p>
                      <p>
                        <a href="{{ route('blog.details', $allblog->slug) }}">
                          {{ \Illuminate\Support\Str::words($allblog->title, 12, ' ...') }}
                        </a>
                      </p>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>

            {{-- (Optional) Categories block in new style --}}
            @if(!empty($categories) && count($categories))
              <div class="cm-sidebar-widget" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
                <div class="intro"><h5>Categories</h5></div>
                <ul class="list-unstyled mb-0">
                  @foreach ($categories as $category)
                    <li class="mb-2">
                      <a href="javascript:void(0)" class="d-inline-flex align-items-center">
                        <i class="fa-solid fa-angles-right me-2 fs-12"></i>
                        <span class="{{ $blog->blog_category_id == $category->id ? 'fw-semibold text-primary' : '' }}">
                          {{ $category->name }}
                        </span>
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endif

          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- ==== / blog details section end ==== -->

<!-- /.Main-content -->
@endsection
