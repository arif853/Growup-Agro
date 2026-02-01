@extends('layouts.frontend-2')
@section('title','Ngo')
@section('content')
<!-- Hero (NGO Activities) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $ngoCover = ($allCoverImages ?? collect())
            ->where('name', 'ngo')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($ngoCover && $ngoCover->cover_image)
         <img src="{{ asset('storage/' . $ngoCover->cover_image) }}" alt="NGO Activities">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="NGO Activities">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Outstanding Projects We Have Implemented</span>
         <h1 class="page-header__title">NGO Activities</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">NGO Activities</li>
         </ol>
      </nav>
   </div>
</section>

    <!-- NGO Activities Section Start -->
    @if (!empty($activities) && $activities->isNotEmpty())
        <section class="blog fc-blog">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-six-wrapper text-center">
                            <h6 class="sub-title-main"><i class='bx bxs-leaf'></i>Our Initiatives</h6>
                            <h2 class="title-animation mb-5">Discover Our <span>NGO Activities</span></h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($activities as $activity)
                        @php
                            $img = $activity->image
                                ? asset('storage/' . $activity->image)
                                : asset('frontend/assets/images/blog.webp');
                            $dateObj = \Carbon\Carbon::parse($activity->date ?? $activity->created_at);
                            $month = strtoupper($dateObj->format('M'));
                            $dayYear = $dateObj->format('d / y');
                            $author = $activity->author ?: 'Admin';
                            $detailsHref = $activity->description
                                ? route('ngo-activities.details', $activity->slug)
                                : $activity->activity_url ?? '#';
                            $target = $activity->description ? '' : 'target="_blank"';
                        @endphp
                        <div class="col-12 col-lg-6 col-xl-4">
                            <div class="blog__single-wrapper">
                                <div class="blog__single van-tilt">
                                    <div class="blog__single-thumb">
                                        <a href="{{ $detailsHref }}" {!! $target !!}>
                                            <img src="{{ $img }}" alt="{{ $activity->title }}">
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
                                                <a href="{{ $detailsHref }}" {!! $target !!}>
                                                    {{ \Illuminate\Support\Str::words($activity->title, 14, ' ...') }}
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
    @endif
    <!-- NGO Activities Section End -->
@endsection
