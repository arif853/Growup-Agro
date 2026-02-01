@extends('layouts.frontend-2')
@section('title', 'All Properties')
@section('content')
    <!-- Hero (All Properties) -->
    <section class="hero" data-aos="fade">
        <div class="hero-bg">
            @php
                $propCover = ($allCoverImages ?? collect())->where('name', 'properties')->where('status', 1)->first();
            @endphp

            @if ($propCover && $propCover->cover_image)
                <img src="{{ asset('storage/' . $propCover->cover_image) }}" alt="All Properties">
            @else
                <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="All Properties">
            @endif
        </div>

        <div class="bg-content container">
            <div class="hero-page-title">
                <span class="hero-sub-title">See Outstanding Properties We Have Implemented</span>
                <h1 class="page-header__title">All Properties</h1>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Grow Up Properties</li>
                </ol>
            </nav>
        </div>
    </section>


    <!-- Our Properties -->
    <div class="s-blog-post has-img-item mt-5">
        <div class="container">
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
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#coownership"
                                        aria-label="coownership" title="coownership">
                                        <i class='bx bxs-group bx-flashing fs-15'></i> Co-ownership
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#apartments"
                                        aria-label="apartments" title="apartments">
                                        <i class='bx bxs-building-house bx-flashing fs-15'></i> Apartments & Flats
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#hotel"
                                        aria-label="hotel" title="hotel">
                                        <i class='bx bxs-hotel bx-flashing fs-15'></i> Hotel Share
                                    </button>
                                    <button class="difference-two__tab-btn fs-15 fw-600 p-2" data-target="#land"
                                        aria-label="land" title="land">
                                        <i class='bx bxs-map bx-flashing fs-15'></i> Land/Plot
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
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>৳1,00,000 Down</li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>৳10,000 × 40</li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-trending-up me-1'></i>10–12% Yield*</li>
                                                <li class="w-50"><i class='bx bx-gift me-1'></i>3 Nights/Year</li>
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
                                                <li class="w-50"><i class='bx bx-ruler me-1'></i>900 sft</li>
                                                <li class="w-50"><i class='bx bx-coin-stack me-1'></i>From ৳7,900/sft
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-wallet me-1'></i>30% Down</li>
                                                <li class="w-50"><i class='bx bx-calendar me-1'></i>36 EMIs</li>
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
                                                <li class="w-50"><i class='bx bx-user-check me-1'></i>8 Shares = 8 Flats
                                                </li>
                                                <li class="w-50"><i class='bx bx-calendar-check me-1'></i>Tenure 30 mo
                                                </li>
                                            </ul>
                                            <ul class="d-flex align-items-center">
                                                <li class="w-50"><i class='bx bx-gavel me-1'></i>Public Lottery</li>
                                                <li class="w-50"><i class='bx bx-shield-quarter me-1'></i>Escrow
                                                    Disbursal</li>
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
                        <!-- ================= Co-ownership Housing ================= -->
                        <div class="difference-two__content-single" id="coownership">

                        </div>
                        <!-- ================= Apartments & Flats ================= -->
                        <div class="difference-two__content-single" id="apartments">

                        </div>
                        <!-- ================= Hotel Share ================= -->
                        <div class="difference-two__content-single" id="hotel">

                        </div>
                        <!-- ================= Land / Plot ================= -->
                        <div class="difference-two__content-single" id="land">

                        </div>
                        <!-- ================= Commercial ================= -->
                        <div class="difference-two__content-single" id="commercial">

                        </div>
                    </div>
                    <!-- /.difference-two__tab-content -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Properties -->
@endsection
@push('script')
    <script>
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

        propertyFilter();
    </script>
@endpush
