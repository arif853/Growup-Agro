@extends('layouts.frontend-2')
@section('title',$category->name)
@section('content')
    <section class="hero" data-aos="fade">
        <div class="hero-bg">
            @php
                $propCover = ($allCoverImages ?? collect())->where('name', 'properties')->where('status', 1)->first();
            @endphp

            @if ($propCover && $propCover->cover_image)
                <img src="{{ asset('storage/' . $propCover->cover_image) }}" alt="All Projects">
            @else
                <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="All Projects">
            @endif
        </div>

        <div class="bg-content container">
            <div class="hero-page-title">
                <span class="hero-sub-title">See Outstanding Projects We Have Implemented</span>
                <h1 class="page-header__title">All Projects</h1>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Grow Up Projects</li>
                </ol>
            </nav>
        </div>
    </section>
    <!-- Project Section-->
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
                                <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4"
                                    data-target="#projects-upcoming" aria-label="upcoming" title="upcoming">
                                    <i class='bx bx-fullscreen bx-tada fs-15'></i> Live Projects
                                </button>
                                <button class="difference-two__tab-btn fs-15 fw-600 p-2 px-4" data-target="#projects-mature"
                                    aria-label="mature" title="mature">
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

                                    <div class="col-lg-4 col-md-4">
                                        @include('frontend.partials.project-card', [
                                            'project' => $project,
                                            'isLive' => $isLive,
                                            'isUpcoming' => $isUpcoming,
                                            'isMature' => $isMature,
                                        ])
                                    </div>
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
                                @if ($isLive)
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
                                @if ($isUpcoming )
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
                                @if ($isMature )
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

        </div>
    </section>
    <!-- Project Section -->
@endsection

@push('script')
    <script>
        $(document).ready(function() {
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

            differenceTwoTabs();
            portfolioFilter();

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
@endpush
