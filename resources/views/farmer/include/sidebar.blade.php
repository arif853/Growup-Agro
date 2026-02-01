<!-- Sidebar -->
<div class="sidebar sidebar-style-2">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="blue">
            <a href="{{ route('dashboard') }}" class="logo">
                @if ($companyInformation->brandSetting->alternative_logo)
                <img src="{{ asset('storage/'.$companyInformation->brandSetting->alternative_logo) }}" alt="navbar brand" class="navbar-brand" height="35">
                @else
                <img src="{{ asset('frontend') }}/assets/images/Growup-Agro_Logo_Main.png" alt="navbar brand" class="navbar-brand" height="35">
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
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <div class="card flex-fill blue-bg-1">
                <div class="card-body">
                   <div class="text-center">
                    <img src="{{ asset('admin') }}/assets/img/profile.jpg" alt="..." class="client-profile-image2" style="border-radius: 10px">
                   </div>
                   <h6 class="emp-attendance-title2">Abdul Kadir</h6>
                   <p class="emp-designation-bg">Farmer</p>
                   <p class="emp-attendance-subtitle"><i class="bx bx-id-card bx-flashing"></i> #0256</p>
                   {{-- <div class="d-flex align-items-center justify-content-between border-top pt-2 mt-2">
                      <span class="emp-attendance-time d-inline-flex align-items-center">
                      <i class="bx bx-time-five bx-tada"></i> 09:20 AM</span>
                      <p class="emp-attendance-time">06:29 PM <i class="bx bx-time-five bx-tada"></i></p>
                   </div> --}}
                   <div class="manual-attendance-box mt-2 d-flex align-items-center justify-content-between">
                      <a href="{{route('farmer.profile')}}" class="manual-attendance-btn-1">View Profile</a>

                   </div>
                </div>
             </div>
            <ul class="nav nav-secondary">
                <!-- BMS Module Menues START -->
                <!-- DASHBOARD START -->
                <li class="nav-item active">
                    <a href="{{route('farmer.dashboard')}}">
                        <i class='bx bxs-dashboard' ></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <!-- DASHBOARD END -->

                <li class="nav-item">
                    <a href="{{route('farmer.project.history')}}">
                        <i class='bx bx-clipboard'></i>
                        <p>Project History</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->
