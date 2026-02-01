@extends('layouts.frontend-2')
@section('title', 'Home')
@push('style')
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/text-editor-custom.css">
@endpush
@push('style')
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/text-editor-custom.css">
@endpush
@section('content')

    @if (Route::currentRouteName() === 'home.page')
        <!-- Modal -->
        <div class="modal fade modal-from-bottom" id="welcomePopup" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content text-center bg-transparent border-0">

                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                    <div class="modal-body">
                        <img src="{{ asset('frontend/assets/images/growuplive.png') }}" alt="Welcome Image"
                            class="img-fluid rounded" style="width: 100%;">
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (!empty($sliders) && $sliders->isNotEmpty())
        <!-- banner section start -->
        <section class="banner-two">
            <div class="banner-two__slider swiper">
                <div class="swiper-wrapper">
                    @foreach ($sliders as $slider)
                        <div class="swiper-slide">
                            <div class="banner-two__slider-single">
                                <div class="banner-two__slider-bg"
                                    data-background="{{ asset('storage/' . $slider->image) }}"></div>
                                <div class="container">
                                    <div class="text-center">
                                        @if (!empty($slider->button_text))
                                            <a href="{{ $slider->button_url }}" aria-label="cta" title="cta"
                                                class="btn--primary p-2 px-5 mt-4">
                                                {{ $slider->button_text }} <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <!-- Swiper pagination dots -->
            <div class="banner-six-slide-dot swiper-pagination"></div>
        </section>
        <!-- banner section end -->
    @endif


    @if ($counter)
        <!-- Top Counter Section Start -->
        <section class="counter-section-modern">
            <div class="container">
                <div class="row">
                    {{-- Counter 1 --}}
                    <div class="col-lg col-md-4 col-6 mb-4">
                        <div class="counter-item">
                            <div class="icon-wrapper ">
                                <i class="fa-solid fa-money-bill-wheat"></i>
                            </div>
                            <h3 class="counter-number">{{ $counter->amount_1 }}+</h3>
                            <p class="counter-title">{{ $counter->title_1 }}</p>
                        </div>
                    </div>

                    {{-- Counter 2 --}}
                    <div class="col-lg col-md-4 col-6 mb-4">
                        <div class="counter-item">
                            <div class="icon-wrapper ">
                                <i class="fa-solid fa-money-bill-transfer"></i>
                            </div>
                            <h3 class="counter-number">{{ $counter->amount_2 }}+</h3>
                            <p class="counter-title">{{ $counter->title_2 }}</p>
                        </div>
                    </div>

                    {{-- Counter 3 --}}
                    <div class="col-lg col-md-4 col-6 mb-4">
                        <div class="counter-item">
                            <div class="icon-wrapper ">
                                <i class="fa-solid fa-wheat-awn"></i>
                            </div>
                            <h3 class="counter-number">{{ $counter->amount_3 }}+</h3>
                            <p class="counter-title">{{ $counter->title_3 }}</p>
                        </div>
                    </div>

                    {{-- Counter 4: Farm Produce Sold --}}
                    <div class="col-lg col-md-6 col-6 mb-4">
                        <div class="counter-item">
                            <div class="icon-wrapper ">
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <h3 class="counter-number">100k+</h3>
                            <p class="counter-title">Farm Produce Sold (Tons)</p>
                        </div>
                    </div>

                    {{-- Counter 5: Years of Service --}}
                    <div class="col-lg col-md-6 col-12 mb-4">
                        <div class="counter-item">
                            <div class="icon-wrapper ">
                                <i class='bx bx-calendar-star'></i>
                            </div>
                            <h3 class="counter-number">6+</h3>
                            <p class="counter-title">Years of Service</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Top Counter Section End -->
    @if ($about)
        <section class="difference-two">
            <div class="container">
                <div class="row ">
                    <div class="col-12 col-lg-4 col-xxl-5 d-none d-lg-block">
                        <div class="difference-two__thumb-wrapper">
                            <div class="difference-two__thumb">
                                <div class="thumb-lg" data-aos="fade-right" >
                                    <img src="{{ asset('storage/' . $about->image) }}" alt="Image"
                                        data-src="{{ asset('storage/' . $about->image) }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-8 col-xxl-7">
                        <div class="difference-two__content">
                            <span class="sub-title-main"><i
                                    class="fa-solid fa-user-graduate"></i>{{ $about->title }}</span>
                            <h2 class="title-animation mb-3">{{ $about->sub_title }} </h2>
                            @if ($about->description)
                                <p>{!! Str::limit($about->description, 1024, '...') !!}</p>
                            @endif


                            <a href="{{ route('about-us.page') }}" aria-label="about us" title="about us"
                                class="btn--primary p-2 px-5">Know More.. <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    @endif
    <!-- Project Section-->
    {{-- PART 1: Section + tabs + grids (theme structure, dynamic data) --}}
    <section class="team ff-team difference-two">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <div class="section-eight-wrapper mb-0">
                    <h6 class="sub-title-main"><i class="bx bxs-leaf"></i> GrowUp</h6>
                    <h2 class="title-animation"><span>Grow Up</span> Projects</h2>
                </div>
                <div class="difference-two__inner cta mt-0">
                    <div class="difference-two__inner-content">
                        <div class="difference-two__tab">
                            <div class="difference-two__tab-btns border-0">
                                <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4 active"
                                    data-target="#projects-all" aria-label="all" title="all">
                                    <i class='bx bx-fullscreen bx-tada fs-15'></i> All Projects
                                </button>
                                <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4" data-target="#projects-live"
                                    aria-label="live" title="live">
                                    <i class='bx bxs-shirt bx-flashing fs-15'></i> Live Projects
                                </button>
                                <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4"
                                    data-target="#projects-upcoming" aria-label="upcoming" title="upcoming">
                                    <i class='bx bx-fullscreen bx-tada fs-15'></i> Upcoming Projects
                                </button>
                                <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4"
                                    data-target="#projects-mature" aria-label="mature" title="mature">
                                    <i class='bx bxs-devices bx-flashing fs-15'></i> Mature Projects
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @php
                use Carbon\Carbon;
                $now = Carbon::now();
                $durationThreshold = 150; // days for short/long if needed later
            @endphp

            <div class="row">
                <div class="difference-two__tab-content">

                    {{-- All Projects (show max 6 by default) --}}
                    <div class="difference-two__content-single" id="projects-all">
                        <div class="row">
                            @php $shown = 0; @endphp
                            @foreach ($allProjects as $project)
                                @php
                                    $start = $project->project_start_date
                                        ? Carbon::parse($project->project_start_date)
                                        : null;
                                    $end = $project->project_end_date
                                        ? Carbon::parse($project->project_end_date)
                                        : null;

                                    $isMature = ($end && $end->isPast()) || (int) $project->status === 0;
                                    $isUpcoming = $start && $start->isFuture() && (int) $project->status === 1;
                                    $isLive =
                                        $start &&
                                        $start->isPast() &&
                                        (!$end || $end->isFuture()) &&
                                        (int) $project->status === 1;
                                @endphp
                                @if ($shown < 6)
                                    <div class="col-lg-4 col-md-4">
                                        @include('frontend.partials.project-card', [
                                            'project' => $project,
                                            'isLive' => $isLive,
                                            'isUpcoming' => $isUpcoming,
                                            'isMature' => $isMature,
                                        ])
                                    </div>
                                    @php $shown++; @endphp
                                @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- Live Projects --}}
                    <div class="difference-two__content-single" id="projects-live">
                        <div class="row">
                            @php $shown = 0; @endphp
                            @foreach ($allProjects as $project)
                                @php
                                    $start = $project->project_start_date
                                        ? Carbon::parse($project->project_start_date)
                                        : null;
                                    $end = $project->project_end_date
                                        ? Carbon::parse($project->project_end_date)
                                        : null;
                                    $isLive =
                                        $start &&
                                        $start->isPast() &&
                                        (!$end || $end->isFuture()) &&
                                        (int) $project->status === 1;
                                @endphp
                                @if ($isLive && $shown < 6)
                                    <div class="col-lg-4 col-md-4">
                                        @include('frontend.partials.project-card', [
                                            'project' => $project,
                                            'isLive' => true,
                                            'isUpcoming' => false,
                                            'isMature' => false,
                                        ])
                                    </div>
                                    @php $shown++; @endphp
                                @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- Upcoming Projects --}}
                    <div class="difference-two__content-single" id="projects-upcoming">
                        <div class="row">
                            @php $shown = 0; @endphp
                            @foreach ($allProjects as $project)
                                @php
                                    $start = $project->project_start_date
                                        ? Carbon::parse($project->project_start_date)
                                        : null;
                                    $isUpcoming = $start && $start->isFuture() && (int) $project->status === 1;
                                @endphp
                                @if ($isUpcoming && $shown < 6)
                                    <div class="col-lg-4 col-md-4">
                                        @include('frontend.partials.project-card', [
                                            'project' => $project,
                                            'isLive' => false,
                                            'isUpcoming' => true,
                                            'isMature' => false,
                                        ])
                                    </div>
                                    @php $shown++; @endphp
                                @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- Mature Projects --}}
                    <div class="difference-two__content-single" id="projects-mature">
                        <div class="row">
                            @php $shown = 0; @endphp
                            @foreach ($allProjects as $project)
                                @php
                                    $end = $project->project_end_date
                                        ? Carbon::parse($project->project_end_date)
                                        : null;
                                    $isMature = ($end && $end->isPast()) || (int) $project->status === 0;
                                @endphp
                                @if ($isMature && $shown < 6)
                                    <div class="col-lg-4 col-md-4">
                                        @include('frontend.partials.project-card', [
                                            'project' => $project,
                                            'isLive' => false,
                                            'isUpcoming' => false,
                                            'isMature' => true,
                                        ])
                                    </div>
                                    @php $shown++; @endphp
                                @endif
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="text-center mt-2">
                        <a href="{{ route('projects.page') }}" aria-label="all projects" title="all projects"
                            class="btn--primary p-2 px-5">
                            View All Projects <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--cta section start-->
    <section class="cta-section-two">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="section__header text-center">
                        <span class="sub-title-main text-success-2">
                            <i class="fa-solid fa-shield-heart me-1"></i>Invest with Confidence
                        </span>
                        <h1 class="title-animation text-white fs-40"><span>Manage projects, sales, and finance on the
                                go</span>
                        </h1>
                        <span class="sub-title-main text-white">
                            <i class="fa-solid fa-shield-heart me-1"></i>Real-time dashboards, offline cache, instant
                            notifications, and one-tap approvals.
                        </span>
                        <!--<p class="text-white text-center fs-16 mt-1">Sustainable homes, hotel shares & commercial assets across Bangladesh</p>-->
                    </div>
                    <!-- counters -->
                    <div class="counter-four__content text-center counter-four mt-3">
                        <div class="row gutter-40 align-items-center">
                            <!-- Left: Play Store -->
                            <div class="col-12 col-xxl-6 col-md-6 col-lg-6">
                                <div class="cta-app cta-app--left">
                                    <div class="cta-app__media">
                                        <!-- IMG 1: Android phone -->
                                        <img src="{{ asset('frontend') }}/assets/images/brand/Mobile App.jpg"
                                            alt="Android App Preview" class="device-img">
                                    </div>
                                    <div class="cta-app__content text-start">
                                        <h3 class="title-animation text-white fs-20 lh-1 m-0 p-0 mb-2 text-start">Get the
                                            Android App</h3>
                                        <p class="cta-sub">Fast. Secure. Built for your daily ops.</p>
                                        <a href="#" class="store-btn store-btn--android"
                                            aria-label="Get it on Google Play">
                                            <i class="bx bxl-android"></i>
                                            <span>Get it on</span>
                                            <strong>Google Play</strong>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- Right: App Store -->
                            <div class="col-12 col-xxl-6">
                                <div class="cta-app cta-app--right">
                                    <div class="cta-app__media">
                                        <!-- IMG 3: iOS phone -->
                                        <img src="{{ asset('frontend') }}/assets/images/brand/Mobile App.jpg"
                                            alt="iOS App Preview" class="device-img">
                                    </div>
                                    <div class="cta-app__content text-start">
                                        <h3 class="title-animation text-white fs-20 lh-1 m-0 p-0 mb-2 text-start">Download
                                            for iOS</h3>
                                        <p class="cta-sub">Optimized for iPhone and iPad.</p>
                                        <a href="#" class="store-btn store-btn--ios"
                                            aria-label="Download on the App Store">
                                            <i class="bx bxl-apple"></i>
                                            <span>Download on the</span>
                                            <strong>App Store</strong>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- background -->
        <div class="cta-bg">
            <img src="{{ asset('frontend') }}/assets/images/slider-3.jpg" alt="Premium real estate in Bangladesh"
                class="parallax-image">
        </div>
    </section>
    <!-- cta section end-->

    <!-- Exclusive Properties Start -->
    <section class="team ff-team">
        <div class="container">
            <div class="section-eight-wrapper text-center mb-3">
                <h6 class="sub-title-main"><i class="bx bxs-leaf"></i> Explore by Category</h6>
                <h2 class="title-animation mb-0">Browse Our <span>Exclusive Properties</span></h2>
            </div>
            <div class="row">
                <div class="col-10 m-auto product-tab difference-two pt-0 pb-5">
                    <div class="difference-two__inner cta mt-0">
                        <div class="difference-two__inner-content">
                            <div class="difference-two__tab">
                                <div class="difference-two__tab-btns border-0">
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2 active" data-target="#all"
                                        aria-label="all" title="all">
                                        <i class='bx bx-fullscreen bx-tada fs-15'></i> All Property
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#residential"
                                        aria-label="residential" title="residential">
                                        <i class='bx bxs-group bx-flashing fs-15'></i> Residential
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#apartments"
                                        aria-label="apartments" title="apartments">
                                        <i class='bx bxs-building-house bx-flashing fs-15'></i> Commercial
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#hotel"
                                        aria-label="hotel" title="hotel">
                                        <i class='bx bxs-hotel bx-flashing fs-15'></i> Rosa HiTech City
                                    </button>

                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#royalecocity"
                                        aria-label="royalecocity" title="royalecocity">
                                        <i class='bx bxs-map bx-flashing fs-15'></i> The Royal Eco City
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#land"
                                        aria-label="land" title="land">
                                        <i class='bx bxs-map bx-flashing fs-15'></i> ROSA Health
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="difference-two__tab-content">
                        <!-- ================= All Property (mix) ================= -->
                        <div class="difference-two__content-single" id="all">
                            <div class="row">
                                <!-- Card 1 — Hotel Share -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-8.png') }}"
                                                        alt="The Cox Crown — Seaview Suite Share"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-8.png') }}"
                                                        alt="Seaview Lobby"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-8.png') }}"
                                                        alt="Rooftop Deck"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-primary me-1">The Royal Eco City</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">The Royal Agri-Eco Tourism</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Inani Beach, Cox’s Bazar</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2 — Apartment -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="The Cox Crown — Seaview Suite Share"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Seaview Lobby"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Rooftop Deck"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-primary me-1">Hotel Share</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">ROSA Business
                                                    Tower</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Inani Beach, Cox’s Bazar</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 3 — Co-ownership -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="2-Bed Premium — Uttara"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Drawing Room"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Kitchen & Dining"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-success me-1">Hi-Tech City</span><span
                                                    class="badge bg-info">Under Construction</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">ROSA Residence II</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Sector 11, Uttara</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= Residential ================= -->
                        <div class="difference-two__content-single" id="residential">
                            <div class="row">
                                <!-- Card 1 — Hotel Share -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/rosa/rosa-haque-manzil.jpeg') }}"
                                                        alt="Rosa Haque Manzil"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Seaview Lobby"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Rooftop Deck"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-primary me-1">Hotel Share</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">Rosa Haque
                                                    Manzil</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Maltinagar, Bokshibazar Mor,
                                                Bogra.</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2 — Apartment -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/rosa/rosa-zarina-tower.jpeg') }}"
                                                        alt="Rosa Zarina Tower"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Drawing Room"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Kitchen & Dining"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-success me-1">Apartment</span><span
                                                    class="badge bg-info">Under Construction</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">Rosa Zarina
                                                    Tower</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Sutrapur Eidgah Math, Bogra.
                                            </p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-ruler me-1'></i>1450-1550 Sft</li>
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>G+11 Building
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-wallet me-1'></i>Per Floor 4 Flat</li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>2 Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 3 — Co-ownership -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/rosa/rosa-rs-tower.jpeg') }}"
                                                        alt="Rosa RS Tower"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Lobby"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Rooftop"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-dark me-1">Co-ownership</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a
                                                    href="property-details.php?slug=dhanmondi-building-share">Rosa RS
                                                    Tower</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Maltinagar, Bokshibazar Mor,
                                                Bogra.</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-user-check me-1'></i>1400-1650 Sft
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar-check me-1'></i>G+11 Building
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>Per Floor 6 Flat</li>
                                                <li class="w-50"><i class='bx bx-shield-quarter me-1'></i>2 Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 4 — Co-ownership -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/rosa/rosa-nirshorgo-tower.jpeg') }}"
                                                        alt="Rosa Nirshorgo Tower"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Lobby"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Rooftop"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-dark me-1">Co-ownership</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a
                                                    href="property-details.php?slug=dhanmondi-building-share">Rosa
                                                    Nirshorgo Tower</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Singdha Abashik, Bogra.</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-user-check me-1'></i>1450-1750 Sft
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar-check me-1'></i>G+10 Building
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-gavel me-1'></i>Per Floor 6 Flat</li>
                                                <li class="w-50"><i class='bx bx-shield-quarter me-1'></i>2 Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= Commercial ================= -->
                        <div class="difference-two__content-single" id="apartments">
                            <div class="row">
                                <!-- Card 1 — Hotel Share -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="The Cox Crown — Seaview Suite Share"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Seaview Lobby"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Rooftop Deck"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-primary me-1">Hotel Share</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">ROSA Business
                                                    Tower</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Uposohor (Snigdha Abashik Main Road), Bogra.</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>Total 60,000 Sft
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>GrowUp Agro Mart, Restaurant
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building, Helipad</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>4 Star Hotel, Spa Center</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2 — Apartment -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="2-Bed Premium — Uttara"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Drawing Room"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Kitchen & Dining"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-success me-1">Apartment</span><span
                                                    class="badge bg-info">Under Construction</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">2-Bed Premium —
                                                    Uttara</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Sector 11, Uttara</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 3 — Co-ownership -->
                                {{-- <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Building Share — Dhanmondi"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Lobby"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Rooftop"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-dark me-1">Co-ownership</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a
                                                    href="property-details.php?slug=dhanmondi-building-share">Building
                                                    Share — Dhanmondi</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Lakeside, Dhanmondi</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <!-- ================= Hotel Share ================= -->
                        <div class="difference-two__content-single" id="hotel">
                            <div class="row">
                                <!-- Card 1 — Hotel Share -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="The Cox Crown — Seaview Suite Share"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Seaview Lobby"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Rooftop Deck"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-primary me-1">Hi-Tech City</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">ROSA Residence I</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i> Uposohor (Snigdha Abashik Main Road), Bogra.</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1250-1550 Sft
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Rooftop Swiming Pool
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+12 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern facilities</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2 — Apartment -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="2-Bed Premium — Uttara"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Drawing Room"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Kitchen & Dining"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-success me-1">Hi-Tech City</span><span
                                                    class="badge bg-info">Under Construction</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">ROSA Residence II</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Uposohor (Snigdha Abashik Main Road), Bogra.</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1500-2000 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Rooftop Swiming Pool
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+12 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 3 — Co-ownership -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-7.png') }}"
                                                        alt="Building Share — Dhanmondi"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-7.png') }}"
                                                        alt="Lobby"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-7.png') }}"
                                                        alt="Rooftop"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-dark me-1">Hi-Tech City</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a
                                                    href="property-details.php?slug=dhanmondi-building-share">ROSA Address Tower</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Uposohor (Snigdha Abashik Main Road), Bogra.</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>2000-3000 Sft
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Rooftop Swiming Pool
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+12 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Luxurious interior</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 4 — Co-ownership -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-7.png') }}"
                                                        alt="Building Share — Dhanmondi"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-7.png') }}"
                                                        alt="Lobby"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-7.png') }}"
                                                        alt="Rooftop"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-dark me-1">Hi-Tech City</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a
                                                    href="property-details.php?slug=dhanmondi-building-share">ROSA Business Tower</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Uposohor (Snigdha Abashik Main Road), Bogra.</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>60,000 Sft
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>GrowUp Agro Mart, Restaurant
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building, Helipad</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>4 Star Hotel, Spa Center</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= Royal Eco City ================= -->
                        <div class="difference-two__content-single" id="royalecocity">
                            <div class="row">
                                <!-- Card 1 — Hotel Share -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-8.png') }}"
                                                        alt="The Cox Crown — Seaview Suite Share"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-8.png') }}"
                                                        alt="Seaview Lobby"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-8.png') }}"
                                                        alt="Rooftop Deck"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-primary me-1">The Royal Eco City</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">The Royal Agri-Eco Tourism</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Inani Beach, Cox’s Bazar</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2 — Apartment -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-10.png') }}"
                                                        alt="2-Bed Premium — Uttara"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-10.png') }}"
                                                        alt="Drawing Room"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-10.png') }}"
                                                        alt="Kitchen & Dining"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-success me-1">The Royal Eco City</span><span
                                                    class="badge bg-info">Under Construction</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">The Royal Palace</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Sector 11, Uttara</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 3 — Co-ownership -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-9.png') }}"
                                                        alt="Building Share — Dhanmondi"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-9.png') }}"
                                                        alt="Lobby"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-9.png') }}"
                                                        alt="Rooftop"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-dark me-1">The Royal Eco City</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a
                                                    href="property-details.php?slug=dhanmondi-building-share">The Royal North Bengal Club</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Lakeside, Dhanmondi</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= Commercial ================= -->
                        <div class="difference-two__content-single" id="commercial">
                            <div class="row">
                                <!-- Card 1 — Hotel Share -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="The Cox Crown — Seaview Suite Share"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Seaview Lobby"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Rooftop Deck"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-primary me-1">Hotel Share</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">The Cox Crown —
                                                    Seaview Suite Share</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Inani Beach, Cox’s Bazar</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft Flat
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2 — Apartment -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="2-Bed Premium — Uttara"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Drawing Room"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Kitchen & Dining"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-success me-1">Apartment</span><span
                                                    class="badge bg-info">Under Construction</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">2-Bed Premium —
                                                    Uttara</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Sector 11, Uttara</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft
                                                    Flat</li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building
                                                </li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 3 — Co-ownership -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Building Share — Dhanmondi"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Lobby"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Rooftop"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-dark me-1">Co-ownership</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a
                                                    href="property-details.php?slug=dhanmondi-building-share">Building
                                                    Share — Dhanmondi</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Lakeside, Dhanmondi</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft
                                                    Flat</li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building
                                                </li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="difference-two__content-single" id="land">
                            <div class="row">
                                <!-- Card 1 — Hotel Share -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="The Cox Crown — Seaview Suite Share"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Seaview Lobby"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Rooftop Deck"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-primary me-1">Hotel Share</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">The Cox Crown —
                                                    Seaview Suite Share</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Inani Beach, Cox’s Bazar
                                            </p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft
                                                    Flat</li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building
                                                </li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2 — Apartment -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="2-Bed Premium — Uttara"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Drawing Room"></div>
                                            </a>
                                            <a href="property-details.php">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Kitchen & Dining"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-success me-1">Apartment</span><span
                                                    class="badge bg-info">Under Construction</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a href="property-details.php">2-Bed Premium —
                                                    Uttara</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Sector 11, Uttara</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft
                                                    Flat</li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building
                                                </li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 3 — Co-ownership -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="property-single-boxarea p-0">
                                        <div class="property-list-img-area position-relative owl-carousel">
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-2.png') }}"
                                                        alt="Building Share — Dhanmondi"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-1.png') }}"
                                                        alt="Lobby"></div>
                                            </a>
                                            <a href="property-details.php?slug=dhanmondi-building-share">
                                                <div class="img1 image-anime"><img
                                                        src="{{ asset('frontend/assets/images/web-banner-3.png') }}"
                                                        alt="Rooftop"></div>
                                            </a>
                                            <div class="position-absolute top-0 start-0 p-2">
                                                <span class="badge bg-dark me-1">Co-ownership</span><span
                                                    class="badge bg-warning">Ongoing</span>
                                            </div>
                                        </div>
                                        <div class="property-single-content">
                                            <h4 class="title-animation"><a
                                                    href="property-details.php?slug=dhanmondi-building-share">Building
                                                    Share — Dhanmondi</a></h4>
                                            <p class="m-0"><i class='bx bxs-map me-1'></i>Lakeside, Dhanmondi</p>
                                        </div>
                                        <div class="property-details">
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>1150-1400 Sft
                                                    Flat</li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>Per floor 5 flat
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>G+9 Building
                                                </li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>Modern Lift</li>
                                            </ul>
                                        </div>
                                        <div
                                            class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-4">
                                            <a href="property-details.php" class="btn--primary p-1 w-60 me-2"><i
                                                    class='bx bx-show fs-15 me-1'></i>View Property Details</a>
                                            <a href="#" class="action-btn-success p-3 h-30px w-40 rounded-3"
                                                title="Edit" data-id="84">
                                                <i class='bx bxl-whatsapp fs-15 me-1'></i> Message</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.difference-two__tab-content -->
                </div>
            </div>
            <!-- View All -->
            <div class="row">
                <div class="col-12">
                    <div class=" text-center mt-2">
                        <a href="all-property.php" aria-label="all properties" title="all properties"
                            class="btn--primary p-2 px-5">
                            View All Property<i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Exclusive Properties end -->

    <!-- certification at glance start -->
    <section class="cert-section position-relative">
        <div class="container px-3 px-md-5">
            <!-- Heading -->
            <div class="row">
                <div class="col-12">
                    <div class="text-center mb-3">
                        <p class="sub-title-main text-success-2">
                            <i class="bx bxs-leaf"></i> <span>GrowUp Agro</span>
                        </p>
                        <h2 class="title-animation text-white fs-40">Certification at a Glance</h2>
                    </div>
                </div>
            </div>

            <!-- Cards -->
            <div class="row g-3 g-md-4 align-items-stretch">
                <!-- Corporation 1 -->
                <div class="col-12 col-md-6">
                    <div class="glass-card h-100">
                        <div class="card-head text-center mb-3">
                            <h4 class="fw-semibold text-success m-0">GrowUp Agrotech Limited</h4>
                        </div>

                        <ul class="kv">
                            <li><span><i class="bx bx-calendar"></i>Established in</span><strong>2003</strong></li>
                            <li><span><i class="bx bx-id-card"></i>Certificate of
                                    Incorporation</span><strong>C-195903</strong></li>
                            <li><span><i class="bx bx-buildings"></i>Dhaka Chamber of Commerce &
                                    Industry</span><strong>ECNGRO202507001532</strong></li>
                            <li><span><i class="bx bx-shield-quarter"></i>BIDA</span><strong>L-202508060017189-H</strong>
                            </li>
                            <li><span><i class="bx bx-file"></i>Trade License</span><strong>TRAD/DNCC/006823</strong></li>
                        </ul>

                        <div class="chips">
                            <span class="chip chip--success">Community Partner</span>
                            <span class="chip chip--success">Sustainability Supporter</span>
                            <span class="chip chip--success">Innovation Driven</span>
                            <span class="chip chip--success">Trusted Organization</span>
                        </div>
                    </div>
                </div>

                <!-- Corporation 2 -->
                <div class="col-12 col-md-6">
                    <div class="glass-card h-100">
                        <div class="card-head text-center mb-3">
                            <h4 class="fw-semibold text-success m-0">Rural Organisations for Social Affairs</h4>
                        </div>

                        <ul class="kv">
                            <li><span><i class="bx bx-calendar"></i>Established in</span><strong>1992</strong></li>
                            <li><span><i class="bx bx-id-card"></i>Reg No</span><strong>DSS NAT-152</strong></li>
                            <li><span><i class="bx bx-badge-check"></i>MRA No</span><strong>017330010400726</strong></li>
                            <li><span><i class="bx bx-file"></i>NGO Bureau No</span><strong>1091</strong></li>
                        </ul>

                        <div class="mt-2 mb-2 text-success fw-semibold d-flex align-items-center gap-2">
                            <i class="bx bx-coin-stack fs-5"></i>
                            <span>Received financial support from PKSF</span>
                        </div>

                        <div class="chips">
                            <span class="chip chip--success">Community Focused</span>
                            <span class="chip chip--success">Positive Impact</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative blobs -->
        <span class="cert-blob cert-blob--1"></span>
        <span class="cert-blob cert-blob--2"></span>
    </section>
    <!-- certification at glance finish -->

    <!-- Perallax -->
    @if ($advertisment)
        <section class="s-break-page style-2">
            <div class="content">
                <h1 class="font-farmhouse text-center text-anime-style-1">

                    @php
                        $advertise = explode(' ', $advertisment->title);
                    @endphp
                    {{ implode(' ', array_slice($advertise, 0, 6)) }}<br>
                    {{ implode(' ', array_slice($advertise, 6, 6)) }}<br>
                    {{ implode(' ', array_slice($advertise, 12, 8)) }}
                </h1>
            </div>
        </section>
    @endif
    <!--Perallax -->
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
                <div class="row">
                    <div class="col-12">
                        <div class=" text-center mt-5">
                            <a href="{{ route('ngo-activities.page') }}" aria-label="all ngo activities" title="all ngo activities"
                                class="btn--primary p-2 px-5">
                                View All NGO Activities<i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- NGO Activities Section End -->

    <!-- Testimonial section start -->
    @if (!empty($testimonials) && $testimonials->isNotEmpty())
        <section class="testimonial-six-area">
            <div class="container">
                <div class="row align-items-center testimonial-six-frist-row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="row justify-content-center">
                            <div class="col-xl-12">
                                <div class="testimonial-six-slide position-relative">
                                    <!-- Swiper container -->
                                    <div class="testimonial-six-active swiper">
                                        <div class="swiper-wrapper">
                                            @foreach ($testimonials as $testimonial)
                                                <div class="swiper-slide">
                                                    <div class="testimonial-six-wrapper">
                                                        <div class="testimonial-six-top">
                                                            <div class="testimonial-six-top-content">
                                                                <h6>{{ $testimonial->title }}</h6>
                                                                <div class="testimonial-six-review">
                                                                    <i class="icon-star"></i><i class="icon-star"></i><i
                                                                        class="icon-star"></i><i
                                                                        class="icon-star"></i><i class="icon-star"></i>
                                                                </div>
                                                            </div>
                                                            <p class="testimonial-six-paragraph">{!! $testimonial->description !!}
                                                            </p>
                                                        </div>
                                                        <div class="testimonial-six-bottom">
                                                            <div class="testimonial-six-author">
                                                                @if ($testimonial->image)
                                                                    <div class="testimonial-six-author-img">
                                                                        <img src="{{ asset('storage/' . $testimonial->image) }}"
                                                                            alt="Client portrait">
                                                                    </div>
                                                                @endif
                                                                <div class="testimonial-six-author-content">
                                                                    <h6>{{ $testimonial->customer_name }}</h6>
                                                                    <p>
                                                                        @if ($testimonial->customer_designation)
                                                                            {{ $testimonial->customer_designation }}
                                                                        @endif
                                                                        @if ($testimonial->customer_organization)
                                                                            , {{ $testimonial->customer_organization }}
                                                                        @endif
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            @if (asset('frontend/assets/images/testimonial/testimonial-six-quate.png'))
                                                                <div class="testimonial-six-author-quate">
                                                                    <span><img
                                                                            src="{{ asset('frontend') }}/assets/images/testimonial/testimonial-six-quate.png"
                                                                            alt="quote"></span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <!-- Swiper pagination dots -->
                                    {{-- <div class="testimonial-six-dot swiper-pagination"></div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Right column intro -->
                    <div class="col-xl-6 col-lg-6">
                        <div class="testimonial-six-right">
                            <div class="section-six-wrapper mb-4">
                                <h6 class="sub-title-main">Testimonials</h6>
                                <h2 class="title-animation">Clients Are Happy With Our Service</h2>
                                <p class="section-six-paragraph">
                                    From Apartments & Flats to Building Share and Hotel Share investments, ROSA Properties
                                    delivers
                                    clear documentation, milestone-based payments, audited reporting, and on-time handover.
                                    Our investor portal keeps progress, payouts, and documents in one place.
                                </p>
                            </div>
                            <div class="testimonial-six-wrap">
                                <div class="testimonial-six-member">
                                    <img src="{{ asset('frontend') }}/assets/images/testimonial/testimonial-six-member.png"
                                        alt="Happy clients">
                                </div>
                                <div class="testimonial-six-rating">
                                    <h6>4.9/5 Rating</h6>
                                    <p>Based on post-handover surveys & portal reviews.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom trust line -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="testimonial-six-down-content text-center">
                            <h3 class="testimonial-six-down-title">
                                <span><img
                                        src="{{ asset('frontend') }}/assets/images/testimonial/testimonial-six-logo.png"
                                        alt="ROSA mark"></span>
                                Trusted by 2,000+ Homeowners & Investors
                            </h3>
                            <div class="partner__slider swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="brand-six-wrapper position-relative">
                                            <span class="brand-six-active-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                            <span class="brand-six-hover-media"><img src="assets/images/logo (3).png"
                                                    class="h-45px" alt="thumb"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    @endif


    <!-- Section blog post -->
    @if (!empty($blogs) && $blogs->isNotEmpty())
        <section class="blog-six-area">
            <div class="container">
                <div class="section-six-wrapper text-center">
                    <h6 class="sub-title-main"><i class="fa-solid fa-user-graduate"></i>News & Blog</h6>
                    <h2 class="title-animation mb-5">Latest from <span>ROSA Properties</span></h2>
                </div>
                <div class="row">
                    @foreach ($blogs as $blog)
                        @php
                            $img = $blog->image
                                ? asset('storage/' . $blog->image)
                                : asset('frontend/assets/images/blog.webp');
                            $date = \Carbon\Carbon::parse($blog->date ?? $blog->created_at)->format('F d, Y');
                            $author = $blog->author ?: 'Admin';
                        @endphp
                        <div class="col-xl-4 col-lg-6 col-md-6">
                            <div class="blog-six-wrapper mb-4">
                                <div class="blog-six-thumb">
                                    <a href="{{ route('blog.details', $blog->slug) }}"><img
                                            src="{{ $img }}" alt="thumb"></a>
                                </div>
                                <div class="blog__single-inner">
                                    <div class="blog__single-meta d-flex align-items-center justify-content-between mb-0">
                                        <p class="fs-13 fw-400"><i class="icon-user"></i> By {{ $author }}</p>
                                        <p class="fs-13 fw-400"><i class="fa-solid fa-calendar-days"></i>
                                            {{ $date }}</p>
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
    @endif

    <!-- Section blog post -->

    <!-- Section faq -->
    @if (!empty($faqs) && $faqs->isNotEmpty())
        <!-- Faq area Start -->
        <section class="faq-eight-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="faq-eight-wrapper">
                            <div class="accordion" id="general_faqaccordion">
                                @foreach ($faqs as $faq)
                                    @php
                                        $i = $loop->iteration;
                                        $isFirst = $loop->first;
                                    @endphp
                                    <div class="accordion-item faq-eight-accordion-item">
                                        <h2 class="accordion-header" id="order_{{ $i }}">
                                            <button
                                                class="accordion-button faq-eight-accordion-button {{ $isFirst ? '' : 'collapsed' }}"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#order__collapse_{{ $i }}"
                                                aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                                aria-controls="order__collapse_{{ $i }}">
                                                {{ $i }}. {{ $faq->question }}
                                            </button>
                                        </h2>
                                        <div id="order__collapse_{{ $i }}"
                                            class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}"
                                            aria-labelledby="order_{{ $i }}"
                                            data-bs-parent="#general_faqaccordion">
                                            <div class="accordion-body faq-eight-accordion-body">
                                                <p>{{ $faq->answer }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-10">
                        <div class="faq-eight-right">
                            <div class="section-eight-wrapper mb-0">
                                <h6 class="sub-title-main">Question & Answer</h6>
                                <h2 class="title-animation">Frequently Asked
                                    Questions
                                </h2>
                                <p class="section-eight-paragraph mb-2">
                                    Find quick answers to the most common questions. Still need help? Reach out and our team
                                    will assist you.
                                </p>
                                <div class="about-eight-button event-eight-btn d-inline-block mt-3 mb-4">
                                    <a href="{{ route('contact-us.page') }}" class="btn--primary">Contact with Us <i
                                            class="bx bx-right-arrow-alt"></i></a>
                                </div>
                                <div class="about-eight-team">
                                    <span><img src="assets/images/about-eight-member.png" alt="member"></span>
                                    <p>A team of highly <br> experienced support reps</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Faq area end -->
    @endif

    <!-- Section faq -->
    <!-- Section news post -->
    @if (!empty($allnews) && $allnews->isNotEmpty())
        <section class="blog fc-blog">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="section-six-wrapper text-center">
                            <h6 class="sub-title-main"><i class="fa-solid fa-user-graduate"></i>News & Blog</h6>
                            <h2 class="title-animation mb-5">Latest News & Blog</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($allnews as $news)
                        @php
                            $img = $news->image
                                ? asset('storage/' . $news->image)
                                : asset('frontend/assets/images/blog.webp');
                            $dateObj = \Carbon\Carbon::parse($news->date ?? $news->created_at);
                            $month = strtoupper($dateObj->format('M'));
                            $dayYear = $dateObj->format('d / y');
                            $author = $news->author ?: 'Admin';
                            $detailsHref = $news->description
                                ? route('news.details', $news->slug)
                                : $news->news_url ?? '#';
                            $target = $news->description ? '' : 'target="_blank"';
                        @endphp
                        <div class="col-12 col-lg-6 col-xl-4">
                            <div class="blog__single-wrapper">
                                <div class="blog__single van-tilt">
                                    <div class="blog__single-thumb">
                                        <a href="{{ $detailsHref }}" {!! $target !!}>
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
                                                <a href="{{ $detailsHref }}" {!! $target !!}>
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
    @endif

    <!-- Section blog post -->
    <!-- Section product post -->
    @if (!empty($products) && $products->isNotEmpty())
        <section class="team ff-team difference-two">
            <div class="container-fluid">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="section-eight-wrapper mb-0">
                        <h6 class="sub-title-main"><i class="fa-solid fa-building"></i> Explore by Category</h6>
                        <h2 class="title-animation">Browse Our <span>Featured Products</span></h2>
                    </div>
                    <div class="difference-two__inner cta mt-0">
                        <div class="difference-two__inner-content">
                            <div class="difference-two__tab">
                                <div class="difference-two__tab-btns border-0">
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4 active"
                                        data-target="#shop-all" aria-label="all" title="all">
                                        <i class='bx bx-fullscreen bx-tada fs-15'></i> New Arrivals
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4"
                                        data-target="#shop-trending" aria-label="trending" title="trending">
                                        <i class='bx bxs-shirt bx-flashing fs-15'></i> Trending
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4"
                                        data-target="#shop-top" aria-label="top" title="top">
                                        <i class='bx bxs-devices bx-flashing fs-15'></i> Top Selling
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="difference-two__tab-content">
                        {{-- TAB: New Arrivals = all products, newest first --}}
                        <div class="difference-two__content-single" id="shop-all">
                            <div class="row">
                                @php $shown = 0; @endphp
                                @foreach ($products->sortByDesc('created_at') as $product)
                                    @php
                                        $imgs = $product->images ?? collect();
                                        $firstImg = $imgs->first()->image ?? null;
                                        $imgUrl = $firstImg
                                            ? asset('storage/' . $firstImg)
                                            : asset('frontend/assets/images/default.jpg');
                                        $category =
                                            $product->productCategory->category_name ??
                                            ($product->category->category_name ?? 'Uncategorized');
                                        $price = $product->selling_price ?? ($product->price ?? null);
                                        $regular = $product->regular_price ?? null;
                                        $inStock = isset($product->stock) ? intval($product->stock) > 0 : true;
                                        $isNew =
                                            isset($product->created_at) &&
                                            \Carbon\Carbon::parse($product->created_at)->gt(
                                                \Carbon\Carbon::now()->subDays(30),
                                            );
                                        $onSale = $regular && $price && $price < $regular;
                                        $gallery = $imgs->take(3)->pluck('image')->all();
                                    @endphp
                                    @if ($shown < 8)
                                        <div class="col-lg-3 col-md-4">
                                            <div class="property-single-boxarea p-0">
                                                <div class="property-list-img-area position-relative owl-carousel">
                                                    @if (count($gallery))
                                                        @foreach ($gallery as $g)
                                                            <a href="{{ route('product.details', $product->slug) }}">
                                                                <div class="img1 image-anime">
                                                                    <img src="{{ asset('storage/' . $g) }}"
                                                                        alt="{{ $product->product_name }}">
                                                                </div>
                                                            </a>
                                                        @endforeach
                                                    @else
                                                        <a href="{{ route('product.details', $product->slug) }}">
                                                            <div class="img1 image-anime"><img
                                                                    src="{{ $imgUrl }}"
                                                                    alt="{{ $product->product_name }}"></div>
                                                        </a>
                                                    @endif
                                                    <div class="position-absolute top-0 start-0 p-2">
                                                        @if ($isNew)
                                                            <span class="badge bg-primary me-1">New</span>
                                                        @endif
                                                        @if ($onSale)
                                                            <span class="badge bg-warning">On Sale</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="property-single-content">
                                                    <h4 class="title-animation">
                                                        <a
                                                            href="{{ route('product.details', $product->slug) }}">{{ $product->product_name }}</a>
                                                    </h4>
                                                    <p class="m-0"><i class='bx bxs-tag me-1'></i>Category:
                                                        {{ $category }}</p>
                                                </div>

                                                <div class="property-details">
                                                    <ul class="d-flex align-items-center">
                                                        <li class="w-50 mb-0">
                                                            <i class='bx bx-coin-stack me-1'></i>
                                                            @if ($price)
                                                                ৳ {{ number_format($price, 0) }}
                                                                @if ($onSale)
                                                                    <del class="ms-1 small">৳
                                                                        {{ number_format($regular, 0) }}</del>
                                                                @endif
                                                            @else
                                                                Contact
                                                            @endif
                                                        </li>
                                                        <li class="w-50 mb-0">
                                                            <i
                                                                class='bx bx-package me-1'></i>{{ $inStock ? 'In Stock' : 'Out of Stock' }}
                                                        </li>
                                                    </ul>
                                                </div>

                                                <div
                                                    class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-center">
                                                    <a href="{{ route('product.details', $product->slug) }}"
                                                        class="action-btn-success p-3 h-30px w-auto rounded-3">
                                                        <i class="bx bx-show fs-15 me-1"></i>View
                                                    </a>
                                                    <a href="#" title="Add to Wishlist"
                                                        data-id="{{ $product->id }}"
                                                        class="action-btn-danger p-3 ms-2 h-30px w-30px rounded-5">
                                                        <i class="bx bxs-heart fs-20"></i>
                                                    </a>
                                                    <a href="#" title="Add to Cart"
                                                        data-id="{{ $product->id }}"
                                                        class="action-btn-success p-3 ms-2 h-30px w-auto rounded-3">
                                                        <i class="bx bxs-cart fs-15 me-1"></i> Add to Cart
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        @php $shown++; @endphp
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        {{-- TAB: Trending --}}
                        <div class="difference-two__content-single" id="shop-trending">
                            <div class="row">
                                @php
                                    $trending = $products
                                        ->filter(fn($p) => isset($p->is_trending) ? (int) $p->is_trending === 1 : false)
                                        ->take(8);
                                    if ($trending->isEmpty()) {
                                        $trending = $products->take(8);
                                    }
                                @endphp
                                @foreach ($trending as $product)
                                    @php
                                        $imgs = $product->images ?? collect();
                                        $firstImg = $imgs->first()->image ?? null;
                                        $imgUrl = $firstImg
                                            ? asset('storage/' . $firstImg)
                                            : asset('frontend/assets/images/default.jpg');
                                        $category =
                                            $product->productCategory->category_name ??
                                            ($product->category->category_name ?? 'Uncategorized');
                                        $price = $product->selling_price ?? ($product->price ?? null);
                                        $inStock = isset($product->stock) ? intval($product->stock) > 0 : true;
                                        $gallery = $imgs->take(2)->pluck('image')->all();
                                    @endphp
                                    <div class="col-lg-3 col-md-4">
                                        <div class="property-single-boxarea p-0">
                                            <div class="property-list-img-area position-relative owl-carousel">
                                                @if (count($gallery))
                                                    @foreach ($gallery as $g)
                                                        <a href="{{ route('product.details', $product->slug) }}">
                                                            <div class="img1 image-anime"><img
                                                                    src="{{ asset('storage/' . $g) }}"
                                                                    alt="{{ $product->product_name }}"></div>
                                                        </a>
                                                    @endforeach
                                                @else
                                                    <a href="{{ route('product.details', $product->slug) }}">
                                                        <div class="img1 image-anime"><img src="{{ $imgUrl }}"
                                                                alt="{{ $product->product_name }}"></div>
                                                    </a>
                                                @endif
                                                <div class="position-absolute top-0 start-0 p-2">
                                                    <span class="badge bg-success me-1">Trending</span>
                                                </div>
                                            </div>
                                            <div class="property-single-content">
                                                <h4 class="title-animation"><a
                                                        href="{{ route('product.details', $product->slug) }}">{{ $product->product_name }}</a>
                                                </h4>
                                                <p class="m-0"><i class='bx bxs-tag me-1'></i>Category:
                                                    {{ $category }}</p>
                                            </div>
                                            <div class="property-details">
                                                <ul class="d-flex align-items-center">
                                                    <li class="w-50 mb-0"><i class='bx bx-coin-stack me-1'></i>
                                                        @if ($price)
                                                            ৳ {{ number_format($price, 0) }}
                                                        @else
                                                            Contact
                                                        @endif
                                                    </li>
                                                    <li class="w-50 mb-0"><i
                                                            class='bx bx-package me-1'></i>{{ $inStock ? 'In Stock' : 'Out of Stock' }}
                                                    </li>
                                                </ul>
                                            </div>
                                            <div
                                                class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-center">
                                                <a href="{{ route('product.details', $product->slug) }}"
                                                    class="action-btn-success p-3 h-30px w-auto rounded-3">
                                                    <i class="bx bx-show fs-15 me-1"></i>View
                                                </a>
                                                <a href="#" title="Add to Wishlist"
                                                    data-id="{{ $product->id }}"
                                                    class="action-btn-danger p-3 ms-2 h-30px w-30px rounded-5">
                                                    <i class="bx bxs-heart fs-20"></i>
                                                </a>
                                                <a href="#" title="Add to Cart" data-id="{{ $product->id }}"
                                                    class="action-btn-success p-3 ms-2 h-30px w-auto rounded-3">
                                                    <i class="bx bxs-cart fs-15 me-1"></i> Add to Cart
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- TAB: Top Selling --}}
                        <div class="difference-two__content-single" id="shop-top">
                            <div class="row">
                                @php
                                    $top = $products
                                        ->filter(
                                            fn($p) => isset($p->is_top_selling)
                                                ? (int) $p->is_top_selling === 1
                                                : false,
                                        )
                                        ->take(8);
                                    if ($top->isEmpty()) {
                                        $top = $products->take(8);
                                    }
                                @endphp
                                @foreach ($top as $product)
                                    @php
                                        $imgs = $product->images ?? collect();
                                        $imgUrl = $imgs->first()->image
                                            ? asset('storage/' . $imgs->first()->image)
                                            : asset('frontend/assets/images/default.jpg');
                                        $category =
                                            $product->productCategory->category_name ??
                                            ($product->category->category_name ?? 'Uncategorized');
                                        $price = $product->selling_price ?? ($product->price ?? null);
                                        $inStock = isset($product->stock) ? intval($product->stock) > 0 : true;
                                    @endphp
                                    <div class="col-lg-3 col-md-4">
                                        <div class="property-single-boxarea p-0">
                                            <div class="property-list-img-area position-relative owl-carousel">
                                                <a href="{{ route('product.details', $product->slug) }}">
                                                    <div class="img1 image-anime"><img src="{{ $imgUrl }}"
                                                            alt="{{ $product->product_name }}"></div>
                                                </a>
                                                <div class="position-absolute top-0 start-0 p-2">
                                                    <span class="badge bg-info">Top</span>
                                                </div>
                                            </div>
                                            <div class="property-single-content">
                                                <h4 class="title-animation"><a
                                                        href="{{ route('product.details', $product->slug) }}">{{ $product->product_name }}</a>
                                                </h4>
                                                <p class="m-0"><i class='bx bxs-tag me-1'></i>Category:
                                                    {{ $category }}</p>
                                            </div>
                                            <div class="property-details">
                                                <ul class="d-flex align-items-center">
                                                    <li class="w-50 mb-0"><i class='bx bx-coin-stack me-1'></i>
                                                        @if ($price)
                                                            ৳ {{ number_format($price, 0) }}
                                                        @else
                                                            Contact
                                                        @endif
                                                    </li>
                                                    <li class="w-50 mb-0"><i
                                                            class='bx bx-package me-1'></i>{{ $inStock ? 'In Stock' : 'Out of Stock' }}
                                                    </li>
                                                </ul>
                                            </div>
                                            <div
                                                class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-center">
                                                <a href="{{ route('product.details', $product->slug) }}"
                                                    class="action-btn-success p-3 h-30px w-auto rounded-3">
                                                    <i class="bx bx-show fs-15 me-1"></i>View
                                                </a>
                                                <a href="#" title="Add to Wishlist"
                                                    data-id="{{ $product->id }}"
                                                    class="action-btn-danger p-3 ms-2 h-30px w-30px rounded-5">
                                                    <i class="bx bxs-heart fs-20"></i>
                                                </a>
                                                <a href="#" title="Add to Cart" data-id="{{ $product->id }}"
                                                    class="action-btn-success p-3 ms-2 h-30px w-auto rounded-3">
                                                    <i class="bx bxs-cart fs-15 me-1"></i> Add to Cart
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- keep unused sections from static to preserve structure --}}
                        <div class="difference-two__content-single" id="coownership"></div>
                        <div class="difference-two__content-single" id="apartments"></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class=" text-center mt-5">
                            <a href="{{ route('products.page') }}" aria-label="all products" title="all products"
                                class="btn--primary p-2 px-5">
                                View All Products<i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Section product post -->
    <!-- Section meet farmer -->
    <section class="s-meet-farmer has-img-item tf-pt-0">
        <div class="content-section">
            <div class="tf-container w-1290">
                <div class="row">
                    <div class="col-md-6 custom-col-100">
                        <div class="heading-section style-4 has-text style-3">
                            <div class="img-item">
                                <div class="item mr-23">
                                    <img src="{{ asset('frontend/assets') }}/images/item/rice-plant-2.png"
                                        class="tf-animate-1" alt="">
                                </div>
                                <p class="sub-title" style="color: #ffffff !important;">
                                    Meet The Farmer
                                </p>
                            </div>
                            <p class="title text-anime-style-2">
                                We Are Dedicated Farming!
                            </p>
                            <p class="text">
                                At Growup, our strength lies not only in the hands of hardworking farmers—but also in the
                                vision of our trusted investors.
                                We proudly operate on a halal investment model where transparency, ethical growth, and
                                shared prosperity are at the core.
                                Growup investors fuel the future of sustainable agriculture, empowering rural communities
                                while earning from real, impactful farming projects.

                                Together, we grow food, futures, and financial freedom.
                            </p>
                            <!--<button id="load-more" class="tf-btn btn-loadMore mt-20 scale-40">-->
                            <!--   <span class="text-style">-->
                            <!--   Load More Projects-->
                            <!--   </span>-->
                            <!--   <div class="icon">-->
                            <!--      <i class="icon-arrow_right"></i>-->
                            <!--   </div>-->
                            <!--</button>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.Section meet farmer -->
    <!-- Section contact us -->

    <section class="s-contact-us style-2">
        <div class="section-wrap">
            <div class="tf-container w-1290">
                <div class="row">
                    <div class="col-lg-6 ">
                        <div class="content-section">
                            <div class="heading-section has-text mb-50">
                                <p class="sub-title">Let's Cooperate Together</p>
                                <p class="title tf-animate-1">Contact Us Today!</p>
                                <p class="text">
                                    We will reply you within 24 hours via email, thank you for contacting
                                </p>
                            </div>
                            <form method="post" action="{{ route('contactmessage.submit') }}"
                                class="form-send-message style-2">
                                @csrf
                                <div class="cols style-2 mb-15">
                                    <fieldset>
                                        <input type="text" class="form-control" id="name" name="name"
                                            placeholder="Name*" aria-required="true" required />
                                    </fieldset>
                                    <fieldset>
                                        <input type="email" class="form-control email" id="mail"
                                            name="mail" placeholder="Email*" required />
                                    </fieldset>
                                </div>
                                <div class="cols style-2 mb-15">
                                    <fieldset>
                                        <input type="text" class="form-control" id="phone" name="phone"
                                            placeholder="Phone*" aria-required="true" required />
                                    </fieldset>
                                    <fieldset class="dropdown">
                                        <select name="support_topic" class="lt-sp-07" id="Support">
                                            <option selected disabled>You need support?</option>
                                            <option value="Technical Support">Technical Support</option>
                                            <option value="Billing Inquiry">Billing Inquiry</option>
                                            <option value="General Question">General Question</option>
                                            <option value="Feedback">Feedback</option>
                                        </select>
                                    </fieldset>
                                </div>
                                <div class="cols mb-30">
                                    <fieldset>
                                        <textarea name="message" id="message" placeholder="Message..."></textarea>
                                    </fieldset>
                                </div>
                                <div class="checkbox-item send-wrap">
                                    <label class="mb-0">
                                        <span class="text font-nunito">Agree to our terms and conditions</span>
                                        <input type="checkbox" class="checkbox-item" name="agree" checked required>
                                        <span class="btn-checkbox"></span>
                                    </label>

                                    <button type="submit" class="tf-btn">
                                        <span class="text-style">Send Message</span>
                                        <span class="icon">
                                            <i class="icon-arrow_right"></i>
                                        </span>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                    @if (!empty($contacts) && $contacts->isNotEmpty())

                        <div class="col-lg-6">
                            <div class="content-left">
                                @if ($contacts->first()->map)
                                    <div class="box-map style-2">
                                        @php
                                            $firstMapUrl = $contacts->first()->map ?? '';
                                        @endphp

                                        <div id="map" class="map mapboxgl-map">
                                            {!! $firstMapUrl !!}
                                        </div>
                                    </div>
                                @endif
                                <ul class="contact-list overflow-hidden">
                                    @foreach ($contacts as $contact)
                                        <li class="wow fadeInUp" data-wow-duration="1.4s">
                                            <div class="icon style-circle">
                                                <i class='bx bx-building-house'></i>
                                            </div>
                                            <div class="infor">
                                                <p class="title">
                                                    {{ $contact->branch }}:
                                                </p>
                                                @if ($contact->email)
                                                    <p class="text">
                                                        <i class='bx bx-mail-send'></i>
                                                        <a href="mailto:{{ $contact->email }}"
                                                            class="contact-link text-white">{{ $contact->email }}</a>
                                                    </p>
                                                @endif

                                                @if ($contact->phone)
                                                    <p class="text">
                                                        <i class='bx bxs-phone'></i>
                                                        <a href="tel:{{ $contact->phone }}"
                                                            class="contact-link text-white">{{ $contact->phone }}</a>
                                                    </p>
                                                @endif

                                                @if ($contact->address)
                                                    <p class="text">
                                                        <i class='bx bxs-map'></i>
                                                        {{ $contact->address }}
                                                    </p>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- /.Section contact us -->
@endsection
@push('style')
    <style>
        /* Custom styles for the banner to ensure it looks good */
        .banner-two__slider-single {
            position: relative;
            height: 60vh;
            /* Adjust height as needed */
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .banner-two__slider-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        /* Styling for the call-to-action button */
        .btn--primary p-2 px-5 {
            display: inline-block;
            padding: 12px 28px;
            background-color: #007bff;
            color: #fff;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
        }

        .btn--primary p-2 px-5:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .btn--primary p-2 px-5 i {
            margin-left: 8px;
        }

        /* Styling for Swiper pagination dots */
        .banner-six-slide-dot {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
        }

        .swiper-pagination-bullet {
            background: #fff;
            opacity: 0.7;
            width: 10px;
            height: 10px;
        }

        .swiper-pagination-bullet-active {
            background: #007bff;
            opacity: 1;
        }

        /* Custom styles for the testimonial slider section */
        .testimonial-six-section {
            padding: 60px 0;
            /* background-color: #f9f9f9; */
        }

        .testimonial-six-slide {
            padding-bottom: 40px;
            /* Space for pagination dots */
        }

        .testimonial-six-wrapper {
            /* background-color: #ffffff; */
            padding: 30px;
            border-radius: 12px;
            /* box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08); */
            transition: transform 0.3s ease, 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .testimonial-six-wrapper:hover {
            transform: translateY(-8px);
            /* box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12); */
        }

        .testimonial-six-top-content h6 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #333;
        }

        .testimonial-six-review {
            color: #ffc107;
            /* Gold color for stars */
            margin-bottom: 15px;
        }

        /* Using Font Awesome for the star icons */
        .icon-star::before {
            content: '\f005';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 2px;
        }

        .testimonial-six-paragraph {
            font-size: 1rem;
            line-height: 1.7;
            color: #666;
            margin-top: 0;
        }

        .testimonial-six-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .testimonial-six-author {
            display: flex;
            align-items: center;
        }

        .testimonial-six-author-img {
            margin-right: 15px;
        }

        .testimonial-six-author-img img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            /* box-shadow: 0 2px 5px rgba(0,0,0,0.1); */
        }

        .testimonial-six-author-content h6 {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
        }

        .testimonial-six-author-content p {
            margin: 0;
            font-size: 0.875rem;
            color: #777;
        }

        .testimonial-six-author-quate img {
            opacity: 0.15;
            width: 50px;
        }

        /* Styling for Swiper pagination dots */
        .testimonial-six-dot {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            text-align: center;
        }

        .testimonial-six-dot .swiper-pagination-bullet {
            background: #cccccc;
            opacity: 1;
            width: 10px;
            height: 10px;
            transition: all 0.3s ease;
        }

        .testimonial-six-dot .swiper-pagination-bullet-active {
            background: #007bff;
            width: 25px;
            border-radius: 5px;
        }
    </style>
    {{-- counter section css --}}
    <style>
        .counter-section-modern {
            padding: 40px 0;
            background-color: #f8f9fa;
        }

        .counter-item {
            text-align: center;
            padding: 1.5rem 1rem;
            /* Glass effect styles */
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            /* For Safari */
            border: 1px solid rgba(255, 255, 255, 0.2);

            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .counter-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
        }

        .icon-wrapper {
            margin: 0 auto 1.5rem;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Updated icon background for better contrast and feel */
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: var(--apece-primary);
            font-size: 1.7rem;
        }

        /* Removed individual background gradients for a more cohesive glass look */
        .icon-wrapper.bg-success,
        .icon-wrapper.bg-danger,
        .icon-wrapper.bg-info,
        .icon-wrapper.bg-warning,
        .icon-wrapper.bg-primary {
            background: rgba(255, 255, 255, 0.2);

            box-shadow: none;
        }

        .counter-number {
            font-size: 1.5rem;
            font-weight: 700;
            /* Changed text color for readability on the new background */
            /* color: #ffffff; */
            line-height: 25px;
            /* text-shadow: 0 2px 5px rgba(0,0,0,0.4); */
        }

        .counter-title {
            font-size: 1rem;
            /* Changed text color for readability */
            /* color: rgba(255, 255, 255, 0.9); */
            margin-top: 0.75rem;
            text-align: center;
        }
    </style>
    {{-- ngo activities section --}}
    <style>
        .ngo-activities-slider-section {
            padding: 80px 0;
            background-color: #f8f9fa;
        }

        .ngo-activities-swiper {
            width: 100%;
            height: 500px;
            /* Set a fixed height for the slider slides */
        }

        .activity-slide {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            /* Aligns content to the bottom */
            padding: 2rem;
            border-radius: 12px;
            overflow: hidden;
            background-size: cover;
            background-position: center;
            color: #fff;
            transition: transform 0.4s ease;
        }

        .activity-slide:hover {
            transform: scale(1.03);
        }

        /* Add a dark gradient overlay for text legibility */
        .activity-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0) 60%);
            z-index: 1;
        }

        .activity-slide-content {
            position: relative;
            z-index: 2;
            transform: translateY(20px);
            opacity: 0;
            transition: transform 0.5s ease, opacity 0.5s ease;
        }

        .swiper-slide-active .activity-slide-content {
            transform: translateY(0);
            opacity: 1;
        }

        .activity-slide-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            line-height: 30px;
        }

        .activity-slide-title a {
            color: #fff;
            text-decoration: none;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .activity-slide-description {
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            color: #fff
        }

        .activity-slide-link {
            display: inline-flex;
            align-items: center;
            background-color: #fff;
            color: #007bff;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .activity-slide-link:hover {
            background-color: #007bff;
            color: #fff;
        }

        .activity-slide-link i {
            margin-left: 8px;
        }

        /* Swiper Pagination and Navigation Styles */
        .ngo-activities-swiper .swiper-pagination-bullet {
            background-color: #fff;
            opacity: 0.7;
            width: 10px;
            height: 10px;
        }

        .ngo-activities-swiper .swiper-pagination-bullet-active {
            background-color: #007bff;
            opacity: 1;
        }
    </style>
@endpush
@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Swiper
            var bannerTwoSlider = new Swiper(".banner-two__slider", {
                slidesPerView: 1,
                spaceBetween: 0,
                speed: 1400,
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".banner-six-slide-dot",
                    clickable: true,
                },
            });

            // Set background images from data-background attribute
            var backgroundImages = document.querySelectorAll('.banner-two__slider-bg[data-background]');
            backgroundImages.forEach(function(element) {
                element.style.backgroundImage = 'url(' + element.getAttribute('data-background') + ')';
            });

            var testimonialSlider = new Swiper(".testimonial-six-active", {
                loop: true,
                speed: 1000,
                autoplay: {
                    delay: 4500,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".testimonial-six-dot",
                    clickable: true,
                },
                // Responsive breakpoints
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },
                    768: {
                        slidesPerView: 1,
                        spaceBetween: 30
                    },
                    1200: {
                        slidesPerView: 1,
                        spaceBetween: 30
                    }
                }
            });

            const swiper = new Swiper('.ngo-activities-swiper', {
                // Optional parameters
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                effect: 'coverflow',
                grabCursor: true,
                centeredSlides: true,
                slidesPerView: 'auto',
                coverflowEffect: {
                    rotate: 50,
                    stretch: 0,
                    depth: 150,
                    modifier: 1,
                    slideShadows: true,
                },

                // If we need pagination
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },

                // Responsive breakpoints
                breakpoints: {
                    // when window width is >= 320px
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 20
                    },
                    // when window width is >= 768px
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 30
                    },
                    // when window width is >= 1200px
                    1200: {
                        slidesPerView: 3,
                        spaceBetween: 30
                    }
                }
            });
        });
        // Generic tabs for 'difference-two' sections (Projects, Properties)
        var differenceTwoTabs = function() {
            $('.difference-two__tab-btn').on('click', function(e) {
                e.preventDefault();
                var $btn = $(this);
                var target = $btn.data('target');
                var $section = $btn.closest('section');
                var $contentWrap = $section.find('.difference-two__tab-content').first();

                // Activate button
                $btn.addClass('active').siblings().removeClass('active');

                // Show target pane, hide siblings
                if (target) {
                    $contentWrap.find('.difference-two__content-single').hide();
                    $section.find(target).show();
                }
            });

            // Initialize each tab group to show the active button's target
            $('.difference-two').each(function() {
                var $section = $(this).closest('section');
                var $activeBtn = $section.find('.difference-two__tab-btn.active').first();
                var target = $activeBtn.data('target');
                var $contentWrap = $section.find('.difference-two__tab-content').first();
                if ($contentWrap.length) {
                    $contentWrap.find('.difference-two__content-single').hide();
                    if (target) {
                        $section.find(target).show();
                    } else {
                        $contentWrap.find('.difference-two__content-single').first().show();
                    }
                }
            });
        };

        var portfolioFilter = function() {
            // Check if the grid and filter buttons exist
            if ($('#project-grid').length > 0 && $('.project-filters').length > 0) {

                // Initialize Isotope on your project grid
                var $grid = $('#project-grid').isotope({
                    itemSelector: '.item', // Selector for your grid items
                    layoutMode: 'fitRows' // or 'masonry', etc.
                });

                // Click handler for the filter buttons
                $('.project-filters').on('click', 'a', function(e) {

                    e.preventDefault(); // Prevent page jump

                    var filterValue = $(this).attr('data-filter');
                    $grid.isotope({
                        filter: filterValue
                    });

                    // Update the active state on the clicked button
                    $(this).closest('.item').addClass('active').siblings().removeClass('active');
                });
            }
        };

        var propertyFilter = function() {
            // Check if the grid and filter buttons exist
            if ($('#property-grid').length > 0 && $('.property-filters').length > 0) {

                // Initialize Isotope on your property grid
                var $grid = $('#property-grid').isotope({
                    itemSelector: '.item', // Selector for your grid items
                    layoutMode: 'fitRows' // or 'masonry', etc.
                });

                // Click handler for the filter buttons
                $('.property-filters').on('click', 'a', function(e) {
                    e.preventDefault(); // Prevent page jump

                    var filterValue = $(this).attr('data-filter');
                    $grid.isotope({
                        filter: filterValue
                    });

                    // Update the active state on the clicked button
                    $(this).closest('.item').addClass('active').siblings().removeClass('active');
                });
            }
        };
        var productFilter = function() {
            // Check if the grid and filter buttons exist
            if ($('#product-grid').length > 0 && $('.product-filters').length > 0) {

                // Initialize Isotope on your product grid
                var $grid = $('#product-grid').isotope({
                    itemSelector: '.item', // Selector for your grid items
                    layoutMode: 'fitRows' // or 'masonry', etc.
                });

                // Click handler for the filter buttons
                $('.product-filters').on('click', 'a', function(e) {
                    e.preventDefault(); // Prevent page jump

                    var filterValue = $(this).attr('data-filter');
                    $grid.isotope({
                        filter: filterValue
                    });

                    // Update the active state on the clicked button
                    $(this).closest('.item').addClass('active').siblings().removeClass('active');
                });
            }
        };

        $(document).ready(function() {
            differenceTwoTabs();
            portfolioFilter();
            propertyFilter();
            productFilter();
            $('.remaining-days').each(function() {
                const startDate = new Date($(this).data('start-date'));
                const opportunityDays = parseInt($(this).data('opportunity-days'));
                const today = new Date();

                // Normalize dates
                startDate.setHours(0, 0, 0, 0);
                today.setHours(0, 0, 0, 0);

                // Calculate end date (start date + opportunity days)
                const endDate = new Date(startDate);
                endDate.setDate(startDate.getDate() + opportunityDays);

                let remainingDays = 0;

                if (today < startDate) {
                    const daysUntilStart = Math.ceil((startDate - today) / (1000 * 60 * 60 * 24));
                    remainingDays = daysUntilStart + opportunityDays;
                } else if (today >= endDate) {
                    remainingDays = 0; // Investment period ended
                } else {
                    remainingDays = Math.ceil((endDate - today) / (1000 * 60 * 60 * 24));
                }

                $(this).text(remainingDays + ' days');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.odometer-target').each(function() {
                const $this = $(this);
                const target = parseInt($this.data('target'));
                const duration = 2000; // Animation duration in ms
                const startTime = Date.now();

                const animateCounter = () => {
                    const elapsed = Date.now() - startTime;
                    const progress = Math.min(elapsed / duration, 1); // 0-1
                    const currentValue = Math.floor(progress * target);

                    $this.text(currentValue); // Update display (no commas)

                    if (progress < 1) {
                        requestAnimationFrame(animateCounter);
                    } else {
                        $this.text(target); // Ensure final value is exact
                    }
                };

                animateCounter();
            });
        });
    </script>
    @if (Route::currentRouteName() === 'home.page')
        <script>
            $(document).ready(function() {
                var myModal = new bootstrap.Modal(document.getElementById('welcomePopup'));
                myModal.show();

                // Auto-close after 5 sec
                // setTimeout(function () {
                //     myModal.hide();
                // }, 5000);
            });
        </script>
    @endif
@endpush
