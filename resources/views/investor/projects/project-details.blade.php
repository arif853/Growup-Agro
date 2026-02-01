@extends('layouts.investor')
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

    /* Fixed sidebar only on large screens */
    @media (min-width: 992px) {
        .custom-fixed-sidebar {
            position: fixed;
            top: 90px;
            /* adjust as needed */
            right: 30px;
            width: 25%;
            /* z-index: 1030; */
        }
    }

    @media (max-width: 991.98px) {
        .custom-fixed-sidebar {
            position: static;
            width: 100%;
        }
    }

    <style>.select2-dropdown {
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
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;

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

    .project-button-1 {
        background-color: #aecc00;
        border-radius: 0 17px 0 0;
        font-size: 15px;
        color: #fff;
        font-weight: 400;
        text-align: center;
        width: 48%;
        padding: 10px 0;
    }

    .project-button-2 {
        background-color: #348101;
        border-radius: 17px 0 0 0;
        font-size: 15px;
        color: #fff;
        font-weight: 400;
        text-align: center;
        width: 48%;
        padding: 10px 0;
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
</style>
@endpush

@section('content')
<div class="container">
    <div class="page-inner">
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
                <div id="fixed-right-sidebar" class="custom-fixed-sidebar">
                    <div class="card pt-3 shadow-sm rounded mb-3">
                        <div class="card-body d-flex align-items-center justify-content-between flex-wrap p-3 pt-0">
                            <div class="d-flex align-items-center">
                                <span class="avatar avatar-xl flex-shrink-0">
                                    @if (Auth::user()->image)
                                    <img src="{{ asset('storage/'.Auth::user()->image) }}" class="rounded-circle"
                                        alt="img">
                                    @else
                                    <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded-circle"
                                        alt="img">
                                    @endif
                                </span>
                                <div class="ms-3">
                                    <h3 class="mb-2 project-details-card-header-title">{{Auth::user()->name}}</h3>
                                    <p class="mb-0 expense-title-1">Your current balance:
                                        <span class="text-primary fw-bold">{{Auth::user()?->wallet?->balance}}
                                            BDT</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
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


                                {{-- <div class="col-12 border-bottom pb-2 d-flex justify-content-between">
                                    <strong>Projected:</strong> <span>{{ $project?->projected ?? 'N/A' }}</span>
                                </div> --}}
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
                            @if ($amountStatus)
                            <div class="d-flex justify-content-center mt-3">
                                <a href="#" class="btn btn-danger btn-sm w-50 rounded-pill fw-semibold fs-7"
                                    style="background: linear-gradient(135deg, #a72828, #882121); border: none;">
                                    Insufficiant Balance, Please Recharge
                                </a>
                            </div>
                            @endif
                        </div>

                        <div class="project-button-box mb-0 pb-0 d-flex justify-content-between align-items-center">
                            @if($investmentbtn)
                            <a href="#" class="project-button-1" data-bs-toggle="modal" data-bs-target="#add-project">
                                Invest Now
                            </a>
                            @endif
                            @if ($shurjopaybtn)
                            <a href="#" class="project-button-2 invest-now-button" data-bs-toggle="modal"
                                data-bs-target="#shurjopay-investment">
                                Invest With ShurjoPay
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div> <!-- row end -->

        {{-- normal modal --}}
        <div class="modal fade" id="add-project" tabindex="-1" aria-labelledby="addInvestmentTypeLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addInvestmentTypeLabel">Make Investment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('project.invest.wallet') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/' . $project->image) }}" alt="image"
                                            class="img-fluid img-thumbnail p-0" width="75">
                                        <div class="d-grid ms-2">
                                            <a href="#" class="">
                                                <p class="expense-title-1 mb-0">{{$project->project_name}}</p>
                                            </a>
                                            <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                <b>Category:</b> <span
                                                    class="text-dark">({{$project?->projectCategory?->project_category_name}})</span>
                                            </p>
                                            <p class="fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                <b>Project ID:</b> <span
                                                    class="text-dark">{{$project->project_code}}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border border-dashed bg-white rounded ps-0 p-2 m-0">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <span
                                                    class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                                                <div class="text-start">
                                                    <p class="project-semi-title-3">
                                                        Investment Goal : {{ $project?->investment_goal ?? '0' }} <span
                                                            class="fs-10">BDT</span></p>
                                                    <a
                                                        class="btn custom-bg-success-2 px-3 p-1 m-0 mt-2 expense-title-1 w-100 text-white">
                                                        <span class="fs-12 fw-300 me-2">Collected:
                                                        </span>
                                                        {{ $project?->projectInvestment?->sum('amount') ?? '0' }}
                                                        <span class="fs-10">BDT</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <input type="text" name="project_id" id="project_id" value="{{ $project->id }}"
                                    style="display: none">
                                <div class="col-6">
                                    <label for="invest_amount" class="form-label">Invest Amount</label>
                                    <input type="number" class="form-control" name="invest_amount"
                                        min="{{ $project?->min_investment_amount ?? '0' }}"
                                        value="{{ $project?->min_investment_amount ?? '0' }}">
                                </div>
                                <div class="col-6">
                                    <label for="investment_media" class="form-label">Investment Media</label>
                                    <select name="investment_media" class="form-control" id="investment_media" required>
                                        {{-- <option value="" disabled selected>--- Select ---</option> --}}
                                        <option value="1" selected>Wallet</option>
                                        {{-- <option value="2">SurjoPay</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <div class="modal-button-box">
                                    <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i
                                            class="bx bx-x bx-flashing"></i>
                                        Cancel</a>
                                    <button type="submit" class="submit-button-1"><i
                                            class="bx bx-upload bx-flashing"></i> Invest</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <style>
            .related-header {
                padding: 10px 0px;
                background: azure;
                border-radius: 8px;
                margin-bottom: 12px;
                border: 1px dashed;
                text-align: center;
            }
            .related-header h3{
                font-size: 24px;
                font-weight: 600;
                color: #000;
            }
        </style>
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="wg-tabs">
                    <div class="related-header">
                        <h3>Related Projects</h3>
                    </div>
                    <div class="row">
                        @foreach ($otherProjects as $otherProject)
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-4 item {{$otherProject?->investmentType?->parent_type ? $otherProject?->investmentType?->parent->id :$otherProject?->investmentType?->id }}">
                            <div class="box-portfolio style-3">
                                <!-- Project Type Display -->
                                <div>{{ $otherProject?->investment?->project_type ?? '' }}</div>

                                <!-- Image Section -->
                                <div class="image hover-item" style="height: 230px;">
                                    <img src="{{ asset('storage/' . $otherProject->image) }}"
                                        data-src="{{ asset('storage/' . $otherProject->image) }}"
                                        alt="{{ $otherProject->project_name }}" class="lazyload">

                                    <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                        {{$otherProject?->investmentType?->name ?? 'N/A'}}
                                    </span>

                                    <div class="content">
                                        <a href="{{ route('project.details', $otherProject->slug) }}"
                                            class="title fs-23 font-worksans fw-6 text-light">
                                            {{ $otherProject->project_name }}
                                        </a>
                                    </div>
                                </div>

                                <!-- Investment Info -->
                                <div class="content-2">
                                    <div
                                        class="subtotal d-flex justify-content-between align-items-center border-bottom ">
                                        <p class="text-main-2">Business type</p>
                                        <p class="total text-main-2">{{ $otherProject?->businessType?->name ?? 'N/A'}}
                                        </p>
                                    </div>

                                    <ul class="order-meta-list border-bottom">
                                        <li>
                                            <span class="text-small-2 text-uppercase">Investment Time:</span>
                                            <span class="fw-medium text-main-2 remaining-days"
                                                data-start-date="{{ $otherProject->project_start_date }}"
                                                data-opportunity-days="{{ $otherProject->investment_opportunity_days ?? '0' }}">
                                                Calculating...
                                            </span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">Project Duration:</span>
                                            <span class="fw-medium text-main-2">
                                                {{ $otherProject?->project_duration_viewer ?
                                                $otherProject->project_duration_viewer . '' : 'N/A' }}
                                            </span>

                                        </li>
                                    </ul>

                                    <ul class="order-meta-list border-bottom">
                                        <li>
                                            <span class="text-small-2 text-uppercase">Investment goal:</span>
                                            <span class="fw-medium text-main-2">{{
                                                number_format(($otherProject?->investment_goal ?? 0),2)}}/=</span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">Min. Investment:</span>
                                            <span class="fw-medium text-main-2">{{
                                                number_format(($otherProject?->min_investment_amount ?? 0),2)
                                                }}/=</span>
                                        </li>
                                    </ul>

                                    <ul class="order-meta-list border-bottom">
                                        <li>
                                            <span class="text-small-2 text-uppercase">Raised:</span>
                                            <span
                                                class="fw-medium text-main-2">{{number_format(($otherProject?->projectInvestment?->sum('amount')
                                                ?? 0),2)}}/=</span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">In waiting:</span>
                                            <span class="fw-medium text-main-2">{{
                                                number_format(($otherProject?->investment_goal ?? 0) -
                                                ($otherProject?->projectInvestment?->sum('amount') ?? 0), 2) }}/=</span>
                                        </li>
                                    </ul>

                                    {{-- <div
                                        class="subtotal d-flex justify-content-between align-items-center pt-1  border-bottom">
                                        <p class="text-main-2">Projected:</p>
                                        <p class="total text-main-2">{{ $otherProject?->projected ?? 'N/A' }}
                                        </p>
                                    </div> --}}

                                    <ul class="order-meta-list">
                                        <li>
                                            <span class="text-small-2 text-uppercase">ROI:</span>
                                            <span class="fw-medium text-main-2">Annually {{ $otherProject?->annual_roi
                                                ?? '0'
                                                }}%</span>
                                        </li>
                                        <li class="text-end">
                                            <span class="text-small-2 text-uppercase">Project status:</span>
                                            <span class="fw-medium text-main-2">
                                                {{ $otherProject->status ? 'Running' : 'Inactive' }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Buttons -->

                                <div
                                    class="project-button-box mb-0 pb-0 d-flex justify-content-between align-items-center">
                                    <a href="{{ route('investor.project-details', $otherProject->slug) }}"
                                        class="project-button-1">View Details</a>

                                    @if ($otherProject?->can_invest == 1)
                                    <a href="{{ route('investor.project-details', $otherProject->slug) }}"
                                        target="_blank" class="project-button-2 invest-now-button">Invest Now</a>
                                    @endif
                                </div>

                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        {{-- ShurjoPay modal --}}
        <div class="modal fade" id="shurjopay-investment" tabindex="-1" aria-labelledby="addInvestmentTypeLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addInvestmentTypeLabel">Make Investment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('project.invest.shurjopay.initiate') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/' . $project->image) }}" alt="image"
                                            class="img-fluid img-thumbnail p-0" width="75">
                                        <div class="d-grid ms-2">
                                            <a href="#" class="">
                                                <p class="expense-title-1 mb-0">{{$project->project_name}}</p>
                                            </a>
                                            <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                <b>Category:</b> <span
                                                    class="text-dark">({{$project?->projectCategory?->project_category_name}})</span>
                                            </p>
                                            <p class="fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                <b>Project ID:</b> <span
                                                    class="text-dark">{{$project->project_code}}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border border-dashed bg-white rounded ps-0 p-2 m-0">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <span
                                                    class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                                                <div class="text-start">
                                                    <p class="project-semi-title-3">
                                                        Investment Goal : {{ $project?->investment_goal ?? '0' }} <span
                                                            class="fs-10">BDT</span></p>
                                                    <a
                                                        class="btn custom-bg-success-2 px-3 p-1 m-0 mt-2 expense-title-1 w-100 text-white">
                                                        <span class="fs-12 fw-300 me-2">Collected:
                                                        </span>
                                                        {{ $project?->projectInvestment?->sum('amount') ?? '0' }}
                                                        <span class="fs-10">BDT</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <input type="hidden" name="project_id" id="project_id" value="{{ $project->id }}">
                                <div class="col-6">
                                    <label for="invest_amount" class="form-label">Invest Amount</label>
                                    <input type="number" class="form-control" name="invest_amount"
                                        min="{{ $project?->min_investment_amount ?? '0' }}"
                                        value="{{ $project?->min_investment_amount ?? '0' }}">
                                </div>
                                <div class="col-6">
                                    <label for="investment_media" class="form-label">Investment Media</label>
                                    <select name="investment_media" class="form-control" id="investment_media" required>
                                        {{-- <option value="" disabled selected>--- Select ---</option> --}}
                                        {{-- <option value="1" selected>Wallet</option> --}}
                                        <option value="2">ShurjoPay</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <div class="modal-button-box">
                                    <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i
                                            class="bx bx-x bx-flashing"></i>
                                        Cancel</a>
                                    <button type="submit" class="submit-button-1"><i
                                            class="bx bx-upload bx-flashing"></i> Pay Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
