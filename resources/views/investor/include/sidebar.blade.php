<!-- Sidebar -->
<div class="sidebar sidebar-style-2">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="blue">
            <a href="/investor/dashboard" class="logo">
                @if ($companyInformation->brandSetting->alternative_logo)
                <img src="{{ asset('storage/'.$companyInformation->brandSetting->alternative_logo) }}"
                    alt="navbar brand" class="navbar-brand" height="35">
                @else
                <img src="{{ asset('frontend') }}/assets/images/Growup-Agro_Logo_Main.png" alt="navbar brand"
                    class="navbar-brand" height="35">
                @endif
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
    <div class="sidebar-wrapper">
        <div class="sidebar-content pb-0">
            {{-- <div class="m-2 custom-border-success-1 custom-bg-success-100 rounded ribbon-box right">
                <div class="card-body p-3 pt-2">
                    <div class="ribbon-two ribbon-two-success"><span class="fs-12 fw-400">Investor</span></div>
                    <a class="align-items-center" data-bs-toggle="collapse" href="#project-head" role="button"
                        aria-expanded="true" aria-controls="project-head">
                        <div class="justify-content-center text-center w-100 mt-2">
                            @if (Auth::user()->image)
                            <img src="{{ asset('storage/'.Auth::user()->image) }}" alt="..."
                                class="client-profile-image2" width="50%"
                                style="border-radius: 10px; border:1px solid green;">
                            @else
                            <img src="{{ asset('admin/assets/img/member-1.jpg') }}" alt="..."
                                class="client-profile-image2" width="50%"
                                style="border-radius: 10px; border:1px solid green;">
                            @endif
                            <h6 class="title-lg mt-3 fs-15">{{Auth::user()->name}}</h6>
                            <p class="sub-title-sm pt-1">{{Auth::user()->investor_code ?? ''}}</p>
                        </div>
                    </a>
                    <div class="pt-3 d-flex align-items-center justify-content-between">
                        <a class="create-btn-success p-1 px-3 h-auto" href="{{route('investor.profile')}}">View Full
                            Profile</a>
                        <a href="{{ route('investor.edit-profile') }}" class="action-btn-success"><i class="bx bxs-edit"></i></a>
                    </div>
                </div>

            </div> --}}
            <ul class="nav nav-secondary">
                <!-- BMS Module Menues START -->
                <!-- DASHBOARD START -->
                <li class="nav-item {{ Route::is('investor.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('investor.dashboard') }}">
                        <i class='bx bxs-dashboard'></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <!-- DASHBOARD END -->
                <!-- Wallet Start -->

                <li class="nav-item submenu {{ Route::is('wallet.history') || Route::is('wallet-deposit') || Route::is('wallet.recharge-history') || Route::is('wallet-withdraw') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#wallet">
                        <i class='bx bx-wallet'></i>
                        <p>Wallet</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Route::is('wallet.history') || Route::is('wallet-deposit') || Route::is('wallet.recharge-history') || Route::is('wallet-withdraw') ? 'show' : '' }}"
                        id="wallet">
                        <ul class="nav nav-collapse ">
                            <li class="{{ Route::is('wallet.history') ? 'active' : '' }}">
                                <a href="{{ route('wallet.history') }}">
                                    <i class='bx bx-history'></i>
                                    <span class="sub-item">My Wallet</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('wallet-deposit') ? 'active' : '' }}">
                                <a href="{{ route('wallet-deposit') }}">
                                    <i class='bx bx-coin-stack'></i>
                                    <span class="sub-item">Deposit</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('wallet-withdraw') ? 'active' : '' }}">
                                <a href="{{ route('wallet-withdraw')}}">
                                    <i class='bx bx-money-withdraw'></i>
                                    <span class="sub-item">Withdraw</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Wallet End--}}
                {{-- Projects Start --}}
                <li class="nav-item submenu {{ Route::is('investor.project-list') || Route::is('investor.invested-project') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#growup-project">
                        <i class='bx bx-shape-square'></i>
                        <p>GrowUp</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Route::is('investor.project-list') || Route::is('investor.invested-project') ? 'show' : '' }}"
                        id="growup-project">
                        <ul class="nav nav-collapse ">
                            <li class="{{ Route::is('investor.project-list') ? 'active' : '' }}">
                                <a href="{{ route('investor.project-list') }}">
                                    <i class='bx bx-coin-stack'></i>
                                    <span class="sub-item">Projects</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('investor.invested-project') ? 'active' : '' }}">
                                <a href="{{ route('investor.invested-project') }}">
                                    <i class='bx bx-money-withdraw'></i>
                                    <span class="sub-item">Invested Projects</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Projects End --}}



                {{-- Properties Start --}}
                <li class="nav-item submenu {{ Route::is('investor.properties-list') || Route::is('investor.property.order.list') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#properties">
                        <i class='bx bx-buildings' ></i>
                        <p>Properties</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Route::is('investor.properties-list') || Route::is('investor.property.order.list') ? 'show' : '' }}"
                        id="properties">
                        <ul class="nav nav-collapse ">
                            <li class="{{ Route::is('investor.properties-list') ? 'active' : '' }}">
                                <a href="{{ route('investor.properties-list') }}">
                                    <i class='bx bx-building' ></i>
                                    <span class="sub-item">All Properties</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('investor.property.order.list') ? 'active' : '' }}">
                                <a href="{{ route('investor.property.order.list') }}">
                                    <i class='bx bx-receipt'></i>
                                    <span class="sub-item">Order Properties</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Properties End --}}


                {{-- Products Start --}}
                <li class="nav-item submenu {{ Route::is('investor.product-orders') || Route::is('investor.product-list') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#products">
                        <i class='bx bxs-widget'></i>
                        <p>Products</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Route::is('investor.product-orders') || Route::is('investor.product-list') ? 'show' : '' }}"
                        id="products">
                        <ul class="nav nav-collapse ">
                            <li class="{{ Route::is('investor.product-list') ? 'active' : '' }}">
                                <a href="{{ route('investor.product-list') }}">
                                    <i class='bx bxs-cube' ></i>
                                    <span class="sub-item">All Products</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="javascript:void(0);">
                                    <i class='bx bx-cart-alt' ></i>
                                    <span class="sub-item">My Cart</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('investor.product-orders') ? 'active' : '' }}">
                                <a href="{{ route('investor.product-orders') }}">
                                    <i class='bx bx-receipt'></i>
                                    <span class="sub-item">My Orders</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="javascript:void(0);">
                                    <i class='bx bx-map-pin' ></i>
                                    <span class="sub-item">Track My Orders</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Products End --}}

                {{-- Invoice Start --}}
                <li class="nav-item submenu {{ Route::is('investor.invoice.investment') || Route::is('investor.invoice.recharge') || Route::is('investor.invoice.roi') || Route::is('investor.invoice.investmentreturn')  ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#invoices">
                        <i class='bx bx-receipt'></i>
                        <p>Invoices</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Route::is('investor.invoice.investment') || Route::is('investor.invoice.recharge') || Route::is('investor.invoice.roi') || Route::is('investor.invoice.investmentreturn')  ? 'show' : '' }}"
                        id="invoices">
                        <ul class="nav nav-collapse ">
                            <li class="{{ Route::is('investor.invoice.investment') ? 'active' : '' }}">
                                <a href="{{ route('investor.invoice.investment') }}">
                                    <i class='bx bx-briefcase-alt' ></i>
                                    <span class="sub-item">GrwoUp</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="javascript:void(0);">
                                    <i class='bx bx-building-house' ></i>
                                    <span class="sub-item">Property</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('investor.invoice.recharge') ? 'active' : '' }}">
                                <a href="{{ route('investor.invoice.recharge') }}">
                                    <i class='bx bxs-battery-charging' ></i>
                                    <span class="sub-item">Recharge</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('investor.invoice.roi') ? 'active' : '' }}">
                                <a href="{{ route('investor.invoice.roi') }}">
                                    <i class='bx bx-trending-up' ></i>
                                    <span class="sub-item">ROI</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('investor.invoice.investmentreturn') ? 'active' : '' }}">
                                <a href="{{ route('investor.invoice.investmentreturn') }}">
                                    <i class='bx bxs-bank' ></i>
                                    <span class="sub-item">Capital Return</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Invoice End --}}
                {{-- My Orders End --}}
                <li class="nav-item {{ Route::is('investor.investment-history') ? 'active' : '' }}">
                    <a href="{{ route('investor.investment-history') }}">
                        <i class='bx bx-clipboard'></i>
                        <p>Investment History</p>
                    </a>
                </li>
                <li
                    class="nav-item submenu {{ Route::is('project.certificates') || Route::is('tax.certificates') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#certificatsions">
                        <i class='bx bxs-certification'></i>
                        <p>Certifications</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ Route::is('project.certificates') || Route::is('tax.certificates') ? 'show' : '' }}"
                        id="certificatsions">
                        <ul class="nav nav-collapse ">
                            <li class="{{ Route::is('tax.certificates') ? 'active' : '' }}">
                                <a href="{{ route('tax.certificates') }}">
                                    <i class='bx bx-certification'></i>
                                    <span class="sub-item">Tax Certificate</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('project.certificates') ? 'active' : '' }}">
                                <a href="{{ route('project.certificates') }}">
                                    <i class='bx bx-award'></i>
                                    <span class="sub-item">Investment Certificate</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>


            </ul>
        </div>
    </div>
</div>
    <!-- End Sidebar -->
