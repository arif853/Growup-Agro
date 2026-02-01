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
        @php
            $module = session('module', 'investment');
            $sidebars = config("sidebar.$module");
        @endphp
        <ul class="nav nav-secondary sidebar-menu">
            @foreach($sidebars as $item)
                @php
                    $hasSubItems = count($item['sub_items']) > 0;
                    $collapseId = 'collapse-' . Str::slug($item['route']);

                    $canShowParent = false;
                    if (!empty($item['permission'])) {
                        $canShowParent = auth()->user()->can($item['permission']);
                    } else {
                        $canShowParent = collect($item['sub_items'])->filter(function ($subItem) {
                            return !empty($subItem['permission']) && auth()->user()->can($subItem['permission']);
                        })->isNotEmpty();
                    }
                @endphp

                @if($canShowParent)
                <li class="nav-item
                    @if($hasSubItems)
                        @foreach($item['sub_items'] as $subItem)
                            {{ Request::routeIs($subItem['route']) ? 'active submenu' : '' }}
                        @endforeach
                    @else
                        {{ Request::routeIs($item['route']) ? 'active submenu' : '' }}
                    @endif
                ">
                    <a
                        @if($hasSubItems)
                            data-bs-toggle="collapse"
                            href="#{{ $collapseId }}"
                            aria-expanded="false"
                        @else
                            href="{{ Route::has($item['route']) ? route($item['route']) : '#'.$item['route'] }}"
                        @endif
                    >
                        <i class="{{ $item['icon'] }}"></i>
                        <p>{{ $item['name'] }}</p>
                        @if($hasSubItems)
                            <span class="caret"></span>
                        @endif
                    </a>

                    @if($hasSubItems)
                        <div class="collapse
                            @foreach($item['sub_items'] as $subItem)
                                {{ Request::routeIs($subItem['route']) ? 'show' : '' }}
                            @endforeach
                        " id="{{ $collapseId }}">
                            <ul class="nav nav-collapse">
                                @foreach($item['sub_items'] as $subItem)
                                    @can($subItem['permission'])
                                        <li class="{{ Request::routeIs($subItem['route']) ? 'active' : '' }}">
                                            <a href="{{ Route::has($subItem['route']) ? route($subItem['route']) : '#' }}">
                                                <i class="{{ $subItem['icon'] ?? '' }}"></i>
                                                <span class="sub-item">{{ $subItem['name'] }}</span>
                                            </a>
                                        </li>
                                    @endcan
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </li>
                @endif
            @endforeach
        </ul>
    </div>
</div>

</div>
<!-- End Sidebar -->
