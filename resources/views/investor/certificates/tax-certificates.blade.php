@extends('layouts.investor')
@section('title', 'Investment Certificates')

@push('styles')
<style>
    body {
        background: #f5f5f5;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .certificate-wrapper {
        background: #fff;
        padding: 40px;
        position: relative;
        box-sizing: border-box;
        width: 100%;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .certificate-header {
        text-align: center;
        margin-bottom: 25px;
    }

    .certificate-header h2 {
        margin: 0;
        font-size: 26px;
        color: #198754;
        letter-spacing: 1px;
    }

    .certificate-header small {
        font-size: 14px;
        color: #555;
    }

    .certificate-body {
        text-align: center;
        margin-bottom: 25px;
    }

    .certificate-body p {
        font-size: 16px;
        margin: 6px 0;
    }

    .investor-name {
        font-weight: bold;
        font-size: 20px;
        color: #198754;
    }

    .certificate-table {
        width: 100%;
        margin-top: 20px;
        font-size: 14px;
    }

    .certificate-table th,
    .certificate-table td {
        padding: 10px;
        text-align: center;
    }

    .certificate-table th {
        background: #e9f5ec;
        color: #198754;
        font-weight: 600;
    }

    .certificate-table tfoot {
        background: #d4edda;
        font-weight: bold;
    }

    .seal {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 3px solid #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #198754;
        font-weight: bold;
        text-align: center;
        font-size: 12px;
    }

    .certificate-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
        font-size: 13px;
        color: #555;
        flex-wrap: wrap;
    }

    .download-bar {
        margin-top: 20px;
        text-align: right;
    }

    .btn-download {
        background: #198754;
        color: #fff;
        padding: 8px 15px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 14px;
    }

    .btn-download:hover {
        background: #146c43;
        color: #fff;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .certificate-wrapper {
            padding: 30px;
        }

        .certificate-table th,
        .certificate-table td {
            padding: 8px;
            font-size: 13px;
        }

        .seal {
            width: 90px;
            height: 90px;
            font-size: 11px;
        }
    }

    @media (max-width: 768px) {
        .certificate-wrapper {
            margin: 15px auto;
            padding: 25px;
        }

        .certificate-body p {
            font-size: 15px;
        }

        .investor-name {
            font-size: 18px;
        }

        .certificate-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }

    @media (max-width: 576px) {
        .certificate-wrapper {
            padding: 20px;
        }

        .certificate-header h2 {
            font-size: 22px;
        }

        .certificate-table th,
        .certificate-table td {
            font-size: 12px;
            padding: 6px;
        }

        .btn-download {
            padding: 6px 12px;
            font-size: 13px;
        }

        .seal {
            width: 80px;
            height: 80px;
            font-size: 10px;
        }
    }

    /* Accordion Styles */
    .accordion-item {
        border: 1px solid #d4edda;
        border-radius: .5rem !important;
        overflow: hidden;
        background-color: #fff;
    }

    .accordion-item:not(:first-of-type) {
        border-top: 1px solid #d4edda;
    }

    .accordion-button {
        font-size: 1.1rem;
        font-weight: 600;
        color: #198754;
        background-color: #f8f9fa;
    }

    .accordion-button:not(.collapsed) {
        color: #146c43;
        background-color: #e9f5ec;
        box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.05);
    }

    .accordion-button:focus {
        box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
        border-color: #d4edda;
    }

    .accordion-button::after {
        filter: brightness(0) saturate(100%) invert(48%) sepia(52%) saturate(482%) hue-rotate(103deg) brightness(96%) contrast(92%);
    }

    .accordion-body {
        padding: 0;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="accordion" id="certificateAccordion">
                    @forelse($certificates as $cert)
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="heading-{{ $loop->iteration }}">
                            <button class="accordion-button @if(!$loop->first) collapsed @endif" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse-{{ $loop->iteration }}"
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="collapse-{{ $loop->iteration }}">
                                Tax Certificate for Fiscal Year:
                                {{ \Carbon\Carbon::parse($cert['fiscal_year']['start'])->format('Y') }} –
                                {{ \Carbon\Carbon::parse($cert['fiscal_year']['end'])->format('Y') }}
                            </button>
                        </h2>
                        <div id="collapse-{{ $loop->iteration }}"
                            class="accordion-collapse collapse @if($loop->first) show @endif"
                            aria-labelledby="heading-{{ $loop->iteration }}" data-bs-parent="#certificateAccordion">
                            <div class="accordion-body">
                                <div class="certificate-wrapper">

                                    <div class="certificate-header">
                                        <h2>Tax Deduction Certificate</h2>
                                        <small>{{ config('app.name') }} | Fiscal Year:
                                            {{ \Carbon\Carbon::parse($cert['fiscal_year']['start'])->format('Y') }} –
                                            {{ \Carbon\Carbon::parse($cert['fiscal_year']['end'])->format('Y') }}</small>
                                    </div>

                                    <div class="certificate-body">
                                        <p>This is to certify that</p>
                                        <p class="investor-name">{{ auth()->user()->name }}</p>
                                        <p>has earned ROI from the projects completed during the fiscal year:</p>
                                    </div>

                                    <table class="certificate-table">
                                        <thead>
                                            <tr>
                                                <th style="text-align: left; ">Invoice No</th>
                                                <th style="width: 30%; text-align: left; ">Project Name</th>
                                                <th style="text-align: center; padding-right: 10px;">Total Investment</th>
                                                <th style="text-align: center; padding-right: 10px;">Project ROI (BDT)</th>
                                                <th style="text-align: center; padding-right: 10px;">Disbursement date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $totalInvestment = collect($cert['project_details'])->sum('total_investment');
                                                $totalROI = collect($cert['project_details'])->sum('roi_amount');
                                            @endphp
                                            @foreach($cert['project_details'] as $detail)
                                            <tr>
                                                <td style="text-align: left;">
                                                    {{ $detail['invoice_no'] ?? '--' }}
                                                </td>
                                                <td style="width: 30%; text-align: left; ">
                                                    {{ $detail['project']->project_name }}</td>

                                                <td style="text-align: center; padding-right: 10px;">
                                                    {{ number_format($detail['total_investment'], 2) }}</td>
                                                <td style="text-align: center; padding-right: 10px;">
                                                    {{ number_format($detail['roi_amount'], 2) }}</td>

                                                <td style="text-align: center;">
                                                    {{ \Carbon\Carbon::parse($detail['project']->project_end_date)->format('d M, Y') }}
                                                </td>
                                            </tr>

                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th style="width: 20%; text-align: right; padding-right: 10px;"></th>
                                                <th style=" text-align: center; padding-right: 10px;">Total</th>
                                                <th style="text-align: right; padding-right: 10px;">
                                                    {{ number_format($totalInvestment, 2) }}</th>
                                                <th style="text-align: right; padding-right: 10px;">
                                                    {{ number_format($totalROI, 2) }}</th>
                                                <th style="text-align: right; padding-right: 10px;"></th>

                                            </tr>
                                        </tfoot>
                                    </table>

                                    <div class="certificate-footer">
                                        <div>
                                            @php
                                                $issueDate = \Carbon\Carbon::parse($cert['fiscal_year']['end'])->addDay();
                                                $displayDate = $issueDate->isFuture() ? now() : $issueDate;
                                            @endphp

                                            <p>Issued on: {{ $displayDate->format('d M,Y') }}</p>

                                            <p>Authorized by: {{ config('app.name') }}</p>
                                        </div>
                                    </div>

                                    <div class="download-bar">
                                        <a href="{{ route('tax.certificate.download', ['fiscal_year_start' => $cert['fiscal_year']['start']->format('Y-m-d')]) }}"
                                            class="btn-download">
                                            <i class="fas fa-download"></i> Download PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <p>No certificates available.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
