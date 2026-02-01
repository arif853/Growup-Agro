@extends('layouts.frontend-2')
@section('title','Ngo Activitiy Details')
@section('content')
<style>
    .cm-group{
        line-height: 30px !important;
    }
</style>
<!-- Hero (NGO Activity Detail) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $ngoCover = ($allCoverImages ?? collect())
            ->where('name', 'ngo')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($ngoCover && $ngoCover->cover_image)
         <img src="{{ asset('storage/' . $ngoCover->cover_image) }}" alt="Activity Detail">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Activity Detail">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Outstanding Projects We Have Implemented</span>
         <h1 class="page-header__title">Activity Detail</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">NGO Activity</li>
         </ol>
      </nav>
   </div>
</section>

<!-- ==== NGO activity details (new design) ==== -->
<section class="blog-main cm-details">
  <div class="container">
    <div class="row gutter-60">

      <div class="col-12 col-xl-8">
        <div class="cm-details__content">
          @php
            $cover = $activity->image ? asset('storage/'.$activity->image) : asset('frontend/assets/images/blog.webp');
            $dateStr = !empty($activity->date)
              ? \Carbon\Carbon::parse($activity->date)->format('d M Y')
              : (\Carbon\Carbon::parse($activity->created_at ?? now())->format('d M Y'));
          @endphp

          <div class="cm-details__poster" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
            <img src="{{ $cover }}" alt="{{ $activity->title }}">
          </div>

          <div class="cm-details-meta">
            @if($dateStr)
              <p class="mb-0"><i class="fa-solid fa-calendar-days"></i>{{ $dateStr }}</p>
            @endif
            @if(!empty($activity->location))
              <p class="mb-0"><i class="fa-solid fa-location-dot"></i>{{ $activity->location }}</p>
            @endif
          </div>

          <div class="cm-group">
            <h3 class="title-animation">{{ $activity->title }}</h3>
            {!! $activity->description !!}

            @if(!empty($activity->tags))
              @php $tags = array_map('trim', explode(',', $activity->tags)); @endphp
              <ul class="tag-list mt-3">
                @foreach($tags as $tag)
                  <li class="item"><a href="#">{{ $tag }}</a></li>
                @endforeach
              </ul>
            @endif
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-4">
        <div class="blog-main__sidebar">
          <div class="cm-details__sidebar">
            <div class="cm-sidebar-widget" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
              <div class="intro"><h5>Recent Activities</h5></div>

              <div class="cm-sidebar-post">
                @foreach ($ngos as $ngo)
                  @php
                    $nImg  = $ngo->image ? asset('storage/'.$ngo->image) : asset('frontend/assets/images/blog.webp');
                    $nDate = !empty($ngo->date) ? \Carbon\Carbon::parse($ngo->date)->format('F d, Y') : null;
                  @endphp
                  <div class="single-item">
                    <div class="thumb">
                      <a href="{{ route('ngo-activities.details', $ngo->slug) }}">
                        <img src="{{ $nImg }}" alt="{{ $ngo->title }}">
                      </a>
                    </div>
                    <div class="content">
                      @if($nDate)
                        <p><i class="fa-solid fa-calendar-days"></i> <span>{{ $nDate }}</span></p>
                      @endif
                      <p>
                        <a href="{{ route('ngo-activities.details', $ngo->slug) }}">
                          {{ \Illuminate\Support\Str::words($ngo->title, 14, ' ...') }}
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
<!-- ==== / NGO activity details (new design) ==== -->

@endsection
