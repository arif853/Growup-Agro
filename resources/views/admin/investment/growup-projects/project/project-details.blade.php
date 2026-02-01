@extends('layouts.admin')
@section('title','Project')
@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }

    .info-row {
        padding-bottom: 4px;
        transition: border-color 0.3s ease;
    }

    .info-row:hover {
        color: #6c757d !important;
    }

    .tab-pane.active {
        background: #fff !important;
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

    .select2-dropdown {
        z-index: 99999 !important;
    }

    .info-row:hover {
        color: #6c757d !important;
    }

    .project-button-1:hover {
        background-color: #348101;
        color: #fff !important;
    }

    .project-button-2:hover {
        background-color: #aecc00;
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

    .box-portfolio.style-3:hover .project-button-box {

        background-color: #348101;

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

    .details-card {
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        /* subtle shadow */
        border: 1px solid #e0e0e0;
        background-color: #fff;
    }

    .details-card .card-header {
        background-color: #235130;
        color: #fff;
        padding: 1rem 1.25rem;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .details-card .card-body {
        border-radius: 0 0 15px 15px;
        border: none;
        /* remove internal border */
        padding: 1.25rem;
        background-color: #fdfdfd;
    }

    .img-thumbnail {
        background-color: transparent;
        border: var(--bs-border-width) solid none !important;
        border-radius: 20px;
    }

    .project-title {
        position: relative;
        margin-bottom: 30px;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 7px;
        font-size: 32px;
        font-weight: 600;
        line-height: 40px;
        margin-top: 20px;
    }

    .wrap.s2 {
        padding-bottom: 20px;
    }

    .tips {

        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
    }

    .wg-tips {
        width: 100%;
        padding: 15px 25px 18px;
        background-color: #f1f8e8;
        border-radius: 10px;
    }

    .wg-tips .caption {
        font-size: 20px;
        line-height: 25px;
        color: var(--Text-2);
        text-transform: uppercase;
        font-weight: 600;
        border-bottom: 1px solid #f1f8e8;
        width: fit-content;
        margin-bottom: 12px;
    }
    .table-top-head a {
        height: 30px;
        /* width: 30px; */
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        align-items: center;
        -webkit-box-align: center;
        -ms-flex-align: center;
        justify-content: center;
        -webkit-justify-content: center;
        -ms-flex-pack: center;
        border: 1px solid #E6EAED;
        background: #ffffff;
        border-radius: 5px;
        padding: 4px;
    }

    .table-top-head a img {
        width: 25px;
        margin-right: 5px;
    }
    .table-top-head a:hover {
        background: rgba(140, 192, 82, 0.15) !important
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row mb-3">
            <div class="col-md-3 pt-3 pe-2 custom-counter">
                <div class="custom-counter-inner custom-bg-success-200 d-flex align-items-center gap-2 p-2">
                    <svg class="h--50 bottom-svg opacity-100" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"></path>
                    </svg>
                    <div class="custom-counter-icon">
                        <div class="custom-counter-icon-inner">
                            <i class='fs-30 text-success-2 bx bx-calendar-check'></i>
                        </div>
                    </div>
                    <div class="leave-info">
                        <div class="left-content">
                            <p class="project-semi-title-3 mb-2">Start Date</p>
                            <p class="project-semi-title-3 mb-0">10 May 2025</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 pt-3 pe-2 custom-counter">
                <div class="custom-counter-inner custom-bg-success-200 d-flex align-items-center gap-2 p-2">
                    <svg class="h--50 bottom-svg opacity-100" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"></path>
                    </svg>
                    <div class="custom-counter-icon">
                        <div class="custom-counter-icon-inner">
                            <i class='fs-30 text-success-2 bx bx-calendar-x' ></i>
                        </div>
                    </div>
                    <div class="leave-info">
                        <div class="left-content">
                            <p class="project-semi-title-3 mb-2">Matured Date</p>
                            <p class="project-semi-title-3 mb-0">10 May 2025</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 pt-3 pe-2 custom-counter">
                <div class="custom-counter-inner custom-bg-success-200 d-flex align-items-center gap-2 p-2">
                    <svg class="h--50 bottom-svg opacity-100" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"></path>
                    </svg>
                    <div class="custom-counter-icon">
                        <div class="custom-counter-icon-inner">
                            <i class='fs-30 text-success-2 bx bx-user-check'></i>
                        </div>
                    </div>
                    <div class="leave-info">
                        <div class="left-content">
                            <p class="project-semi-title-3 mb-2">Total Investor: </p>
                            <p class="project-semi-title-3 mb-0">13 Investor</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 pt-3 ps-2 custom-counter">
                <div class="custom-counter-inner custom-bg-success-200 d-flex align-items-center gap-2 p-2">
                    <svg class="h--50 bottom-svg opacity-100" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"></path>
                    </svg>
                    <div class="custom-counter-icon">
                        <div class="custom-counter-icon-inner">
                            <i class='fs-30 text-success-2 bx bx-dollar' ></i>
                        </div>
                    </div>
                    <div class="leave-info">
                        <div class="left-content">
                            <p class="project-semi-title-3 mb-2">Total Raised </p>
                            <p class="project-semi-title-3 mb-0">15565000.00 BDT</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-start " id="projectTabs" role="tablist">
                            <button class="select-btn-info w-15 active me-2" data-bs-toggle="tab" data-bs-target="#overview-pane" type="button">Project Overview</button>
                            <button class="select-btn-info w-15 me-2" data-bs-toggle="tab" data-bs-target="#tasks-pane" type="button">Project Investors</button>
                            {{-- <button class="select-btn-info w-15 me-2" data-bs-toggle="tab" data-bs-target="#milestones-pane" type="button">Milestones</button> --}}
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="overview-pane" role="tabpanel">

                                <div class="row">
                                    <!-- Left: Description Card -->
                                    <div class=" col-lg-8">
                                        <div class="card mb-4 shadow-sm rounded-4">
                                            <div class="card-body">
                                                <div class="post-div mb-3">
                                                    <div class="row g-2">
                                                        <div class="col-12 d-flex justify-content-center">
                                                            @if ($project?->projectMedia?->youtube_embed_link)
                                                            <div class="w-100" style="height: 450px">
                                                                {!! $project->projectMedia->youtube_embed_link !!}
                                                            </div>
                                                            @else
                                                            <div class="w-100">
                                                                <img src="{{ asset('storage/' . $project->image) }}" alt="image"
                                                                    class="img-fluid img-thumbnail object-fit-cover w-100"
                                                                    style="height: 450px">
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class=" project-title mb-4 px-3 pt-3 d-flex align-items-center justify-content-between">
                                                    <h2 class="text-dark   fw-bold mb-1">
                                                        {{$project->project_name}}</h2>
                                                    <div class="fs-14">
                                                        <span class="badge bg-primary">Category:
                                                            {{$project?->projectCategory?->project_category_name}}</span> <br>
                                                        <span class="badge bg-secondary">Project ID: {{$project->project_code}}</span>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <span class="text-1 text-justify"> {!!$project?->projectDetail?->project_overview!!}</span>
                                                    @if ($project->keyPoints->isNotEmpty() || $project->keyPoints->count() > 0)
                                                    @foreach ($project->keyPoints as $keyPoint)
                                                    <div class="wrap s2">
                                                        <div class="tips">
                                                            <div class="wg-tips wow fadeInUp" data-wow-delay="0s">
                                                                <p class="caption fw-7 font-worksans">
                                                                    {{$keyPoint->title}}
                                                                </p>
                                                                <ul class="list">
                                                                    <li>
                                                                        <p>{{$keyPoint->description}}</p>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach

                                                    @endif
                                                    {{-- @if ($project?->projectDetail?->project_overview_check == 1)
                                                    <span>{!! $project->projectDetail->project_overview !!}</span>
                                                    @endif --}}
                                                    <div class="row mb-3">
                                                        <h5 class="mb-4 text-dark fw-semibold">Project Security Information</h5>
                                                        <div class="col-md-6">
                                                            <div class="d-grid gap-3">
                                                                @if ($project?->projectDetail?->projectDescSecurInfo)
                                                                @foreach ($project->projectDetail->projectDescSecurInfo as $securityInformation)
                                                                <div class="d-flex align-items-center p-3 bg-light rounded shadow-sm">
                                                                    <i class="bx bx-check-circle text-success me-2 fs-5"></i>
                                                                    <span
                                                                        class="fw-semibold text-dark">{{$securityInformation->projectSecurityInformation->name}}</span>
                                                                </div>
                                                                @endforeach
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            @if ($project?->projectMedia?->thumbnil_image)
                                                            <img src="{{ asset('storage/' . $project->projectMedia->thumbnil_image ) }}"
                                                                class="w-100 rounded" alt="">
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right: Investment Info -->
                                    @if ($project?->can_invest == 1)
                                    <div class="col-lg-4 col-12 mt-4 mt-lg-0">
                                        <div id="fixed-right-sidebar" class="">

                                            <div class="details-card card  pt-0 pb-0 shadow-sm rounded">
                                                <div class="card-header">
                                                    <h4 class="fw-semibold  text-light text-center">Details of {{$project->project_name}}</h4>

                                                </div>
                                                <div class="card-body">
                                                    <div class="row text-secondary g-2 info-row">
                                                        <div class="border border-dashed bg-white rounded ps-0 p-2 m-0">
                                                            <div class="d-flex align-items-center justify-content-between">
                                                                <div class="d-flex align-items-center">
                                                                    <span
                                                                        class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                                                                    <div class="text-start">
                                                                        <p class="project-semi-title-3">Investment Goal</p>
                                                                        <p class="project-semi-title-3 mt-2">
                                                                            {{ $project?->investment_goal ?? '0' }}<span class="fs-10">
                                                                                BDT</span></p>
                                                                        <a
                                                                            class="btn custom-bg-success-2 px-3 p-1 m-0 mt-2 expense-title-1 w-100 text-white">
                                                                            <span class="fs-12 fw-300 me-2">Collected:
                                                                            </span>{{number_format(($project?->projectInvestment?->sum('amount')
                                                                            ?? 0),2)}}
                                                                            <span class="fs-10">BDT</span>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                @php
                                                                $percentage = round((($project?->projectInvestment?->sum('amount') ?? 0) /
                                                                (($project->investment_goal?? 1))) * 100);
                                                                @endphp
                                                                <div role="progressbar" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"
                                                                    style="--value:{{ $percentage }}"></div>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                                            <strong>Business Type:</strong>
                                                            <span>{{ $project?->businessType?->name ?? 'N/A'}}</span>
                                                        </div>
                                                        <div class="col-12 border-bottom pb-2">
                                                            <div class="row">
                                                                <div class="col-6 d-flex justify-content-between">
                                                                    <strong>Investment Time:</strong>
                                                                    <span class="remaining-days"
                                                                        data-start-date="{{ $project->project_start_date }}"
                                                                        data-opportunity-days="{{ $project->investment_opportunity_days ?? '0' }}">
                                                                        Calculating...
                                                                    </span>
                                                                </div>
                                                                <div class="col-6 d-flex justify-content-between">
                                                                    <strong>Duration:</strong>
                                                                    <span>{{ $project?->project_duration_viewer ?
                                                                        $project->project_duration_viewer . '' : 'N/A' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                                            <strong>Investment Goal:</strong>
                                                            <span>{{ number_format((float)( $project?->investment_goal ?? 0), 2) }}/=
                                                            </span>
                                                        </div>
                                                        <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                                            <strong>Min. Investment:</strong>
                                                            <span>{{ number_format((float)( $project?->min_investment_amount ?? 0), 2) }}/=
                                                            </span>
                                                        </div>
                                                        <div class="col-12 border-bottom pb-2">
                                                            <div class="row">
                                                                <div class="col-6 d-flex justify-content-between">
                                                                    <strong>Raised:</strong> <span>
                                                                        {{ number_format((float)( $project?->projectInvestment?->sum('amount')
                                                                        ?? 0), 2) }}/=
                                                                    </span>
                                                                </div>
                                                                <div class="col-6 d-flex justify-content-between">
                                                                    <strong>In Waiting:</strong> <span>
                                                                        {{ number_format((float)($project?->investment_goal ?? 0) -
                                                                        (float)($project?->projectInvestment?->sum('amount') ?? 0), 2) }}/=
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                                            <strong>Projected:</strong> <span>{{ $project?->projected ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="col-12 border-bottom pb-2">
                                                            <div class="row">
                                                                <div class="col-6 d-flex justify-content-between">
                                                                    <strong>ROI:</strong>
                                                                    <span>Annually {{ $project?->annual_roi ?? '0' }}%</span>
                                                                </div>
                                                                <div class="col-6 d-flex justify-content-between">
                                                                    <strong>Status:</strong>
                                                                    <span class="text-success fw-semibold">{{ $project->status ? 'Running' :
                                                                        'Inactive' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                            </div>
                            <div class="tab-pane fade" id="tasks-pane" role="tabpanel">
                                <div class="card-header project-details-card-header p-2 px-3 bg-white">
                                    <div class="d-flex align-items-center">
                                        <h4 class="project-details-card-header-title mb-0"><i class='bx bx-purchase-tag-alt bx-tada'></i> Manage Tasks</h4>
                                        <div class="ms-auto d-flex align-items-center table-top-head">

                                            <a class="me-1" data-bs-toggle="tooltip" data-bs-placement="top" href="{{ route('projects.investors.pdf', ['project' => $project->id]) }}"
                                                target="_blank" title="Export PDF" style="background: rgba(21, 94, 239, 0.1);">
                                                <img src="{{asset('admin/assets/img/pdf.png')}}" alt="img"> Download list
                                            </a>

                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                <table id="tasks-table" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th style="width:5%;">#</th>
                                            <th>Investor</th>
                                            <th>Investment Date</th>
                                            <th>Amount</th>
                                            <th class="text-center">Invoice</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($project?->projectInvestment as $investment)
                                        <tr data-investment-id="{{ $investment?->id ?? 'N/A' }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <a href="{{ route('investor.details', $investment?->investor?->id) }}" class="link-lg">{{ $investment?->investor?->name ?? 'N/A' }}</a>
                                                <p class="pt-1 link-sm"><b>Investor ID:</b> <span class="text-dark">({{ $investment?->investor?->investor_id ?? 'N/A' }})</span></p>
                                            </td>
                                            <td>
                                                <p class="sub-title-xs">{{ Carbon\Carbon::parse($investment?->investment_date)->timezone('Asia/Dhaka')->format('d M, Y') }}</p>
                                            </td>
                                            <td>
                                                <div class="form-group mb-0 pb-0">
                                                    <input type="text" disabled class="custom-status-input" value="{{ $investment?->amount ?? 0 }}">
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                {{-- <a href="#" class="action-btn-success me-1" data-bs-toggle="modal" data-bs-target="#clientDetailsModal" title="View"><i class="bx bx-show-alt"></i></a> --}}
                                                <a href="{{route('invoice.pdf', $investment?->invoice_no??null)}}" title="Download" style="background: rgba(21, 94, 239, 0.1);"
                                                    download class="action-btn-success me-1" title="Download Invoice"
                                                    ><i class='bx bx-download'></i></a>

                                            </td>
                                        </tr>
                                        @empty
                                            <p>No Investments Found</p>
                                        @endforelse

                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- row end -->
    </div>
</div>
@endsection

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

    $(document).ready(function () {
        const $input = $("input[name='invest_amount']");
        const $select = $("#investment_media");

        const originalMin = parseFloat($input.attr("min"));
        const originalMax = parseFloat($input.attr("max"));

        $select.on("change", function () {
            const selected = $(this).val();

            if (selected === "1") {
                // Wallet selected - enable min/max
                $input.attr("min", originalMin);
                $input.attr("max", originalMax);

                $input.on("change", validateInput);
            } else {
                // SurjoPay selected - remove min/max
                $input.removeAttr("min");
                $input.removeAttr("max");

                $input.off("change", validateInput); // remove validation
            }
        });

        function validateInput() {
            const val = parseFloat($input.val());
            if (val < originalMin) {
                $input.val(originalMin);
            } else if (val > originalMax) {
                $input.val(originalMax);
            }
        }
    });

</script>
@endpush
