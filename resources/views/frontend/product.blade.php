@extends('layouts.frontend-2')
@section('title','Product')

@section('content')
<!-- Hero (Products) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $tradingCover = ($allCoverImages ?? collect())
            ->where('name', 'trading')
            ->where('status', 1)
            ->first();
      @endphp

      @if ($tradingCover && $tradingCover->cover_image)
         <img src="{{ asset('storage/' . $tradingCover->cover_image) }}" alt="Grow Up Products">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Grow Up Products">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Our Latest</span>
         <h1 class="page-header__title">Product</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Grow Up Products</li>
         </ol>
      </nav>
   </div>
</section>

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
            </div>
        </section>
    @endif
<!-- Section blog post -->
@endsection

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
