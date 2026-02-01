@extends('layouts.investor')
@section('title', 'Investment Certificate')

@push('styles')
<style>
    .certificate {
        background: #fff url("{{ asset('images/certificate-bg.png') }}") no-repeat center;
        background-size: cover;
        border: 10px solid #d4af37;
        padding: 40px;
        font-family: 'Times New Roman', serif;
        position: relative;
        min-height: 480px;
        margin-top: 20px;
    }
    .certificate h2 {
        font-size: 28px;
        font-weight: bold;
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }
    .certificate h4 {
        text-align: center;
        font-style: italic;
        margin-bottom: 30px;
        color: #666;
    }
    .certificate .gold-text {
        color: #d4af37;
        font-weight: bold;
    }
    .certificate .seal {
        position: absolute;
        bottom: 20px;
        right: 20px;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, #d4af37 0%, #b8860b 80%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        border: 4px solid #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    .certificate .certificate-footer {
        position: absolute;
        bottom: 20px;
        left: 40px;
        font-size: 14px;
        color: #666;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="certificate">
        <h2>Certificate of Investment</h2>
        <h4>This is to certify that</h4>
        <p class="gold-text" style="font-size:20px;">{{ auth()->user()->name }}</p>
        <p>has invested in the project:</p>
        <p class="gold-text">{{ $project->project_name }}</p>
        <p>Business Type: <strong>{{ $project?->businessType?->name ?? 'N/A' }}</strong></p>
        <p>Investment Amount:
            <strong>{{ number_format($project?->projectInvestment?->sum('amount') ?? 0, 2) }}/=</strong>
        </p>
        <p>Start Date: {{ \Carbon\Carbon::parse($project->project_start_date)->format('d M, Y') }}</p>
        <p>End Date: {{ \Carbon\Carbon::parse($project->project_end_date)->format('d M, Y') }}</p>
        <p>Annual ROI: {{ $project->annual_roi ?? '0' }}%</p>
        <div class="seal">APPROVED</div>
        <div class="certificate-footer">
            Issued on: {{ now()->format('d M, Y') }}
        </div>
    </div>
</div>
@endsection
