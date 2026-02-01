<!DOCTYPE html>
<html xml:lang="en-US" lang="en-US">

<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8" />

    <title>@yield('title') |{{ $setting->company_name }}</title>

    <meta name="robots" content="index, follow" />
    <meta name="description" content="GrowUp Agrotech">
    <meta name="author" content="GrowUp Agrotech">
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&amp;family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;family=Outfit:wght@100..900&amp;display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/bootstrap.min.css">
    <!--Icon CSS-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/main.css">
    <!-- responsive css -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/responsive.css">
    <!-- update responsive css -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/update-responsive.css">
    <!-- color themes -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/default-theme.css" id="switch-color">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/magnific-popup.css">
    <!-- want sticky header -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/sticky-header.css">
    <!-- box layout css -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/box-layout.css">
    <!-- dark mode css -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/dark-mode.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/swiper-slider.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/slick-slider.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/owlcarousel.min.css">
    <!-- rtl css -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/rtl.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/custom.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/aos.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/odometer.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/nice-select.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/slick.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/qbit-bms-style.css">

    <!-- Favicon and Touch Icons  -->
    <link rel="shortcut icon" href="{{ asset('storage/' . $setting->favicon) }}" />
    <link rel="apple-touch-icon-precomposed" href="{{ asset('storage/' . $setting->favicon) }}" />
    <style>
        html,
        body {
            overflow-x: hidden;
            width: 100%;
        }
    </style>
    <style>
        .item.has-child {
            position: relative;
        }

        .project-submenu {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            /* ✅ 3 items per row */
            gap: 10px;
            width: 830px;
            /* ✅ Fixed width */
            background: white;
            padding: 12px;
            list-style: none;
            position: absolute;
            top: 100%;
            left: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
            transition: all 0.3s ease;
            z-index: 999;
        }

        .item.has-child:hover .project-submenu {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .project-submenu li {
            white-space: nowrap;
        }

        .item .sub-nav li a {
            padding: 0.25rem 0.75rem;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
        }

        .item .sub-nav li a:hover {
            background-color: #f0f0f0;
            color: var(--Secondary) !important;
        }

        .header .header-inner .nav-list .item a {
            color: #ffffff !important;
        }

        .header-wrap2 {
            padding: 0 !important;
        }

        .header .header-inner .nav-list .item .sub-nav {
            background-color: #ECFAE5 !important;
        }

        .header .header-inner .nav-list .item .sub-nav li a {
            color: var(--Secondary) !important;
        }

        .header .header-inner .nav-list .item .sub-nav li a:hover {
            color: var(--Secondary) !important;
        }
    </style>
    @stack('style')
</head>

<body class="counter-scroll-2">
    <!-- Wrapper -->
    <div id="wrapper" class="wrapper-home-2">

        <div id="loading">
            <div id="loading-center">
                <div class="loader-container">
                    <div class="wrap-loader">
                        <div class="loader"></div>
                        <div class="icon">
                            <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Header wrap -->
        <div class="header-wrap header-wrap2 absolute">
            <!-- Top-bar -->
            <div class="tf-topbar ">
                <div class="tf-container w-1780">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="topbar-inner">
                                <div class="topbar-left">
                                    <span class="fs-14 font-nunito">Welcome to {{ $setting->company_name }}</span>
                                </div>
                                <div class="topbar-right">
                                    <ul class="contact-list">
                                        <li class="item">
                                            <a href="tel:{{ $setting->contact_no }}" class="icon">
                                                <i class="fa-solid fa-phone"></i>
                                            </a>
                                            <a href="tel:{{ $setting->contact_no }}">{{ $setting->contact_no }}</a>
                                        </li>
                                        <li class="item">
                                            <a href="mailto:{{ $setting->email }}" class="icon">
                                                <i class='bx bx-envelope'></i>
                                            </a>
                                            <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a>
                                        </li>
                                        <li class="item">
                                            <a href="#" class="icon">
                                                <i class="fa-solid fa-location-dot"></i>
                                            </a>
                                            <a href="#">{{ $setting->address }}</a>
                                        </li>
                                    </ul>
                                    @if (!auth('customer')->check())
                                        @auth('investor')
                                            <a href="{{ route('investor.project-list') }}" class="tf-btn gap-30">
                                                <span class="text-style cl-primary">Invest Now..</span>
                                                <div class="icon"><i class='bx bxs-chevron-right'></i></div>
                                            </a>
                                        @else
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#investor-login"
                                                class="tf-btn gap-30">
                                                <span class="text-style cl-primary">Invest Now..</span>
                                                <div class="icon"><i class='bx bxs-chevron-right'></i></div>
                                            </a>
                                        @endauth
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.Top-bar -->
            <!-- Header -->
            <header class="header style-2" id="header-main">
                <div class="tf-container w-1780">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="header-inner">
                                <div class="header-left">
                                    <div class="logo-site">
                                        <a href="{{ route('home.page') }}">
                                            <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo" />
                                        </a>
                                    </div>
                                </div>
                                <div class="header-right">
                                    <div class="main-nav">
                                        <ul class="nav-list">
                                            <li class="item"><a href="{{ route('home.page') }}">Home</a></li>
                                            <li class="item has-child">
                                                <a href="javascript:void(0)">About Us</a>
                                                <ul class="sub-nav">
                                                    <li class="menu-item">
                                                        <a href="{{ route('about-us.page') }}"><span>About
                                                                Us</span></a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a
                                                            href="{{ route('cretificate.page') }}"><span>Certificates</span></a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="item has-child">
                                                <a href="{{ route('projects.page') }}">Grow Up Projects</a>
                                                <ul class="sub-nav project-submenu">
                                                    <li><a href="{{ route('projects.page') }}"><span>All
                                                                Projects</span></a></li>
                                                    @foreach ($projectCategories as $category)
                                                        <li><a
                                                                href="{{ route('category.projects.page', ['id' => $category->id]) }}"><span>{{ $category->project_category_name }}</span></a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                            <li class="item has-child">
                                                <a href="{{ route('properties-package.page') }}">Properties</a>
                                                <ul class="sub-nav">
                                                    <li><a href="{{ route('properties-package.page') }}"><span>All
                                                                Properties</span></a></li>
                                                    @foreach ($properties as $property)
                                                        @if (!empty($property->slug))
                                                            <li><a
                                                                    href="{{ route('properties.category', ['slug' => $property->slug]) }}"><span>{{ $property->property_name }}</span></a>
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            </li>
                                            <li class="item has-child">
                                                <a href="{{ route('products.page') }}">Products</a>
                                                <ul class="sub-nav">
                                                    <li><a href="{{ route('products.page') }}"><span>All</span></a>
                                                    </li>
                                                    @foreach ($categories as $category)
                                                        @if (!empty($category->slug))
                                                            <li><a
                                                                    href="{{ route('products.category', ['slug' => $category->slug]) }}"><span>{{ $category->category_name }}</span></a>
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            </li>
                                            <li class="item"><a href="{{ route('ngo-activities.page') }}">NGO</a>
                                            </li>
                                            <li class="item"><a
                                                    href="{{ route('plastic-album.page') }}">Plastic</a></li>
                                            <li class="item"><a href="{{ route('news.page') }}">News</a></li>
                                            <li class="item"><a href="{{ route('blogs.page') }}">Blog</a></li>
                                            <li class="item"><a href="{{ route('contact-us.page') }}">Contact</a>
                                            </li>
                                            <li class="item has-child">
                                                @if (auth('investor')->check())
                                                    <a href="{{ route('investor.dashboard') }}">
                                                        <i
                                                            class="fa-regular fa-circle-user me-2"></i>{{ Auth::guard('investor')->user()->name }}
                                                    </a>
                                                @elseif(auth('customer')->check())
                                                    <a class="item-menu-mobile"
                                                        href="{{ route('customer-logout') }}"><i
                                                            class="fa fa-sign-out"></i> Logout </a>
                                                @else
                                                    <a href="#" class="qbit-badge-success"
                                                        data-bs-toggle="modal" data-bs-target="#investor-login">
                                                        <i class="fa-regular fa-circle-user me-2"></i>Login
                                                    </a>
                                                @endauth
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <button class="mobile-menu-toggle d-lg-none mobileMenuToggle">
                                <i class="fa-solid fa-bars"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mobile-nav-wrap">
                <div class="overlay-mobile-nav"></div>
                <div class="inner-mobile-nav overflow-y-auto">
                    <div class="top">
                        <div class="logo">
                            <a href="{{ route('home.page') }}" rel="home" class="main-logo">
                                <img id="mobile-logo_header" alt=""
                                    src="{{ asset('storage/' . $setting->logo) }}">
                            </a>
                            <div class="mobile-nav-close">
                                <i class="icon-close"></i>
                            </div>
                        </div>
                        <nav id="mobile-main-nav" class="mobile-main-nav">
                            <ul id="menu-mobile-menu" class="menu">
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="{{ route('home.page') }}">
                                        Home
                                    </a>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="javascript:void(0)">About Us
                                        <i class="icon-arrow_down"></i>
                                    </a>
                                    <ul class="sub-menu-mobile">
                                        <li class="menu-item">
                                            <a href="{{ route('about-us.page') }}"><span>About Us</span></a>
                                        </li>
                                        <li class="menu-item">
                                            <a
                                                href="{{ route('cretificate.page') }}"><span>Certificates</span></a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="javascript:void(0)">
                                        Grow Up Projects
                                        <i class="icon-arrow_down"></i>
                                    </a>
                                    <ul class="sub-menu-mobile overflow-auto" style="max-height: 300px;">

                                        <li class="menu-item">
                                            <a href="{{ route('projects.page') }}"><span>All
                                                    Projects</span></a>
                                        </li>
                                        @foreach ($projectCategories as $category)
                                            <li class="menu-item">
                                                <a
                                                    href="{{ route('category.projects.page', ['id' => $category->id]) }}"><span>{{ $category->project_category_name }}</span></a>
                                            </li>
                                        @endforeach

                                    </ul>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="javascript:void(0)">
                                        Properties
                                        <i class="icon-arrow_down"></i>
                                    </a>
                                    <ul class="sub-menu-mobile">
                                        <li class="menu-item">
                                            <a href="{{ route('properties-package.page') }}"><span>All
                                                    Properties</span></a>
                                        </li>
                                        @foreach ($properties as $property)
                                            @if (!empty($property->slug))
                                                <li class="menu-item">
                                                    <a
                                                        href="{{ route('properties.category', ['slug' => $property->slug]) }}">
                                                        <span>{{ $property->property_name }}</span>
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="javascript:void(0)">
                                        Products
                                        <i class="icon-arrow_down"></i>
                                    </a>
                                    <ul class="sub-menu-mobile overflow-auto" style="max-height: 300px;">
                                        <li class="menu-item">
                                            <a href="{{ route('products.page') }}"><span>All</span></a>
                                        </li>
                                        @foreach ($categories as $category)
                                            @if (!empty($category->slug))
                                                <li class="menu-item">
                                                    <a
                                                        href="{{ route('products.category', ['slug' => $category->slug]) }}"><span>{{ $category->category_name }}</span></a>
                                                </li>
                                            @endif
                                        @endforeach

                                    </ul>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="{{ route('ngo-activities.page') }}">NGO</a>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile"
                                        href="{{ route('plastic-album.page') }}">Plastic</a>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="{{ route('news.page') }}">News</a>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="{{ route('blogs.page') }}">Blog</a>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    <a class="item-menu-mobile" href="{{ route('contact-us.page') }}">Contact</a>
                                </li>
                                <li class="menu-item menu-item-has-children-mobile">
                                    @if (auth('investor')->check())
                                        <a class="item-menu-mobile"
                                            href="{{ route('investor.dashboard') }}">{{ Auth::guard('investor')->user()->name }}
                                        </a>
                                    @elseif(auth('customer')->check())
                                        <a class="item-menu-mobile"
                                            href="{{ route('customer-logout') }}">Logout</a>
                                    @else
                                        <a class="item-menu-mobile" data-bs-toggle="modal"
                                            data-bs-target="#investor-login">Login
                                        </a>
                                    @endauth
                            </li>
                            <li class="menu-item menu-item-has-children-mobile">
                                @if (!auth('customer')->check())
                                    @auth('investor')
                                        <a class="item-menu-mobile"
                                            href="{{ route('investor.project-list') }}">Invest
                                            Now</a>
                                    @else
                                        <a class="item-menu-mobile" href="#" data-bs-toggle="modal"
                                            data-bs-target="#investor-login">
                                            Invest Now</a>
                                    @endauth
                                @endif
                            </li>
                        </ul>
                    </nav>
                    <div class="group-icon">
                        <a class="site-nav-icon header-search" href="#canvasSearch"
                            data-bs-toggle="offcanvas">
                            <i class="icon-magnifying-glass fs-21"> </i>
                            Search
                        </a>
                        <a href="#" class="site-nav-icon wg-bag">
                            <i class="icon-basket"></i>
                            Shop
                        </a>
                    </div>
                </div>
                <div class="bottom">
                    <div class="infor-list">
                        <ul>
                            <li>
                                <h5 class="title">
                                    Address:
                                </h5>
                                <p> {{ $setting->address }} </p>
                            </li>
                            <li>
                                <h5 class="title"> Phone: </h5>
                                <a href="tel:{{ $setting->contact_no }}"> {{ $setting->contact_no }} </a>
                            </li>
                            <li>
                                <h5 class="title"> Email: </h5>
                                <a href="tel:{{ $setting->email }}"> {{ $setting->email }} </a>
                            </li>
                        </ul>
                    </div>
                    <div class="wg-social ">
                        <ul class="list">
                            <li class="item">
                                <a href="{{ $setting->facebook ?? 'javascript:void(0)' }}" target="_blank"><i
                                        class="icon-facebook1"></i></a>
                            </li>
                            <li class="item">
                                <a href="{{ $setting->twitter ?? 'javascript:void(0)' }}" target="_blank"><i
                                        class="icon-twitter"></i></a>
                            </li>
                            <li class="item">
                                <a href="{{ $setting->instagram ?? 'javascript:void(0)' }}"
                                    target="_blank"><i class="icon-instagram2"></i></a>
                            </li>
                            {{-- <li class="item">
                                        <a href="{{$setting->linkedin}}"><i class="icon-linkedin2"></i></a>
                                    </li> --}}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="fixed-header style-absolute style-2">
            <div class="tf-container w-1780 p-0">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="header-inner" style="padding-top: 14px; padding-bottom: 14px;">
                            <div class="header-left">
                                <div class="logo-site">
                                    <a href="{{ route('home.page') }}">
                                        <img src="{{ asset('storage/' . $setting->logo) }}"
                                            data-src="{{ asset('storage/' . $setting->logo) }}"
                                            alt="" class="lazyload">
                                    </a>
                                </div>
                                <div class="main-nav">
                                    <ul class="nav-list">
                                        <li class="item">
                                            <a href="{{ route('home.page') }}">Home</a>
                                        </li>
                                        <li class="item has-child">
                                            <a href="javascript:void(0)">About Us</a>
                                            <ul class="sub-nav">
                                                <li class="menu-item">
                                                    <a href="{{ route('about-us.page') }}"><span>About
                                                            Us</span></a>
                                                </li>
                                                <li class="menu-item">
                                                    <a
                                                        href="{{ route('cretificate.page') }}"><span>Certificates</span></a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="item has-child">
                                            <a href="{{ route('projects.page') }}">Grow Up Projects</a>
                                            <ul class="sub-nav project-submenu">
                                                <li>
                                                    <a href="{{ route('projects.page') }}"> <span>All Projects
                                                        </span></a>
                                                </li>
                                                @foreach ($projectCategories as $category)
                                                    <li>
                                                        <a
                                                            href="{{ route('category.projects.page', ['id' => $category->id]) }}">
                                                            <span>{{ $category->project_category_name }}</span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </li>
                                        <li class="item has-child">
                                            <a href="{{ route('properties-package.page') }}">Properties</a>
                                            <ul class="sub-nav">
                                                <li>
                                                    <a href="{{ route('properties-package.page') }}">
                                                        <span> All Properties</span>
                                                    </a>
                                                </li>
                                                @foreach ($properties as $property)
                                                    @if (!empty($property->slug))
                                                        <li>
                                                            <a
                                                                href="{{ route('properties.category', ['slug' => $property->slug]) }}">
                                                                <span>{{ $property->property_name }}</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </li>
                                        <li class="item has-child">
                                            <a href="{{ route('products.page') }}">Products</a>
                                            <ul class="sub-nav">
                                                <li><a
                                                        href="{{ route('products.page') }}"><span>All</span></a>
                                                </li>
                                                @foreach ($categories as $category)
                                                    @if (!empty($category->slug))
                                                        <li>
                                                            <a
                                                                href="{{ route('products.category', ['slug' => $category->slug]) }}">
                                                                <span>{{ $category->category_name }}</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                @endforeach

                                            </ul>

                                        </li>
                                        <li class="item has-child">
                                            <a href="{{ route('ngo-activities.page') }}">NGO</a>
                                        </li>
                                        <li class="item has-child">
                                            <a href="{{ route('plastic-album.page') }}">Plastic</a>
                                        </li>
                                        <li class="item has-child">
                                            <a href="{{ route('news.page') }}">News</a>
                                        </li>
                                        <li class="item has-child ">
                                            <a href="{{ route('blogs.page') }}">Blog</a>
                                        </li>
                                        <li class="item has-child">
                                            <a href="{{ route('contact-us.page') }}">Contact</a>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                            <div class="header-right">

                                <div class="icon-wrap d-none">
                                    <a class="icon header-search" href="#canvasSearch"
                                        data-bs-toggle="offcanvas">
                                        <i class="icon-magnifying-glass fs-21"></i>
                                    </a>
                                </div>
                                @if (!auth('customer')->check())
                                    @auth('investor')
                                        <a href="{{ route('investor.project-list') }}" class="tf-btn gap-30">
                                            <span class="text-style cl-primary">
                                                Invest Now..
                                            </span>
                                            <div class="icon">
                                                <i class='bx bxs-chevron-right'></i>
                                            </div>
                                        </a>
                                    @else
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#investor-login"
                                            class="tf-btn gap-30">
                                            <span class="text-style cl-primary">
                                                Invest Now..
                                            </span>
                                            <div class="icon">
                                                <i class='bx bxs-chevron-right'></i>
                                            </div>
                                        </a>
                                    @endauth
                                @endif
                            </div>
                            <!-- Mobile Menu Toggle Button -->
                            <button class="mobile-menu-toggle d-lg-none mobileMenuToggle">
                                <i class="fa-solid fa-bars "></i>
                            </button>
                        </div>
                        <div class="mobile-nav-wrap">
                            <div class="overlay-mobile-nav"></div>
                            <div class="inner-mobile-nav overflow-y-auto">
                                <div class="top">
                                    <div class="logo">
                                        <a href="{{ route('home.page') }}" rel="home"
                                            class="main-logo">
                                            <img id="mobile-logo_header" alt=""
                                                src="{{ asset('storage/' . $setting->logo) }}">
                                        </a>
                                        <div class="mobile-nav-close">
                                            <i class="icon-close"></i>
                                        </div>
                                    </div>
                                    <nav id="mobile-main-nav" class="mobile-main-nav">
                                        <ul id="menu-mobile-menu" class="menu">
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile" href="{{ route('home.page') }}">
                                                    Home
                                                </a>
                                            </li>
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile" href="javascript:void(0)">About
                                                    Us</a>
                                                <ul class="sub-nav">
                                                    <li class="sub-menu-mobile">
                                                        <a href="{{ route('about-us.page') }}"><span>About
                                                                Us</span></a>
                                                    </li>
                                                    <li class="sub-menu-mobile">
                                                        <a
                                                            href="{{ route('cretificate.page') }}"><span>Certificates</span></a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile" href="javascript:void(0)">
                                                    Grow Up Projects
                                                    <i class="icon-arrow_down"></i>
                                                </a>
                                                <ul class="sub-menu-mobile overflow-auto"
                                                    style="max-height: 300px;">

                                                    <li class="menu-item">
                                                        <a href="{{ route('projects.page') }}"><span>All
                                                                Projects</span></a>
                                                    </li>
                                                    @foreach ($projectCategories as $category)
                                                        <li class="menu-item">
                                                            <a
                                                                href="{{ route('category.projects.page', ['id' => $category->id]) }}"><span>{{ $category->project_category_name }}</span></a>
                                                        </li>
                                                    @endforeach

                                                </ul>
                                            </li>
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile" href="javascript:void(0)">
                                                    Properties
                                                    <i class="icon-arrow_down"></i>
                                                </a>
                                                <ul class="sub-menu-mobile">
                                                    <li class="menu-item">
                                                        <a href="{{ route('properties-package.page') }}"><span>All
                                                                Properties</span></a>
                                                    </li>
                                                    @foreach ($properties as $property)
                                                        @if (!empty($property->slug))
                                                            <li class="menu-item">
                                                                <a
                                                                    href="{{ route('properties.category', ['slug' => $property->slug]) }}">
                                                                    <span>{{ $property->property_name }}</span>
                                                                </a>
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            </li>
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile" href="javascript:void(0)">
                                                    Products
                                                    <i class="icon-arrow_down"></i>
                                                </a>
                                                <ul class="sub-menu-mobile overflow-auto"
                                                    style="max-height: 300px;">
                                                    <li class="menu-item">
                                                        <a
                                                            href="{{ route('products.page') }}"><span>All</span></a>
                                                    </li>
                                                    @foreach ($categories as $category)
                                                        @if (!empty($category->slug))
                                                            <li class="menu-item">
                                                                <a
                                                                    href="{{ route('products.category', ['slug' => $category->slug]) }}"><span>{{ $category->category_name }}</span></a>
                                                            </li>
                                                        @endif
                                                    @endforeach

                                                </ul>
                                            </li>

                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile"
                                                    href="{{ route('ngo-activities.page') }}">NGO</a>
                                            </li>
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile"
                                                    href="{{ route('plastic-album.page') }}">Plastic</a>
                                            </li>
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile"
                                                    href="{{ route('news.page') }}">News</a>
                                            </li>
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile"
                                                    href="{{ route('blogs.page') }}">Blog</a>
                                            </li>
                                            <li class="menu-item menu-item-has-children-mobile">
                                                <a class="item-menu-mobile"
                                                    href="{{ route('contact-us.page') }}">Contact</a>
                                            </li>
                                        </ul>
                                    </nav>
                                    <div class="group-icon">
                                        <a class="site-nav-icon header-search" href="#canvasSearch"
                                            data-bs-toggle="offcanvas">
                                            <i class="icon-magnifying-glass fs-21"> </i>
                                            Search
                                        </a>
                                        <a href="#" class="site-nav-icon wg-bag">
                                            <i class="icon-basket"></i>
                                            Shop
                                        </a>
                                    </div>
                                </div>
                                <div class="bottom">
                                    <div class="infor-list">
                                        <ul>
                                            <li>
                                                <h5 class="title">
                                                    Address:
                                                </h5>
                                                <p> {{ $setting->address }} </p>
                                            </li>
                                            <li>
                                                <h5 class="title"> Phone: </h5>
                                                <a href="tel:{{ $setting->contact_no }}">
                                                    {{ $setting->contact_no }} </a>
                                            </li>
                                            <li>
                                                <h5 class="title"> Email: </h5>
                                                <a href="mailto:{{ $setting->email }}">
                                                    {{ $setting->email }} </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="wg-social ">
                                        <ul class="list">
                                            <li class="item">
                                                <a href="{{ $setting->facebook ?? 'javascript:void(0)' }}"
                                                    target="_blank"><i class="icon-facebook1"></i></a>
                                            </li>
                                            <li class="item">
                                                <a href="{{ $setting->twitter ?? 'javascript:void(0)' }}"
                                                    target="_blank"><i class="icon-twitter"></i></a>
                                            </li>
                                            <li class="item">
                                                <a href="{{ $setting->instagram ?? 'javascript:void(0)' }}"
                                                    target="_blank"><i class="icon-instagram2"></i></a>
                                            </li>
                                            {{-- <li class="item">
                                                        <a href="{{$setting->linkedin}}"><i
                                                                class="icon-linkedin2"></i></a>
                                                    </li> --}}
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-item children absolute">
                <img src="{{ asset('frontend') }}/assets/images/item/page-title-top.png" alt="">
            </div>
        </div>
        @include('frontend.investor.login-modal')
    </header>
    <!-- /.Header -->
</div>
<!-- /.Header wrap-->


@yield('content')



<!-- Footer -->
<footer class="footer" id="footer-main">
    <div class="tf-container w-1290">
        <div class="row">
            <div class="col-lg-12">
                <div class="footer-top">
                    <div class="footer-left">
                        <div class="logo">
                            <a href="#">
                                <img src="{{ asset('storage/' . $setting->logo) }}" alt="" />
                            </a>
                        </div>
                    </div>
                    <div class="footer-center">
                        <p class="font-snowfall">
                            {{ $setting->slogan }}
                        </p>
                    </div>
                    <div class="footer-right">
                        <div class="wg-social">
                            <ul class="list">
                                <li class="item">
                                    <a href="{{ $setting->facebook ?? 'javascript:void(0)' }}"
                                        target="_blank"><i class="icon-facebook1"></i></a>
                                </li>
                                <li class="item">
                                    <a href="{{ $setting->twitter ?? 'javascript:void(0)' }}"
                                        target="_blank"><i class="icon-twitter"></i></a>
                                </li>
                                <li class="item">
                                    <a href="{{ $setting->instagram ?? 'javascript:void(0)' }}"
                                        target="_blank"><i class="icon-instagram2"></i></a>
                                </li>
                                {{-- <li class="item">
                                            <a href="{{$setting->linkedin}}"><i class="icon-linkedin2"></i></a>
                                        </li> --}}
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-inner">
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-3 col-md-6 custom-col-50 ">
                    <div class="footer-inner-wrap footer-col-block">
                        <h4 class="footer-title footer-title-desktop mb-23">
                            Contact Us!
                        </h4>
                        <h4 class="footer-title footer-title-mobile mb-23">
                            Contact Us!
                        </h4>
                        <ul class="contact-list tf-collapse-content">
                            <li>
                                <i class="fa-solid fa-location-dot fs-17"></i>
                                <p class="address">
                                    {{ $setting->address }}
                                </p>
                            </li>
                            <li>
                                <i class="fa-solid fa-phone"></i>
                                <a class="phone-number fs-15 text-light"
                                    href="tel:{{ $setting->contact_no }}">
                                    Call us: {{ $setting->contact_no }}
                                </a>
                            </li>
                            <li>
                                <i class="icon-package-box"></i>
                                <a class="email fs-15 text-light" href="mailto:{{ $setting->email }}">
                                    Mail: {{ $setting->email }}
                                </a>
                            </li>
                            {{-- <li>
                                        <i class="fa-solid fa-clock"></i>
                                        <p class="time-open fs-15">
                                            Mon - Sat: 8.00am - 18.00pm
                                        </p>
                                    </li> --}}
                        </ul>
                    </div>
                </div>
                @if (!empty($newses) && $newses->isNotEmpty())
                    <div class="col-lg-3 col-md-6 custom-col-50 ">
                        <div class="footer-inner-wrap footer-col-block">
                            <h4 class="footer-title footer-title-desktop mb-23">
                                News Posts
                            </h4>
                            <h4 class="footer-title footer-title-mobile mb-23">
                                News Posts
                            </h4>
                            <ul class="new-post-list tf-collapse-content">
                                @foreach ($newses as $news)
                                    <li class="item img-hover">
                                        <div class="image hover-item" style="height: 65px;">
                                            @if ($news->image)
                                                <img src="{{ asset('storage/' . $news->image) }}"
                                                    alt="" style="height: 100%; object-fit: cover;" />
                                            @else
                                                <img src="{{ asset('frontend/assets/images/demo-img.jpg') }}"
                                                    alt="" style="height: 100%; object-fit: cover;" />
                                            @endif
                                        </div>
                                        <div class="content">
                                            <a href="#"
                                                class="title-post hover-text-secondary">{{ $news->title }}</a>
                                            @if ($news->date)
                                                <p class="date-release">
                                                    {{ \Carbon\Carbon::parse($news->date)->format('d F Y') }}
                                                </p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                <div class="col-lg-3 col-md-6 custom-col-50 ">
                    <div class="footer-inner-wrap footer-col-block">
                        <h4 class="footer-title footer-title-desktop mb-28">
                            Quick Links
                        </h4>
                        <h4 class="footer-title footer-title-mobile mb-28">
                            Quick Links
                        </h4>
                        <ul class="link-list tf-collapse-content">
                            <li class="item">
                                <a href="{{ route('gallary.album.page') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                        width="14" height="16">
                                        <path
                                            d="M264.547 70.633L440.547 238.633C445.297 243.164 447.984 249.445 447.984 256.008S445.297 268.852 440.547 273.383L264.547 441.383C254.953 450.508 239.766 450.164 230.609 440.57C221.453 431.07 221.797 415.82 231.422 406.633L364.09 280.008H24C10.75 280.008 0 269.258 0 256.008S10.75 232.008 24 232.008H364.09L231.422 105.383C221.797 96.227 221.453 80.977 230.609 71.445C239.766 61.852 254.953 61.508 264.547 70.633Z">
                                        </path>
                                    </svg>
                                    Photo Album Gallary
                                </a>
                            </li>
                            <li class="item">
                                <a href="{{ route('about-us.page') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                        width="14" height="16">
                                        <path
                                            d="M264.547 70.633L440.547 238.633C445.297 243.164 447.984 249.445 447.984 256.008S445.297 268.852 440.547 273.383L264.547 441.383C254.953 450.508 239.766 450.164 230.609 440.57C221.453 431.07 221.797 415.82 231.422 406.633L364.09 280.008H24C10.75 280.008 0 269.258 0 256.008S10.75 232.008 24 232.008H364.09L231.422 105.383C221.797 96.227 221.453 80.977 230.609 71.445C239.766 61.852 254.953 61.508 264.547 70.633Z">
                                        </path>
                                    </svg>
                                    Learn About Us
                                </a>
                            </li>
                            <li class="item">
                                <a href="{{ route('projects.page') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                        width="14" height="16">
                                        <path
                                            d="M264.547 70.633L440.547 238.633C445.297 243.164 447.984 249.445 447.984 256.008S445.297 268.852 440.547 273.383L264.547 441.383C254.953 450.508 239.766 450.164 230.609 440.57C221.453 431.07 221.797 415.82 231.422 406.633L364.09 280.008H24C10.75 280.008 0 269.258 0 256.008S10.75 232.008 24 232.008H364.09L231.422 105.383C221.797 96.227 221.453 80.977 230.609 71.445C239.766 61.852 254.953 61.508 264.547 70.633Z">
                                        </path>
                                    </svg>
                                    View Recent Projects
                                </a>
                            </li>
                            <li class="item">
                                <a href="{{ route('team.page') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                        width="14" height="16">
                                        <path
                                            d="M264.547 70.633L440.547 238.633C445.297 243.164 447.984 249.445 447.984 256.008S445.297 268.852 440.547 273.383L264.547 441.383C254.953 450.508 239.766 450.164 230.609 440.57C221.453 431.07 221.797 415.82 231.422 406.633L364.09 280.008H24C10.75 280.008 0 269.258 0 256.008S10.75 232.008 24 232.008H364.09L231.422 105.383C221.797 96.227 221.453 80.977 230.609 71.445C239.766 61.852 254.953 61.508 264.547 70.633Z">
                                        </path>
                                    </svg>
                                    Meet Our Team
                                </a>
                            </li>
                            <li class="item">
                                <a href="{{ route('products.page') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                        width="14" height="16">
                                        <path
                                            d="M264.547 70.633L440.547 238.633C445.297 243.164 447.984 249.445 447.984 256.008S445.297 268.852 440.547 273.383L264.547 441.383C254.953 450.508 239.766 450.164 230.609 440.57C221.453 431.07 221.797 415.82 231.422 406.633L364.09 280.008H24C10.75 280.008 0 269.258 0 256.008S10.75 232.008 24 232.008H364.09L231.422 105.383C221.797 96.227 221.453 80.977 230.609 71.445C239.766 61.852 254.953 61.508 264.547 70.633Z">
                                        </path>
                                    </svg>
                                    Product
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 custom-col-50">
                    <div class="footer-inner-wrap">
                        {{-- <h6 class="footer-title "> </h6> --}}
                        <p style="color: #ffffff !important;">
                            Rural Organisations for Social Affairs <br>
                            Established in 1992 <br>
                            Reg No. DSS NAT-152 <br>
                            MRA No. 017330010400726 <br>
                            NGO Bureau No. - 1091 <br>
                            Received Financial support from PKSF
                        </p>
                        <div class="footer-payment-image" style="margin-top: 8px;height: 80px;width: auto;">
                            <img src="{{ asset('frontend') }}/assets/images/shurjopay_image.jpeg"
                                alt="" srcset="" style="border-radius: 5px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tf-container w-1290">
        <div class="row">
            <div class="col-lg-12">
                <div class="footer-bottom">
                    <p class="no-copy font-nunito">
                        {{ $setting->footer_text }}
                    </p>
                    <ul class="policy-list">
                        <li class="item">
                            <a href="{{ route('terms-and-conditions.index') }}">Terms and Conditions</a>
                        </li>
                        <li class="item">
                            <a href="{{ route('privacy-and-policy.index') }}">Privacy and Policy</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="img-item item-1">
        <img src="{{ asset('frontend') }}/assets/images/item/grass-2.png" alt="" />
    </div>
    <div class="img-item item-2">
        <div class="  scroll-element-3">
            <img class="wow zoomIn" src="{{ asset('frontend') }}/assets/images/item/silo.png"
                alt="" />
        </div>
    </div>
</footer>
<!-- /.Footer -->
</div>
<!-- /#Wapper -->
<!-- Open-search -->
<div class="offcanvas offcanvas-top offcanvas-search" id="canvasSearch">
<button class="btn-close-search" type="button" data-bs-dismiss="offcanvas" aria-label="Close">
    <i class="icon-close"></i>
</button>
<div class="tf-container">
    <div class="row">
        <div class="col-12">
            <div class="offcanvas-body">
                <form action="#" class="form-search-courses">
                    <div class="icon">
                        <i class="icon-keyboard"></i>
                    </div>
                    <fieldset>
                        <input class="" type="text" placeholder="Search for anything"
                            name="text" tabindex="2" value="" aria-required="true"
                            required="" />
                    </fieldset>
                    <div class="button-submit">
                        <button class="" type="submit">
                            <i class="icon-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>


<!-- /.Open-search -->
<!-- Prograss -->
<div class="progress-wrap">
<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
    <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
        style="transition: stroke-dashoffset 10ms linear; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
    </path>
</svg>
</div>
<!-- /.Prograss -->


<!-- /Javascript -->
<!-- Javascript -->
<!-- jquery -->
<script src="{{ asset('frontend') }}/assets/js/jquery-3.7.1.min.js"></script>
<!-- bootstrap five js -->
<script src="{{ asset('frontend') }}/assets/js/bootstrap.bundle.min.js"></script>
<!-- nice select js -->
<script src="{{ asset('frontend') }}/assets/js/jquery.nice-select.min.js"></script>
<!-- magnific popup js -->
<script src="{{ asset('frontend') }}/assets/js/jquery.magnific-popup.min.js"></script>
<!-- swiper slider js -->
{{-- <script src="{{ asset('frontend') }}/assets/js/swiper-bundle.min.js"></script> --}}
<!-- viewport js -->
<script src="{{ asset('frontend') }}/assets/js/viewport.jquery.js"></script>
<!-- odometer js -->
<script src="{{ asset('frontend') }}/assets/js/odometer.min.js"></script>
<!-- vanilla tilt js -->
<script src="{{ asset('frontend') }}/assets/js/vanilla-tilt.min.js"></script>
<!-- aos js -->
<script src="{{ asset('frontend') }}/assets/js/aos.js"></script>
<!-- splittext js -->
<script src="{{ asset('frontend') }}/assets/js/SplitText.min.js"></script>
<!-- scrollto js -->
<script src="{{ asset('frontend') }}/assets/js/ScrollToPlugin.min.js"></script>
<!-- scrolltrigger js -->
<script src="{{ asset('frontend') }}/assets/js/ScrollTrigger.min.js"></script>
<!-- gsap js -->
<script src="{{ asset('frontend') }}/assets/js/gsap.min.js"></script>
<!-- ==== / js dependencies end ==== -->
<!-- template settings js -->
<script src="{{ asset('frontend') }}/assets/js/template-settings.js"></script>
<!-- main js -->
<script src="{{ asset('frontend') }}/assets/js/owlcarousel.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/slick-slider.js"></script>
<script src="{{ asset('frontend') }}/assets/js/swiper-slider.js"></script>
<script src="{{ asset('frontend') }}/assets/js/main.js"></script>
<script src="{{ asset('frontend') }}/assets/js/custom.js"></script>


<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<!-- Bootstrap Notify -->
<script src="{{ asset('admin') }}/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
<script>
    $(document).ready(function() {
        $('.mobileMenuToggle').on('click', function() {
            $('.mobile-nav-wrap').addClass('active');
            $('.overlay-mobile-nav').addClass('active');
        });

        // Close mobile nav on close button or overlay click
        $('.mobile-nav-close, .overlay-mobile-nav').on('click', function() {
            $('.mobile-nav-wrap').removeClass('active');
            $('.overlay-mobile-nav').removeClass('active');
        });

        // Only close menu when clicking actual links (not dropdown toggles)
        $('.item-menu-mobile').on('click', function(e) {
            // Check if this is a dropdown parent (has sub-menu)
            if ($(this).siblings('.sub-menu-mobile').length === 0) {
                $('.mobile-nav-wrap').removeClass('active');
                $('.overlay-mobile-nav').removeClass('active');
            } else {
                // For dropdown parents, prevent default if they have href="javascript:void(0)"
                if ($(this).attr('href') === 'javascript:void(0)') {
                    e.preventDefault();
                }
            }
        });
    });
</script>


{{-- bootstrap notify --}}
<script>
    $(document).ready(function() {
        // Define notification settings with higher z-index
        var notifySettings = {
            allow_dismiss: true,
            delay: 3000,
            placement: {
                from: "top",
                align: "right"
            },
            z_index: 99999 // Set higher than modal's z-index
        };

        @if (session('success'))
            $.notify({
                    message: "<strong>{{ session('success') }}</strong>",
                    icon: 'fas fa-check-circle',
                },
                $.extend({}, notifySettings, {
                    type: "success",
                    delay: 3000
                })
            );
        @endif

        @if (session('danger'))
            $.notify({
                    message: "<strong>{{ session('danger') }}</strong>",
                    icon: 'fas fa-exclamation-circle',
                },
                $.extend({}, notifySettings, {
                    type: "danger",
                    delay: 3000
                })
            );
        @endif

        @if (session('error'))
            $.notify({
                    message: "<strong>{{ session('error') }}</strong>",
                    icon: 'fas fa-times-circle',
                },
                $.extend({}, notifySettings, {
                    type: "danger",
                    delay: 6000
                })
            );
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                $.notify({
                        message: "<strong>{{ $error }}</strong>",
                        icon: 'fas fa-exclamation-circle',
                    },
                    $.extend({}, notifySettings, {
                        type: "warning",
                        delay: 6000
                    })
                );
            @endforeach
        @endif
    });
</script>

@stack('script')
</body>

</html>
