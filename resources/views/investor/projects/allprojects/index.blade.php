@extends('layouts.investor')

@section('title', 'All Projects')
@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }

    .info-row:hover {
        color: #6c757d !important;
    }


    /*------------ tabs ---------------- */
    .wg-tabs .menu-tab {
        display: -webkit-box;
        display: -moz-box;
        display: -ms-flexbox;
        display: -webkit-flex;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 41px;
        margin-bottom: 25px;
        white-space: nowrap;
    }

    .wg-tabs .menu-tab.mb-61 {
        margin-bottom: 65px;
    }

    .wg-tabs .menu-tab.mb-65 {
        margin-bottom: 65px;
    }

    .wg-tabs .menu-tab .item a {
        padding-bottom: 10px 15px;
        position: relative;
        font-size: 18px;
        font-weight: 500;
        font-family: "Work Sans", sans-serif;
        display: block;
    }

    li {
        list-style: none;
    }

    .portfolio-wrap {
        max-width: 100%;
        margin: 0 auto;
        padding: 20px 0;
    }

    .grid-isotope-3 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        padding: 20px;
        /* space between items */
    }

    .grid-isotope-3 .item {
        width: 100%;
        padding: 0;
    }

    .box-portfolio {
        position: relative;
        z-index: 0;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        background-color: #fff;
        transition: transform 0.3s ease;
    }



    .box-portfolio.style-3 .image {
        height: 230px;
        position: relative;
        border-radius: 15px 15px 0 0;
        overflow: hidden;
    }

    .box-portfolio .image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .box-portfolio .content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 15px;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.6), transparent);
        color: #fff;
        text-align: center
    }

    .box-portfolio.style-3 .content-2:hover {
        background-color: #348101;
    }

    .content-2 {
        padding: 15px 15px 0px;
        font-size: 14px;
        line-height: 1.6;
    }

    .order-meta-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .order-meta-list li {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
    }

    .project-button-2 {
        padding: 10px 20px;
        background-color: #348101;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.3s ease;
        width: 100%;
        text-align: center;
    }

    .project-button-2:hover {
        background-color: #348101;
        color: #fff !important;
    }

    .box-portfolio.style-3:hover .content-2 {

        background-color: #348101;
    }


    .box-portfolio.style-3:hover .content-2 .text-main-2 {

        color: #fff !important;
    }

    .box-portfolio.style-3:hover .content-2 .text-small-2 {
        color: #fff !important;
    }

    .box-portfolio.style-3:hover .project-button-2 {

        background-color: #aecc00;

    }

    .order-meta-list li {
        display: flex;
        flex-direction: column;
        gap: 2px;
        text-align: start;
    }

    .text-small-2 {
        font-size: 12px;
        line-height: 16px;
        margin-bottom: 0px !important;
    }

    .text-main-2 {
        margin-bottom: 0px !important;
    }

    .order-meta-list {
        display: flex;
        align-items: center;
        gap: 25px;
        justify-content: space-between;
    }

    .badge {
        border-radius: 5px;
        margin-left: auto;
        line-height: 1;
        padding: 5px 9px;
        vertical-align: middle;
        font-weight: 400;
        font-size: 11px;
        border: 1px solid #31ce36;
        height: fit-content !important;
    }
</style>
@endpush
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div
                        class="card-header project-details-card-header d-flex align-items-center justify-content-between">
                        <!-- Title centered -->
                        <div class="table-title mb-3 w-100">
                            <h4 class="project-details-card-header-title">
                                <i class='bx bx-edit bx-tada'></i>Projects
                            </h4>
                        </div>

                        <!-- Search Form aligned left -->
                        <form method="GET" action="{{ route('investor.project-list') }}"
                            class="w-100 d-flex justify-content-end">
                            <div class="input-group w-auto">
                                <input type="text" name="search" class="form-control custom-input w-50"
                                    placeholder="Search Project Name..." value="{{ request('search') }}">
                                <button type="submit" class="purchase-button ms-2 border-0 bg-success text-white px-3">
                                    <i class='bx bx-search-alt-2 bx-tada'></i>Search Project
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects Grid -->
        <div class="row">
            <div class="col-lg-12">
                <div class="wg-tabs">
                    <div class="row">
                        @forelse ($projects as $project)
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 item mb-4 {{$project?->investmentType?->parent_type ? $project?->investmentType?->parent->id :$project?->investmentType?->id }}">
                            <div class="box-portfolio style-3">
                                <!-- Project Type Display -->
                                <div>{{ $project?->investment?->project_type ?? '' }}</div>

                                <!-- Image Section -->
                                <div class="image hover-item" style="height: 230px;">
                                    <img src="{{ asset('storage/' . $project->image) }}"
                                        data-src="{{ asset('storage/' . $project->image) }}"
                                        alt="{{ $project->project_name }}" class="lazyload">

                                    <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                        {{$project?->investmentType?->name ?? 'N/A'}}
                                    </span>

                                    <div class="content">
                                        <a href="#"
                                            class="title fs-23 font-worksans fw-6 text-light">
                                            {{ $project->project_name }}
                                        </a>
                                    </div>
                                </div>

                                <!-- Investment Info -->
                                <div class="content-2">
                                    <div
                                        class="subtotal d-flex justify-content-between align-items-center border-bottom ">
                                        <p class="text-main-2">Business type</p>
                                        <p class="total text-main-2">{{ $project?->businessType?->name ?? 'N/A'}}</p>
                                    </div>

                                    <ul class="order-meta-list border-bottom">
                                        <li>
                                            <span class="text-small-2 text-uppercase">Investment Time:</span>
                                            <span class="fw-medium text-main-2 remaining-days"
                                                data-start-date="{{ $project->project_start_date }}"
                                                data-opportunity-days="{{ $project->investment_opportunity_days ?? '0' }}">
                                                Calculating...
                                            </span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">Project Duration:</span>
                                            <span class="fw-medium text-main-2">
                                                {{ $project?->project_duration_viewer ?
                                                $project->project_duration_viewer . '' : 'N/A' }}
                                            </span>

                                        </li>
                                    </ul>
                                    <ul class="order-meta-list border-bottom">
                                        <li>
                                            <span class="text-small-2 text-uppercase">Start Date:</span>
                                            <span class="fw-medium text-main-2">
                                                {{ $project?->project_start_date ? \Carbon\Carbon::parse($project->project_start_date)->format('d M, Y') : '' }}
                                            </span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">Mature Date:</span>
                                            <span class="fw-medium text-main-2">
                                                {{ $project?->project_end_date ? \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y') : '' }}
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="order-meta-list border-bottom">
                                        <li>
                                            <span class="text-small-2 text-uppercase">Investment goal:</span>
                                            <span class="fw-medium text-main-2">{{
                                                number_format(($project?->investment_goal ?? 0),2)}}/=</span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">Min. Investment:</span>
                                            <span class="fw-medium text-main-2">{{
                                                number_format(($project?->min_investment_amount ?? 0),2) }}/=</span>
                                        </li>
                                    </ul>

                                    <ul class="order-meta-list border-bottom">
                                        <li>
                                            <span class="text-small-2 text-uppercase">Raised:</span>
                                            <span
                                                class="fw-medium text-main-2">{{number_format(($project?->projectInvestment?->sum('amount')
                                                ?? 0),2)}}/=</span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">In waiting:</span>
                                            <span class="fw-medium text-main-2">{{
                                                number_format(($project?->investment_goal ?? 0) -
                                                ($project?->projectInvestment?->sum('amount') ?? 0), 2) }}/=</span>
                                        </li>
                                    </ul>

                                    {{-- <div
                                        class="subtotal d-flex justify-content-between align-items-center pt-1  border-bottom">
                                        <p class="text-main-2">Projected:</p>
                                        <p class="total text-main-2">{{ $project?->projected ?? 'N/A' }}
                                        </p>
                                    </div> --}}

                                    <ul class="order-meta-list">
                                        <li>
                                            <span class="text-small-2 text-uppercase">ROI:</span>
                                            <span class="fw-medium text-main-2">Annually {{ $project?->annual_roi ?? '0'
                                                }}%</span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">Project status:</span>
                                            <span class="fw-medium text-main-2">
                                                {{ $project->status ? 'Running' : 'Inactive' }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Buttons -->
                                <div
                                    class="project-button-box mb-0 pb-0 d-flex justify-content-between align-items-center">
                                    <a href="{{ route('investor.project-details', $project->slug) }}"
                                        class="project-button-2">Invest Now</a>

                                </div>
                            </div>
                        </div>
                        @empty
                        <li class="col-12 text-center">
                            <div class="alert alert-warning">No projects found.</div>
                        </li>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $projects->links('pagination::bootstrap-4') }}
</div>

@push('scripts')
<script>
    $(document).ready(function() {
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
@endsection
