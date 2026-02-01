<!-- Sidebar -->
<div class="sidebar sidebar-style-2">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="blue">
            <a href="{{route('dashboard')}}" class="logo">
                <img src="{{ asset('employee') }}/assets/img/onebiterp_logo_white.png" alt="navbar brand"
                    class="navbar-brand" height="35">
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <!--HRM Portion-->
            <ul class="nav nav-secondary">
                <li class="nav-item {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item {{ Request::is('dashboard/products*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#product">
                        <i class="fa fa-shopping-basket"></i>

                        <p>Products</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/products*') ? 'show' : '' }}" id="product">
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'orders.index' ? 'active' : '' }}">
                                <a href="{{ route('orders.index') }}">
                                    <i class='bx bx-cart-alt'></i>
                                    <span class="sub-item">All Order</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'coupons.index' ? 'active' : '' }}">
                                <a href="{{ route('coupons.index') }}">
                                    <i class='bx bxs-coupon' ></i>
                                    <span class="sub-item">Coupon Codes</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'products.index' ? 'active' : '' }}">
                                <a href="{{ route('products.index') }}">
                                    <i class='bx bx-list-ul'></i>
                                    <span class="sub-item">All Product</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'categories.index' ? 'active' : '' }}">
                                <a href="{{ route('categories.index') }}">
                                    <i class='bx bx-category' ></i>
                                    <span class="sub-item">Category</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'sub-categories.index' ? 'active' : '' }}">
                                <a href="{{ route('sub-categories.index') }}">
                                    <i class='bx bx-category-alt' ></i>
                                    <span class="sub-item">Sub Category</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'shipping-charges.index' ? 'active' : '' }}">
                                <a href="{{ route('shipping-charges.index') }}">
                                    <i class='bx bx-package' ></i>
                                    <span class="sub-item">Shipping Charges</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ Request::is('dashboard/grow-up*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#grow-up">
                        <i class='bx bx-shape-polygon'></i>
                        <p>GrowUp Project</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/grow-up*') ? 'show' : '' }}" id="grow-up">
                        <ul class="nav nav-collapse">
                            <li class=" {{ Route::currentRouteName() == 'project-category.index' ? 'active' : '' }}">
                                <a href="{{ route('project-category.index') }}">
                                    <i class='bx bxs-layer' ></i>
                                    <span class="sub-item">Project Category</span>
                                </a>
                            </li>
                            <li class=" {{ Route::currentRouteName() == 'package.index' ? 'active' : '' }}">
                                <a href="{{ route('package.index') }}">
                                    <i class='bx bx-copy-alt' ></i>
                                    <span class="sub-item">Projects</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ Request::is('dashboard/property*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#property">
                        <i class='bx bx-building'></i>
                        <p>Properties</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/property*') ? 'show' : '' }}" id="property">
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'order-property.index' ? 'active' : '' }}">
                                <a href="{{ route('order-property.index') }}">
                                    <i class='bx bxs-layer' ></i>
                                    <span class="sub-item">Ordered Properties</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'property-info.index' ? 'active' : '' }}">
                                <a href="{{ route('property-info.index') }}">
                                    <i class='bx bxs-layer' ></i>
                                    <span class="sub-item">Properties info</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'property.index' ? 'active' : '' }}">
                                <a href="{{ route('property.index') }}">
                                    <i class='bx bxs-layer' ></i>
                                    <span class="sub-item">Properties</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>


                <li class="nav-item {{ Route::currentRouteName() == 'ngo.index' ? 'active' : '' }}">
                    <a href="{{ route('ngo.index') }}">
                        <i class='bx bxs-layer' ></i>
                        <p>NGO Activity</p>
                    </a>
                </li>
                <li class="nav-item {{ Request::is('dashboard/plastics*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#plastic">
                        <i class='bx bxs-sun'></i>
                        <p>Plastic</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/plastics*') ? 'show' : '' }}" id="plastic">
                        <ul class="nav nav-collapse">
                            {{-- <li class="{{ Route::currentRouteName() == 'plastic-gallery.index' ? 'active' : '' }}">
                                <a href="{{ route('plastic-gallery.index') }}">
                                    <i class='bx bx-images'></i>
                                    <span class="sub-item">Plastic gallery</span>
                                </a>
                            </li> --}}
                            <li class="{{ Route::currentRouteName() == 'plastic-album.index' ? 'active' : '' }}">
                                <a href="{{ route('plastic-album.index') }}">
                                    <i class='bx bx-photo-album'></i>
                                    <span class="sub-item">Plastic album</span>
                                </a>
                            </li>
                            {{-- <li class="{{ Route::currentRouteName() == 'plastic-cover-image.index' ? 'active' : '' }}">
                                <a href="{{ route('plastic-cover-image.index') }}">
                                    <i class='bx bx-image' ></i>
                                    <span class="sub-item">Cover image</span>
                                </a>
                            </li> --}}
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ Route::currentRouteName() == 'blog.index' ? 'active' : '' }}">
                    <a href="{{ route('blog.index') }}">
                        <i class='bx bxl-blogger'></i>
                        <p>Blog</p>
                    </a>
                </li>
                <li class="nav-item {{ Route::currentRouteName() == 'news.index' ? 'active' : '' }}">
                    <a href="{{ route('news.index') }}">
                        <i class='bx bx-news'></i>
                        <p>News </p>
                    </a>
                </li>
                <li class="nav-item {{ Request::is('dashboard/career*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#career">
                        <i class='bx bx-briefcase'></i>

                        <p>Career</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/career*') ? 'show' : '' }}" id="career">
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'career-job-category.index' ? 'active' : '' }}">
                                <a href="{{ route('career-job-category.index') }}">
                                    <i class='bx bx-usb'></i>
                                    <span class="sub-item">Job Categories</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'career-all-jobs.index' ? 'active' : '' }}">
                                <a href="{{ route('career-all-jobs.index') }}">
                                    <i class='bx bx-detail' ></i>
                                    <span class="sub-item">All Jobs</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'career-all-applicants.index' ? 'active' : '' }}">
                                <a href="{{ route('career-all-applicants.index') }}">
                                    <i class='bx bxs-user-badge'></i>
                                    <span class="sub-item">All Applicants</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ Request::is('dashboard/wallet*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#wallet">
                        <i class='bx bx-wallet' ></i>
                        <p>Wallet</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/wallet*') ? 'show' : '' }}" id="wallet">
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'deposit.index' ? 'active' : '' }}">
                                <a href="{{ route('deposit.index') }}">
                                    <i class='bx bx-dollar' ></i>
                                    <span class="sub-item">Deposit</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == 'withdraw.index' ? 'active' : '' }}">
                                <a href="{{ route('withdraw.index') }}">
                                    <i class='bx bx-detail' ></i>
                                    <span class="sub-item">Withdraw</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ Request::is('dashboard/chartof-account*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#accounting">
                        <i class='bx bx-wallet' ></i>
                        <p>Accounting</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/chartof-account*') ? 'show' : '' }}" id="accounting">
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'chartof-account.index' ? 'active' : '' }}">
                                <a href="{{ route('chartof-account.index') }}">
                                    <i class='bx bx-dollar' ></i>
                                    <span class="sub-item">Chart of Account</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == '' ? 'active' : '' }}">
                                <a href="#">
                                    <i class='bx bx-detail' ></i>
                                    <span class="sub-item">Income</span>
                                </a>
                            </li>
                            <li class="{{ Route::currentRouteName() == '' ? 'active' : '' }}">
                                <a href="#">
                                    <i class='bx bx-detail' ></i>
                                    <span class="sub-item">Expense</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ Request::is('dashboard/investor*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#investor">
                        <i class='bx bx-money' ></i>
                        <p>Investor</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/investor*') ? 'show' : '' }}" id="investor">
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'investor.index' ? 'active' : '' }}">
                                <a href="{{ route('investor.index') }}">
                                    <i class='bx bx-dollar' ></i>
                                    <span class="sub-item">All Investor</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ Request::is('dashboard/company*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#company">
                        <i class='bx bx-home-alt-2'></i>
                        <p>Company</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::is('dashboard/company*') ? 'show' : '' }}" id="company">
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'contactform.index' ? 'active' : '' }}">
                                <a href="{{ route('contactform.index') }}">
                                    <i class='bx bxs-checkbox'></i>
                                    <span class="sub-item">Contact Form Data</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'farmer.index' ? 'active' : '' }}">
                                <a href="{{ route('farmer.index') }}">
                                    <i class='bx bxs-checkbox'></i>
                                    <span class="sub-item">Farmers</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'user.index' ? 'active' : '' }}">
                                <a href="{{ route('user.index') }}">
                                    <i class='bx bxs-checkbox'></i>
                                    <span class="sub-item">Users</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'office-stuff.index' ? 'active' : '' }}">
                                <a href="{{ route('office-stuff.index') }}">
                                    <i class='bx bxs-checkbox'></i>
                                    <span class="sub-item">Office Stuff's</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'board-of-director.index' ? 'active' : '' }}">
                                <a href="{{ route('board-of-director.index') }}">
                                    <i class='bx bxs-checkbox'></i>
                                    <span class="sub-item">Board of Directors</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'governing-body.index' ? 'active' : '' }}">
                                <a href="{{ route('governing-body.index') }}">
                                    <i class='bx bxs-checkbox'></i>
                                    <span class="sub-item">Governing Body</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav nav-collapse">
                            <li class="{{ Route::currentRouteName() == 'advisory-committee.index' ? 'active' : '' }}">
                                <a href="{{ route('advisory-committee.index') }}">
                                    <i class='bx bxs-checkbox'></i>
                                    <span class="sub-item">Advisory Committee</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#configure">
                        <i class="fas fa-cogs"></i>
                        <p>Web Settings</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="configure">
                        <ul class="nav nav-collapse">
                            <li class="nav-item {{ Route::currentRouteName() == 'slider.index' ? 'active' : '' }}">
                                <a href="{{ route('slider.index') }}">
                                    <i class='bx bx-carousel'></i>
                                    <span class="sub-item">Slider</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'counter' ? 'active' : '' }}">
                                <a href="{{ route('counter') }}">
                                    <i class='bx bx-money'></i>
                                    <span class="sub-item">Counter</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'about-us' ? 'active' : '' }}">
                                <a href="{{ route('about-us') }}">
                                    <i class='bx bx-info-circle'></i>
                                    <span class="sub-item">About Us</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'keypoint' ? 'active' : '' }}">
                                <a href="{{ route('keypoint') }}">
                                    <i class='bx bx-list-ul'></i>
                                    <span class="sub-item">About Key Point</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'purpose.index' ? 'active' : '' }}">
                                <a href="{{ route('purpose.index') }}">
                                    <i class='bx bx-shape-circle'></i>
                                    <span class="sub-item">Purpose</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'company-history.index' ? 'active' : '' }}">
                                <a href="{{ route('company-history.index') }}">
                                    <i class='bx bx-history'></i>
                                    <span class="sub-item">Company History</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'achievement' ? 'active' : '' }}">
                                <a href="{{ route('achievement') }}">
                                    <i class='bx bx-medal'></i>
                                    <span class="sub-item">Achievement Counter</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'advertisement' ? 'active' : '' }}">
                                <a href="{{ route('advertisement') }}">
                                    <i class='bx bxs-megaphone'></i>
                                    <span class="sub-item">Advertisement</span>
                                </a>
                            </li>

                            <li class="nav-item {{ Route::currentRouteName() == 'client' ? 'active' : '' }}">
                                <a href="{{ route('client') }}">
                                    <i class='bx bxs-carousel'></i>
                                    <span class="sub-item">Clients</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'testimonial' ? 'active' : '' }}">
                                <a href="{{ route('testimonial') }}">
                                    <i class='bx bx-message-alt-edit'></i>
                                    <span class="sub-item">Testimonial</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'faq' ? 'active' : '' }}">
                                <a href="{{ route('faq') }}">
                                    <i class='bx bx-question-mark'></i>
                                    <span class="sub-item">FAQs</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'contact' ? 'active' : '' }}">
                                <a href="{{ route('contact') }}">
                                    <i class='bx bxs-phone-call'></i>
                                    <span class="sub-item">Contact Us</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'setting.index' ? 'active' : '' }}">
                                <a href="{{ route('setting.index') }}">
                                    <i class='bx bxs-cog'></i>
                                    <span class="sub-item">Settings</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                @canany(['ShowSideBar User', 'ShowSideBar Role','ShowSideBar Permission'])
                <li
                    class="nav-item {{ Request::routeIs('manageuser.*', 'manageuserrole.*', 'permission.*') ? 'active submenu' : '' }}">
                    <a data-bs-toggle="collapse" href="#manageusers">
                        <i class="fas fa-user-shield"></i>
                        <p>User Management</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Request::routeIs('manageuser.*', 'manageuserrole.*', 'permission.*') ? 'show' : '' }}"
                        id="manageusers">
                        <ul class="nav nav-collapse">
                            @can("ShowSideBar User")
                            <li class="{{ Route::currentRouteName() == 'manageuser.index' ? 'active' : '' }}">
                                <a href="{{route('manageuser.index')}}">
                                    <i class="fas fa-users"></i>
                                    <span class="sub-item">Users</span>
                                </a>
                            </li>
                            @endcan
                            @can("ShowSideBar Role")
                            <li class="{{ Route::currentRouteName() == 'manageuserrole.index' ? 'active' : '' }}">
                                <a href="{{route('manageuserrole.index')}}">
                                    <i class="fas fa-users-cog"></i>
                                    <span class="sub-item">Role</span>
                                </a>
                            </li>
                            @endcan
                            @can("ShowSideBar Permission")
                            <li class="{{ Route::currentRouteName() == 'permission.index' ? 'active' : '' }}">
                                <a href="{{route('permission.index')}}">
                                    <i class="fas fa-key"></i>
                                    <span class="sub-item">Permission</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcanany

                @can('ShowSideBar Maintenance')
                <li class="nav-item {{ Route::currentRouteName() == 'maintenance' ? 'active' : '' }}">
                    <a href="{{ route('maintenance') }}">
                        <i class="fas fa-wrench"></i>
                        <p>Maintenance</p>
                    </a>
                </li>
                @endcan

            </ul>
            <!-- Ecommerce -->
            <ul class="nav nav-secondary sidebar-menu" data-module="ecommerce">
                @include('admin.include.ecommerce')
            </ul>

            <!-- Investment -->
            <ul class="nav nav-secondary sidebar-menu" data-module="investment">
                @include('admin.include.investment')
            </ul>

            <!-- Accounting -->
            <ul class="nav nav-secondary sidebar-menu" data-module="accounting">
                @include('admin.include.accounting')
            </ul>

            <!-- Co-Op -->
            <ul class="nav nav-secondary sidebar-menu" data-module="co-op">
                @include('admin.include.coop')
            </ul>

            <!-- Website -->
            <ul class="nav nav-secondary sidebar-menu" data-module="website">
                @include('admin.include.website')
            </ul>

            <!-- Application -->
            <ul class="nav nav-secondary sidebar-menu" data-module="application">
                @include('admin.include.application')
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->
