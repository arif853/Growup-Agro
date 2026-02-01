<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Investment Invoice</title>
    <style>
        @page {
            margin: 40px 60px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #000000;
            position: relative;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        td {
            padding: 8px;
            vertical-align: top;
        }
        .bordered td, .bordered th {
            border: 1px solid #ccc;
        }
        .header-title {
            font-size: 40px;
            color: #4f8929;
            font-weight: bold;
            text-align: right;
        }
        .title-border {
            border: 1px solid #4f8929;
            padding: 10px;
            border-radius: 10px;
        }
        .company-info {
            background-color: #f0f5e9;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer {
            font-size: 12px;
            border-top: 1.5px solid #4f8929;
            margin-top: 20px;
            padding-top: 10px;
        }
        footer {
            position: fixed;
            bottom: 0;
            left: 60px;
            right: 60px;
            height: 50px;
        }
        .signature-block {
            position: fixed;
            bottom: 60px;
            right: 20px;
            text-align: right;
            font-size: 10px;
        }

        .images-container {
            position: relative;
            height: 70px; /* a little taller to fit */
            width: 70px;
            margin-bottom: 5px;
            margin-left: 50px
        }

        .images-container .signature {
            position: absolute;
            bottom: 10px;  /* lift above the line */
            right: 40px;   /* adjust closer to the seal */
            width: 120px;
            height: auto;
            z-index: 2; /* bring signature above seal */
        }

        .images-container .seal {
            position: absolute;
            bottom: 0;
            right: 100px;
            width: 80px;
            height: auto;
            z-index: 1; /* seal behind signature */
        }

        .signature-line {
            display: block;
            margin-top: 90px; /* push line below the images */
        }
        .info-section h4 {
            margin: 0 0 8px 0;
            color: #4f8929;
        }
        .info-section p {
            margin: 2px 0;
        }
        .info-container {
             margin-bottom: 20px;
             display: block;
             clear:both;
        }
    </style>
</head>
<body>

<!-- Header: Logo, Invoice Title, Date -->
<table>
    <tr>
        <td>
            {{-- Assuming $setting is fetched from a View Composer or passed globally --}}
            @if(isset($setting) && $setting->growup_invoice_logo)
                <img src="{{ public_path('storage/' . $setting->growup_invoice_logo) }}" alt="Company Logo" style="width: 200px; height: auto;">
            @else
                <h2 style="color: #4f8929;">{{ config('app.name') }}</h2>
            @endif
        </td>
        <td class="text-right">
            <span class="header-title">INVOICE</span><br><br>
            <span><strong>Invoice No:</strong> {{ $investment->invoice_no ?? '--' }}</span><br>
            <span><strong>Invoice Date:</strong> {{ \Carbon\Carbon::parse($investment->project->project_end_date)->format('d M, Y') }}</span>
        </td>
    </tr>
</table>

<!-- Status Bar -->
<table style="width: 100%;">
    <tr>
        <td style="width: 70%;"></td>
        <td style="width: 30%; text-align: right; font-size: 12px;">
            <strong>Status:</strong> <span style="color: #27ae60; font-weight: bold;">Capital Returned</span>
        </td>
    </tr>
</table>

<!-- From & To Information -->
<div class="info-container">
    <div style="float: left; width: 48%;" class="info-section">
        <h4>Invoice From</h4>
        <div class="title-border company-info" style="height: 110px;">
            {{-- Assuming $setting is available --}}
            <h4>{{ $setting->company_name ?? config('app.name') }}</h4>
            <p>{{ $setting->address ?? 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $setting->contact_no ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $setting->email ?? 'N/A' }}</p>
        </div>
    </div>
    <div style="float: right; width: 48%;" class="info-section">
        <h4>Invoice To</h4>
        <div class="title-border" style="height: 110px;">
            <h4>{{ $investor->name ?? '---' }}</h4>
            <p><strong>Investor ID:</strong> {{ $investor->investor_code ?? '---' }}</p>
            <p><strong>Phone:</strong> {{ $investor->phone ?? '---' }}</p>
            <p><strong>Email:</strong> {{ $investor->email ?? '---' }}</p>
        </div>
    </div>
</div>
<div style="clear:both;"></div>

<!-- Items Table -->
<h4 style="color: #4f8929; margin-top: 20px;">Investment Details</h4>
<table class="bordered">
    <thead>
        <tr style="background-color: #4f8929; color: #fff;">
            <th class="text-center" style="width:5%;">Sl.</th>
            <th class="text-center" style="width:45%;">Project Name</th>
            <th class="text-center" style="width:25%;">Transaction ID</th>
            <th class="text-center" style="width:25%;">Returned Amount (BDT)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="text-center">01</td>
            <td>
                <span style="font-size: 12px; font-weight: bold;">{{ $investment?->project?->project_name ?? '---' }}</span><br>
                {{-- ({{ $transaction?->project?->project_code ?? '---' }}) <br> --}}
                <span style="font-size: 10px;">Start Date: {{ Carbon\Carbon::parse($investment?->project?->project_start_date)->format('d M, Y') ?? '---' }}</span>
                    <br>
                <span style="font-size: 10px;">Mature Date: {{ Carbon\Carbon::parse($investment?->project?->project_end_date)->format('d M, Y') ?? '---' }}</span>
            </td>
            <td class="text-center">{{ $walletTransaction->trx_id ?? '---' }}</td>
            <td class="text-right" style="font-weight: bold;">{{number_format($capitalreturn, 2)}}</td>
        </tr>
    </tbody>
</table>

<!-- Total Section -->
<table style="width: 100%; margin-top: 20px;">
    <tr>
        <td style="width: 60%;">
            {{-- <strong>Payment Method:</strong>
            <span style="text-transform: capitalize;">{{ $investment->investment_media === 1 ? 'By Wallet' : 'By Payment Gateway'}}</span> --}}
        </td>
        <td style="width: 40%;" class="text-right">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="text-align: right; padding: 5px; font-weight: bold;">Total Cpital Returned:</td>
                    <td style="text-align: right; padding: 5px; font-weight: bold;">
                        {{number_format($capitalreturn, 2)}}
                        {{-- {{ number_format($investment->roiShowings->sum('roi_amount'), 2) }} BDT --}}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>


<!-- Signature -->
<div class="signature-block">
    <div class="images-container">
        @if ($setting->authority_signature)
            <img class="signature" src="{{ public_path('storage/' . ($setting?->authority_signature ?? '')) }}" alt="Signature">
        @endif
        <img class="seal" src="{{ public_path('seal.png')}}" alt="Seal">
    </div>
    <span class="signature-line">__________________________________</span><br>
    <span class="small-text">Signature of Authorized Signatory</span>
</div>

<!-- Footer -->
<footer>
    <div class="footer">
        <table width="100%">
            <tr>
                <td><strong>Address:</strong> {{ $setting->address ?? '---' }}</td>
                <td><strong>Phone:</strong> {{ $setting->contact_no ?? '---' }}</td>
                <td><strong>Website:</strong> {{ $setting->website ?? '---' }}</td>
            </tr>
        </table>
    </div>
</footer>

</body>
</html>

