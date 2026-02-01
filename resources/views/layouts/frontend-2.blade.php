<!DOCTYPE html>
<html xml:lang="en-US" lang="en-US">

<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8" />
    <title>@yield('title') |{{ $setting->company_name }}</title>
    {{-- @meta_tags --}}
    <meta name="robots" content="index, follow" />
    <meta name="description" content="GrowUp Agrotech">
    <meta name="author" content="GrowUp Agrotech">
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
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
    {{-- <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/swiper-slider.css"> --}}
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/slick-slider.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/owlcarousel.min.css">
    <!-- rtl css -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/rtl.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/custom.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/aos.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/odometer.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/nice-select.css">
    {{-- Removed missing slick.css; slick-slider.css already included --}}
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/qbit-bms-style.css">
    <!-- Favicon and Touch Icons  -->
    <link rel="shortcut icon" href="{{ asset('storage/' . $setting->favicon) }}" />
    <link rel="apple-touch-icon-precomposed" href="{{ asset('storage/' . $setting->favicon) }}" />
    <style>
        :root {
            --apece-primary-rgb: 4, 150, 255;
            --qbit-success: 10, 185, 100;
            --qbit-warning: 249, 193, 35;
        }

        .tab-contents {
            display: none
        }

        .tab-contents.current-tab {
            display: block
        }

        .vertical-tabs h5 {
            font-size: calc(16px + 2 * (100vw - 300px) / 1620);
            color: rgba(var(--dark), .8);
            font-weight: 500
        }

        .vertical-tabs span {
            color: rgba(var(--dark), .8)
        }

        .vertical-tabs .tab .step {
            width: 55px;
            height: 55px;
            text-align: center;
            font-size: 24px;
            border-radius: 5px;
            background-color: rgba(var(--secondary), .1);
            border: 1px solid rgba(var(--secondary), .2);
            color: rgba(var(--secondary), 1);
            padding: 10px
        }

        .vertical-tabs .tab.current-tab .step {
            background-color: rgba(var(--primary), 1);
            color: rgba(var(--white), 1)
        }

        .vertical-tabs .tab.current-tab h5 {
            color: rgba(var(--primary), 1)
        }

        .completed-contents {
            line-height: 250px;
            text-align: center
        }

        .tabs-steps {
            padding: 8px 14px;
            text-align: center;
            font-size: 22px;
            border-radius: 5px;
            background-color: rgba(var(--dark), .1);
            border: 1px dashed rgba(var(--dark), .6);
            cursor: pointer;
        }

        .tabs-step {
            display: flex;
            align-items: center;
            background-color: rgba(var(--secondary), .05);
            padding: 15px 20px;
            border-radius: var(--bs-border-radius);
        }

        .tabs-contents {
            display: none;
            background-color: rgba(var(--light), .05);
            padding: .5rem
        }

        .tabs-step {
            padding: 15px 20px
        }

        .tabs-area .tab {
            width: 33%;
        }

        .tabs-step .tab .step {
            padding: 8px 14px;
            text-align: center;
            font-size: 22px;
            border-radius: 5px;
            background-color: rgba(var(--secondary), .1);
        }

        .tab-contents.current {
            display: block;
        }

        .tabs-step .tab.current .step {
            background-color: rgba(var(--primary), 1);
            color: #fff;
        }

        .tab-icon-box {
            height: 40px;
            width: 40px;
            text-align: center;
            font-size: 22px;
            border-radius: 5px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(var(--apece-primary-rgb));
            color: #fff;
        }

        .tab-area {
            display: flex;
            align-items: center;
            background-color: rgba(var(--qbit-success), .1);
            padding: 7px;
            border-radius: var(--bs-border-radius);
        }

        .tab-box {
            width: 33%;
        }

        .vertical-tabs {
            display: flex;
            flex-direction: column;
            height: 100%;
            background-color: rgba(var(--apece-primary-rgb), 0.05);
            padding: 0px;
            border-radius: var(--bs-border-radius);
            cursor: pointer
        }

        .vertical-tabs .tab {
            padding: 7px;
            border-radius: 7px;
        }

        .vertical-tabs .tab.current-tab h5 {
            background: rgba(var(--apece-primary-rgb), 0.1);
        }

        .tab-contents-list {
            /*background-color: rgba(var(--secondary),.05);*/
            padding: 0px;
            border-radius: var(--bs-border-radius);
            height: 100%
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .qbit-btn {
            display: inline-block;
            font-weight: 400;
            line-height: 1;
            text-align: center;
            vertical-align: middle;
            cursor: pointer;
            user-select: none;
            border: 1px solid transparent;
            border-radius: 5px;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
        }

        .btn-md {
            padding: 5px 22px;
            font-size: 12px;
            line-height: 14px;
        }

        .btn-lg {
            padding: 7px 25px;
            font-size: 13px;
            line-height: 15px;
        }

        .qbit-btn-light-danger {
            background-color: rgba(var(--qbit-danger), 0.5);
            color: #640D5F;
        }

        .qbit-btn-light-danger:hover {
            background-color: rgba(var(--qbit-danger), 0.8);
            border-color: rgba(var(--qbit-danger), 0.2);
            color: #fff;
        }

        .qbit-btn-light-success {
            background-color: rgba(var(--qbit-success), 0.5);
            color: #640D5F;
        }

        .qbit-btn-light-success:hover {
            background-color: rgba(var(--qbit-success), 0.8);
            border-color: rgba(var(--qbit-success), 0.2);
            color: #fff;
        }

        .qbit-btn-light-warning {
            background-color: rgba(var(--qbit-warning), 0.5);
            color: #640D5F;
        }

        .qbit-btn-light-warning:hover {
            background-color: rgba(var(--qbit-warning), 0.8);
            border-color: rgba(var(--qbit-warning), 0.2);
            color: #fff;
        }
    </style>
    <style>
        html,
        body {
            overflow-x: hidden;
            width: 100%;
        }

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

        .tf-btn img {
            width: 35px;
            height: 35px;
            display: -webkit-box;
            display: -moz-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            align-items: center;
            justify-content: center;
            -webkit-transition: all 0.3s ease;
            -moz-transition: all 0.3s ease;
            -ms-transition: all 0.3s ease;
            -o-transition: all 0.3s ease;
            transition: all 0.3s ease;
            background-color: transparent;
            border-radius: 50%;
            position: relative;
        }
    </style>
    @stack('style')
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-70FDBBLJ10"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-70FDBBLJ10');
    </script>
</head>

<body>
    <div class="page-wrapper">
        <!-- preloader start -->
        <!--<div class="preloader">-->
        <!--   <i class="icon-donation"></i>-->
        <!--   <p>CHARIFUND</p>-->
        <!--</div>-->
        <!-- preloader end -->
        <!-- topbar start -->
        <div class="topbar topbar-six-area d-none d-lg-block overflow-hidden">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4">
                        <div class="topbar-six__wrapper d-flex justify-content-between align-items-center">
                            <!-- left -->
                            <div class="topbar__list-wrapper">
                                <ul class="topbar__list topbar-six-list">
                                    <li>
                                        <a class="fw-normal" href="mailto:{{ $setting->email }}">
                                            <i class="fa-regular fa-envelope"></i> {{ $setting->email }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="fw-normal" href="tel:{{ $setting->contact_no }}">
                                            <i class="fa-solid fa-phone"></i> {{ $setting->contact_no }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <!-- right: marquee -->
                        <div class="topbar-six-right ">
                            <div class="qb-marquee" aria-label="Latest updates">
                                <div class="qb-marquee__track">
                                    <span class="qb-text-light">GrowUp’s mission is to bridge the persistent resource and knowledge gaps in agriculture by equipping farmers and stakeholders with affordable technology, high-quality inputs, and modern expertise.</span>

                                </div>
                            </div>
                        </div>
                        <!-- /right -->
                    </div>
                </div>
            </div>
        </div>
        <!-- topbar end -->
        <!-- header start -->
        <header class="header header-tertiary header-six-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="main-header__menu-box">
                            <nav class="navbar p-0">
                                <div class="navbar-logo">
                                    <a href="index.php">
                                        <img src="{{ asset('storage/' . $setting->logo) }}" alt="Image"
                                            height="50">
                                    </a>
                                </div>
                                <div class="navbar__options">
                                    <div class="header-six-navbar-space d-flex justify-content-end">
                                        <nav class="navbar__menu d-none d-xl-block">
                                            <ul class="navbar__list">
                                                <li class="navbar__item nav-fade"><a
                                                        href="{{ url('/') }}">Home</a></li>

                                                <li class="navbar__item navbar__item--has-children nav-fade">
                                                    <a href="javascript:void(0)" aria-label="dropdown menu">About
                                                        Us</a>
                                                    <ul class="navbar__sub-menu">
                                                        <li><a href="{{ route('about-us.page') }}"><span>About
                                                                    Us</span></a></li>
                                                        <li><a
                                                                href="{{ route('cretificate.page') }}"><span>Certificates</span></a>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <li class="navbar__item navbar__item--has-children nav-fade">
                                                    <a href="{{ route('projects.page') }}"
                                                        aria-label="dropdown menu">Grow Up Projects</a>
                                                    <ul class="navbar__sub-menu project-submenu">
                                                        <li><a href="{{ route('projects.page') }}">All Projects</a>
                                                        </li>
                                                        <!-- project categories (static placeholders) -->
                                                        @foreach ($projectCategories as $category)
                                                            <li><a
                                                                    href="{{ route('category.projects.page', ['id' => $category->id]) }}">{{ $category->project_category_name }}</a>
                                                            </li>
                                                        @endforeach
                                                        <!-- /project categories -->
                                                    </ul>
                                                </li>

                                                <li class="navbar__item navbar__item--has-children nav-fade">
                                                    <a href="javascript:void(0)"
                                                        aria-label="dropdown menu">Properties</a>
                                                    <ul class="navbar__sub-menu">
                                                        <li><a href="{{ route('properties-package.page') }}">All
                                                                Properties</a></li>
                                                        <!-- properties list (static placeholders) -->
                                                        @foreach ($properties as $property)
                                                            @if (!empty($property->slug))
                                                                <li><a
                                                                        href="{{ route('properties.category', ['slug' => $property->slug]) }}">{{ $property->property_name }}</a>
                                                                </li>
                                                            @endif
                                                        @endforeach
                                                        <!-- /properties list -->
                                                    </ul>
                                                </li>

                                                <li class="navbar__item navbar__item--has-children nav-fade">
                                                    <a href="javascript:void(0)"
                                                        aria-label="dropdown menu">Products</a>
                                                    <ul class="navbar__sub-menu">
                                                        <li><a href="{{ route('products.page') }}">All</a></li>
                                                        <!-- product categories (static placeholders) -->
                                                        @foreach ($categories as $category)
                                                            @if (!empty($category->slug))
                                                                <li><a
                                                                        href="{{ route('products.category', ['slug' => $category->slug]) }}">{{ $category->category_name }}</a>
                                                                </li>
                                                                <!-- /product categories -->
                                                            @endif
                                                        @endforeach
                                                    </ul>
                                                </li>

                                                <li class="navbar__item nav-fade"><a
                                                        href="{{ route('ngo-activities.page') }}">NGO</a></li>
                                                <li class="navbar__item nav-fade"><a
                                                        href="{{ route('plastic-album.page') }}">Plastic</a></li>
                                                <li class="navbar__item nav-fade"><a
                                                        href="{{ route('news.page') }}">News</a></li>
                                                <li class="navbar__item nav-fade"><a
                                                        href="{{ route('blogs.page') }}">Blog</a></li>
                                                <li class="navbar__item nav-fade"><a
                                                        href="{{ route('contact-us.page') }}">Contact</a></li>

                                            </ul>

                                        </nav>
                                    </div>
                                    <div class="contact-btn">
                                        @if (auth('investor')->check())
                                            <a href="{{ route('investor.dashboard') }}"
                                                class="btn--primary p-2 px-5">
                                                <i
                                                    class="fa-regular fa-circle-user me-2"></i>{{ Auth::guard('investor')->user()->name }}
                                            </a>
                                        @elseif(auth('customer')->check())
                                            <a class="btn--primary p-2 px-5" href="{{ route('customer-logout') }}"><i
                                                    class="fa fa-sign-out"></i> Logout </a>
                                        @else
                                            <a href="#" class="btn--primary p-2 px-5" data-bs-toggle="modal"
                                                data-bs-target="#investor-login">
                                                <i class="fa-regular fa-circle-user me-2"></i>Login
                                            </a>
                                        @endauth
                                </div>

                                <button class="open-offcanvas-nav d-flex d-xl-none" aria-label="toggle mobile menu"
                                    title="open offcanvas menu"><span class="icon-bar top-bar"></span>
                                    <span class="icon-bar middle-bar"></span>
                                    <span class="icon-bar bottom-bar"></span>
                                </button>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        @include('frontend.investor.login-modal')
    </header>
    <!-- header end -->
    <!-- mobile menu start -->
    <div class="mobile-menu d-block d-xxl-none">
        <nav class="mobile-menu__wrapper">
            <div class="mobile-menu__header nav-fade">
                <div class="logo">
                    <a href="index.php" aria-label="home page" title="logo">
                        <img src="{{ asset('updated_frontend') }}/assets/images/logo.png" alt="Image">
                    </a>
                </div>
                <button aria-label="close mobile menu" class="close-mobile-menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="mobile-menu__list"></div>
            <div class="mobile-menu__cta nav-fade d-block d-md-none">
                <a href="donate-us.html" class="btn--primary ">Donate Now <i
                        class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="mobile-menu__social social nav-fade">
                <a href="https://www.facebook.com/" target="_blank" aria-label="share us on facebook"
                    title="facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://vimeo.com/" target="_blank" aria-label="share us on vimeo" title="vimeo">
                    <i class="fa-brands fa-vimeo-v"></i>
                </a>
                <a href="https://x.com/" target="_blank" aria-label="share us on twitter" title="twitter">
                    <i class="fa-brands fa-twitter"></i>
                </a>
                <a href="https://www.linkedin.com/" target="_blank" aria-label="share us on linkedin"
                    title="linkedin">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
            </div>
        </nav>
    </div>
    <div class="mobile-menu__backdrop"></div>
    <!-- mobile menu end -->
    <!-- search popup start -->
    <div class="search-popup">
        <button class="close-search" aria-label="close search box" title="close search box">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <form action="#" method="post">
            <div class="search-popup__group">
                <input type="text" name="search-field" id="searchField" placeholder="Search...." required>
                <button type="submit" aria-label="search products" title="search products">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
    </div>
    <!-- search popup end -->
    <!-- off canvas start -->
    <div class="off-canvas d-none d-xl-block">
        <div class="off-canvas__inner">
            <div class="off-canvas__head">
                <a href="index.php">
                    <img src="{{ asset('updated_frontend') }}/assets/images/logo.png" alt="Logo">
                </a>
                <button aria-label="close off canvas" class="off-canvas-close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="offcanvas__search">
                <form action="#">
                    <input type="text" placeholder="What are you searching for?" required>
                    <button type="submit">
                        <i class="icon-search"></i>
                    </button>
                </form>
            </div>
            <div class="off-canvas__contact">
                <h5>Contact Info</h5>
                <div class="single">
                    <span>
                        <i class="fa-solid fa-phone-volume"></i>
                    </span>
                    <a href="tel:{{ $setting->contact_no }}">{{ $setting->contact_no }}</a>
                </div>
                <div class="single">
                    <span>
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a>
                </div>
                <div class="single">
                    <span>
                        <i class="fa-solid fa-location-dot"></i>
                    </span>
                    <a target="_blank" href="">
                        {{ $setting->address }}
                    </a>
                </div>
            </div>
            <div class="social">
                <a href="https://www.facebook.com/" target="_blank" aria-label="share us on facebook"
                    title="facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://vimeo.com/" target="_blank" aria-label="share us on vimeo" title="vimeo">
                    <i class="fa-brands fa-vimeo-v"></i>
                </a>
                <a href="https://x.com/" target="_blank" aria-label="share us on twitter" title="twitter">
                    <i class="fa-brands fa-twitter"></i>
                </a>
                <a href="https://www.linkedin.com/" target="_blank" aria-label="share us on linkedin"
                    title="linkedin">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="off-canvas-backdrop"></div>
    <!-- off canvas end -->
    <!-- sidebar cart start -->
    <div class="sidebar-cart">
        <div class="der">
            <button class="close-cart">
                <span class="close-icon">X</span>
            </button>
            <h2>
                Shopping Bag
                <span class="count">2</span>
            </h2>
            <div class="cart-items">
                <div class="cart-item-single">
                    <div class="cart-item-thumb">
                        <a href="service-details.html">
                            <img src="{{ asset('updated_frontend') }}/assets/images/cart.jpg" alt="Image">
                        </a>
                    </div>
                    <div class="cart-item-content">
                        <h6 class="h6 title-anim">
                            <a href="service-details.html">Product One</a>
                        </h6>
                        <p class="price">
                            $
                            <span class="item-price">34.99</span>
                        </p>
                        <div class="measure">
                            <button aria-label="decrease item" class="quantity-decrease">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            <span class="item-quantity">0</span>
                            <button aria-label="add item" class="quantity-increase">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <button aria-label="delete item" class="delete-item">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
                <div class="cart-item-single">
                    <div class="cart-item-thumb">
                        <a href="service-details.html">
                            <img src="{{ asset('updated_frontend') }}/assets/images/cart.jpg" alt="Image">
                        </a>
                    </div>
                    <div class="cart-item-content">
                        <h6 class="h6 title-anim">
                            <a href="service-details.html">Product Two</a>
                        </h6>
                        <p class="price">
                            $
                            <span class="item-price">34.99</span>
                        </p>
                        <div class="measure">
                            <button aria-label="decrease item" class="quantity-decrease">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            <span class="item-quantity">0</span>
                            <button aria-label="add item" class="quantity-increase">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <button aria-label="delete item" class="delete-item">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="totals">
                <div class="subtotal">
                    <span class="label">Subtotal:</span>
                    <span class="amount ">
                        $
                        <span class="total-price">0.00</span>
                    </span>
                </div>
            </div>
            <div class="action-buttons">
                <a class="view-cart-button" href="cart.html" aria-label="go to cart">Cart</a>
                <a class="checkout-button" href="checkout.html" aria-label="go to checkout">
                    Checkout
                    <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="cart-backdrop"></div>

    @yield('content')

    <footer class="footer-two footer-six-area footer-eight-area"
        data-background="/frontend/images/update-17-06-2023/backgrounds/site-footer-four-bg-2.png">
        <div class="container">
            <div class="footer-eight-top">
                <div class="row">
                    <div class="col-md-2 d-flex align-items-center">
                        <div class="footer-eight-top-wrap">
                            <h4>Subscribe to
                                Our Newsletter
                            </h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="footer-eight-top-wrap">
                            <div class="subscribe-six-input">
                                <input type="text" placeholder="Enter Your Email">
                                <div class="subscribe-six-button subscribe-eight-button">
                                    <button
                                        class="btn--primary btn-six-primary d-none d-md-flex text-white fw-medium rounded-5">Subscribe
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="footer-eight-top-info position-relative call">
                            <div class="footer-eight-top-icon">
                                <span><i class="fa-solid fa-phone"></i></span>
                            </div>
                            <div class="footer-eight-top-info-con">
                                <p>Hotline Number</p>
                                <a class="apece-link-line"
                                    href="tell:{{ $setting->contact_no }}">{{ $setting->contact_no }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="footer-eight-top-info position-relative gamil">
                            <div class="footer-eight-top-icon">
                                <span><i class="fa-regular fa-envelope"></i></span>
                            </div>
                            <div class="footer-eight-top-info-con">
                                <p>Email us</p>
                                <a class="apece-link-line"
                                    href="mailto:{{ $setting->email }}">{{ $setting->email }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="footer-two__widget">
                        <div class="footer-two__widget-logo mb-2">
                            <a href="/">
                                <img src="{{ asset('storage/' . $setting->logo) }}" alt="Company Logo"
                                    height="45">
                            </a>
                        </div>
                        <div class="footer-two__widget-content">
                            <p class="sub-itle-lg">{{ $setting->slogan }}</p>
                            <div class="social">
                                <a href="{{ $setting->facebook ?? 'javascript:void(0)' }}" target="_blank"
                                    aria-label="share us on facebook" title="facebook">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="{{ $setting->twitter ?? 'javascript:void(0)' }}" target="_blank"
                                    aria-label="share us on twitter" title="twitter">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                                <a href="{{ $setting->instagram ?? 'javascript:void(0)' }}" target="_blank"
                                    aria-label="share us on Instagram" title="instagram">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-2 offset-xl-1">
                    <div class="footer-two__widget">
                        <div class="footer-two__widget-intro">
                            <h5>Quick Links</h5>
                            <div class="line">
                                <span class="large-line"></span>
                                <span class="small-line"></span>
                                <span class="small-line"></span>
                            </div>
                        </div>
                        <div class="footer-two__widget-content">
                            <ul>
                                <li><a class="text-white sub-title-lg"
                                        href="{{ route('about-us.page') }}"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> About</a></li>
                                <li><a class="text-white sub-title-lg"
                                        href="{{ route('products.page') }}"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> Our Products</a></li>
                                <li><a class="text-white sub-title-lg" href="{{ route('team.page') }}"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> Teams</a></li>
                                <li><a class="text-white sub-title-lg" href="{{ route('news.page') }}"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> News</a></li>
                                <li><a class="text-white sub-title-lg"
                                        href="{{ route('contact-us.page') }}"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> Get in Touch</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="footer-two__widget footer-two__widget--alternate">
                        <div class="footer-two__widget-intro">
                            <h5>Our Services</h5>
                            <div class="line">
                                <span class="large-line"></span>
                                <span class="small-line"></span>
                                <span class="small-line"></span>
                            </div>
                        </div>
                        <div class="footer-two__widget-content">
                            <ul>
                                <li><a class="text-white sub-title-lg" href="#"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> Floor Hardener Supply</a></li>
                                <li><a class="text-white sub-title-lg" href="#"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> Floor Leveling & Finishing</a></li>
                                <li><a class="text-white sub-title-lg" href="#"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> PU & Epoxy Flooring</a></li>
                                <li><a class="text-white sub-title-lg" href="#"><span><img
                                                src="{{ asset('updated_frontend') }}/assets/images/icon/footer-eight-arrow.svg"
                                                alt="arrow"></span> Waterproofing Solution</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="footer-two__widget footer-two__widget--alternate">
                        <div class="footer-two__widget-intro">
                            <h5>Get In Touch</h5>
                            <div class="line">
                                <span class="large-line"></span>
                                <span class="small-line"></span>
                                <span class="small-line"></span>
                            </div>
                        </div>
                        <div class="footer-two__widget-content footer-two__widget-content--contact">
                            <ul>
                                <li><a class="text-white sub-title-lg" href="#" target="_blank"><i
                                            class="fa-solid fa-location-dot  me-1"></i>{{ $setting->address }}</a>
                                </li>
                                <li><a class="text-white sub-title-lg" href="tel:{{ $setting->contact_no }}"><i
                                            class="fa-solid fa-phone me-1"></i>{{ $setting->contact_no }}</a>
                                </li>
                                <li><a class="text-white sub-title-lg" href="mailto:{{ $setting->email }}"><i
                                            class="fa-regular fa-envelope  me-1"></i>{{ $setting->email }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-two__copyright footer-six-copyright">
            <div class="container">
                <div class="row align-items-center gutter-12 footer-six-copyright-border position-relative">
                    <div class="col-12 col-lg-6">
                        <div class="footer-two__copyright-inner text-center text-lg-start">
                            <p>
                                {{ $setting->footer_text ?? '© 2025 GrowUp Agro. All Rights Reserved.' }}
                                Developed by <a href="https://qbit-tech.com/">QBit Tech</a>
                            </p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="footer__bottom-left">
                            <ul class="footer__bottom-list justify-content-center justify-content-lg-end">
                                <li><a href="{{ route('terms-and-conditions.index') }}">Terms & Conditions</a>
                                </li>
                                <li><a href="{{ route('privacy-and-policy.index') }}">Privacy Policy</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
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
<!-- Javascript (load jQuery first, then dependent plugins) -->
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/jquery-3.7.1.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/jquery.magnific-popup.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/swiper-bundle.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/owlcarousel.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/aos.js"></script>
<!-- Slick Carousel (CDN) for .slick() usage in main.js -->
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/jquery.nice-select.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/odometer.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/gsap.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/ScrollTrigger.min.js"></script>
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/SplitText.min.js"></script>
<!-- Isotope for filtering -->
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<!-- Main site script -->
<script type="text/javascript" src="{{ asset('frontend') }}/assets/js/main.js"></script>
<!-- jQuery Validate (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<!-- Bootstrap Notify -->
<script src="{{ asset('admin') }}/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize AOS for animations with proper settings
        AOS.init({
            disable: false, // Enable on all devices
            offset: 120, // Trigger animations 120px before element comes into view
            delay: 0, // No global delay
            duration: 1000, // Default animation duration
            easing: 'ease', // Default easing
            once: false, // Allow animations to repeat when scrolling back up
            mirror: true, // Elements animate out when scrolling past them
            anchorPlacement: 'top-bottom', // Trigger when top of element hits bottom of viewport
            startEvent: 'DOMContentLoaded', // Start animations on DOM ready
            animatedClassName: 'aos-animate', // Class applied on animation
            initClassName: 'aos-init', // Class applied after initialization
            useClassNames: false,
            disableMutationObserver: false,
            debounceDelay: 50,
            throttleDelay: 99
        });

        // Refresh AOS on window resize
        window.addEventListener('resize', function() {
            AOS.refresh();
        });

        // Sticky Header
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 100) {
                $('.header').addClass('sticky-header');
            } else {
                $('.header').removeClass('sticky-header');
            }
        });

        // Force AOS refresh after page load
        setTimeout(function() {
            AOS.refresh();
        }, 500);
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const header = document.querySelector('.header');
        // The point where the header becomes sticky, e.g., 100 pixels from the top
        const stickyThreshold = 100;

        window.addEventListener('scroll', () => {
            if (window.scrollY > stickyThreshold) {
                header.classList.add('sticky-header');
            } else {
                header.classList.remove('sticky-header');
            }
        });
    });
    $(document).ready(function() {
        // Open mobile nav when the hamburger button is clicked
        $('.open-offcanvas-nav').on('click', function() {
            $('.mobile-menu').addClass('active');
            $('.mobile-menu__backdrop').addClass('active');
        });

        // Close mobile nav when the close button or the backdrop is clicked
        $('.close-mobile-menu, .mobile-menu__backdrop').on('click', function() {
            $('.mobile-menu').removeClass('active');
            $('.mobile-menu__backdrop').removeClass('active');
        });
    });
</script>
{{-- bootstrap notify --}}
<script>
    // Global notification settings (kept separate from Blade to avoid JS parser errors)
    var notifySettings = {
        allow_dismiss: true,
        delay: 3000,
        placement: {
            from: "top",
            align: "right"
        },
        z_index: 99999 // Higher than modal's z-index
    };
</script>
@if (session('success'))
    <script>
        $(function() {
            $.notify({
                    message: "<strong>{{ session('success') }}</strong>",
                    icon: 'fas fa-check-circle',
                },
                $.extend({}, notifySettings, {
                    type: "success",
                    delay: 3000
                })
            );
        });
    </script>
@endif
@if (session('danger'))
    <script>
        $(function() {
            $.notify({
                    message: "<strong>{{ session('danger') }}</strong>",
                    icon: 'fas fa-exclamation-circle',
                },
                $.extend({}, notifySettings, {
                    type: "danger",
                    delay: 3000
                })
            );
        });
    </script>
@endif
@if (session('error'))
    <script>
        $(function() {
            $.notify({
                    message: "<strong>{{ session('error') }}</strong>",
                    icon: 'fas fa-times-circle',
                },
                $.extend({}, notifySettings, {
                    type: "danger",
                    delay: 6000
                })
            );
        });
    </script>
@endif
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <script>
            $(function() {
                $.notify({
                        message: "<strong>{{ $error }}</strong>",
                        icon: 'fas fa-exclamation-circle',
                    },
                    $.extend({}, notifySettings, {
                        type: "warning",
                        delay: 6000
                    })
                );
            });
        </script>
    @endforeach
@endif
@stack('script')
</body>

</html>
