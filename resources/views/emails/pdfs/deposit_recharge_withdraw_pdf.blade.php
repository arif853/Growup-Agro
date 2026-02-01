<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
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
        .invoice-no-date {
            padding: 0 !important;
        }
        .bordered td, .bordered th {
            border: 1px solid #ccc;
        }
        .bordered-pay {
            font-size: 10px !important;
        }
        .header-title {
            font-size: 40px;
            color: #4f8929;
            font-weight: bold;
            text-align: right;
        }
        .section-title {
            color: #4f8929;
            font-size: 12px;
            display: inline-block;
            font-style: italic;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .highlight {
            color: red;
            font-weight: bold;
        }
        .no-border td {
            border: none !important;
        }
        .small-text {
            font-size: 10px;
            color: #666;
        }
        .title-border {
            border: 1px solid #4f8929;
            padding: 10px;
        }
        .company-info {
            background-color: rgba(170, 189, 65, 0.4);
        }
        .footer {
            font-size: 12px;
            border-top: 1.5px solid #4f8929;
            margin-top: 20px;
        }
        footer {
            position: absolute;
            bottom: 0;
            width: 85%;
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
        .invoice-info-section p {
            margin: 5px 0px !important;
        }
        .invoice-info-section h4 {
            margin: 0px;
            margin-bottom: 8px;
        }
        .invoice-info-section {
            margin-bottom: 20px;
        }
        .payment-box {
            width: 45%;
            border: 1px solid #4f8929;
            border-radius: 10px;
            padding: 15px 20px;
            font-size: 12px;
        }
        .payment-row {
            width: 100%;
            margin-bottom: 8px;
            clear: both;
        }
        .payment-label {
            float: left;
            width: 60%;
        }
        .payment-value {
            float: right;
            width: 30%;
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
        .highlight {
            color: red;
            font-weight: bold;
        }
        .payment-divider {
            border-top: 1px solid #999;
            margin: 10px 0;
            clear: both;
        }
        .invoice-part{
            padding: 0px !important;
            margin: 0px !important;
        }
    </style>
</head>
<body>

<!-- Header -->
<table>
    <tr>
        <td class="text-left" style="width: 250px">
            <img src="{{ public_path('storage/' . ($setting?->growup_invoice_logo ?? 'default-logo.png')) }}" alt=""
            style="width: 250px; height: auto;">
        </td>
        <td style="width: 400px;"></td>
        <td>
            <span class="header-title text-right">INVOICE</span>
            <table>
                <tr>
                    <td class="invoice-no-date">Invoice No:</td>
                    <td class="invoice-no-date text-right">{{ $walletTransaction->invoice_no ?? '--' }}</td>
                </tr>
                <tr>
                    <td class="invoice-no-date">Date:</td>
                    <td class="invoice-no-date text-right">{{ \Carbon\Carbon::parse($walletTransaction->date ?? now())->format('d M, Y') }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table style="width: 100%;">
    <tr>
        <td style="width: 70%;">
        </td>
        <td style="width: 30%; text-align: right; font-size: 12px;">
            <strong>Status:</strong>
            <span style="color: #27ae60;">
                @if (in_array($walletTransaction->type, ['project_capital_back_to_wallet', 'project_roi']))
                    Completed
                @elseif ($deposit)
                    {{ ucfirst($deposit->status) }}
                @elseif ($withdraw)
                    {{ ucfirst($withdraw->status) }}
                @elseif ($investment)
                    Invested
                @else
                    Recharged
                @endif
            </span>
        </td>
    </tr>
</table>

<!-- From & To -->
<div class="invoice-info-section">
    <div style="float: left; width: 48%; margin-right: 10px;">
        <h4 style="color: #4f8929;">Invoice From</h4>
        <div class="title-border company-info" style="border-radius: 10px; height: 110px;">
            <h4>{{ $setting->company_name ?? '---' }}</h4>
            <p>{{ $setting->address ?? '---' }}</p>
            <p><b>Phone:</b> {{ $setting->contact_no ?? '---' }}</p>
            <p><b>Email:</b> {{ $setting->email ?? '---' }}</p>
            <p><b>Web:</b> {{ $setting->website ?? '---' }}</p>
        </div>
    </div>
    <div style="float: right; width: 48%;">
        <h4 style="color: #4f8929;">Invoice To</h4>
        <div class="title-border" style="border-radius: 10px; height: 110px;">
            <h4>Investor</h4>
            <p><b>{{ $investor->name ?? '---' }}</b></p>
            <p>{{ $investor->investor_code ?? '---' }}</p>
            <p><b>Phone:</b> {{ $investor->phone ?? '---' }}</p>
            <p><b>Email:</b> {{ $investor->email ?? '---' }}</p>
        </div>
    </div>
</div>

<!-- Items -->
<table class="bordered">
    <tr>
        <td class="text-center" style="width:5%; background-color: #4f8929;"><b>Sl.</b></td>
        <td class="text-center" style="background-color: #4f8929;"><b>TX ID</b></td>
        <td class="text-center" style="width:15%; background-color: #4f8929;"><b>Type</b></td>
        <td class="text-center" style="width:30%; background-color: #4f8929;"><b>
            @if ($walletTransaction?->project)
                Project
            @else
                Description
            @endif
        </b></td>
        <td class="text-center" style="width:15%;"><b>Amount</b></td>
        <td class="text-center" style="width:15%;"><b>
            @if (in_array($walletTransaction->type, ['project_capital_back_to_wallet', 'project_roi']))
                Completed
            @elseif ($deposit)
                {{ ucfirst($deposit->status) }}
            @elseif ($withdraw)
                {{ ucfirst($withdraw->status) }}
            @else
                Recharged
            @endif
        </b></td>
    </tr>
    <tr>
        <td class="text-center">01</td>
        <td>
            {{ $walletTransaction->trx_id ?? '---' }}
        </td>
        <td class="text-center">
            @if ($walletTransaction->type === 'deposit')
                Deposit
            @elseif ($walletTransaction->type === 'recharge')
                Recharge
            @elseif ($walletTransaction->type === 'withdraw')
                Withdraw
            @elseif ($walletTransaction->type === 'project_capital_back_to_wallet')
                Capital Return
            @elseif ($walletTransaction->type === 'project_roi')
                ROI Return
            @elseif ($walletTransaction->type === 'investment')
                Investment
            @else
                Transaction
            @endif
        </td>
        <td class="text-center">
            @if ($walletTransaction?->project)
                <strong>{{$walletTransaction?->project?->project_name ?? '---'}}</strong>
                <div style="font-size: 9px; color: #666;">{{$walletTransaction?->project?->project_code ?? '---'}}</div>
            @else
                {{ $walletTransaction->note ?? '---' }}
            @endif
        </td>
        <td class="text-center">
            {{ number_format($walletTransaction->amount ?? 0, 2) }}
        </td>
        <td class="text-center" style="color: #27ae60;">
            @if (in_array($walletTransaction->type, ['project_capital_back_to_wallet', 'project_roi']))
                Completed
            @elseif ($deposit)
                {{ ucfirst($deposit->status) }}
            @elseif ($withdraw)
                {{ ucfirst($withdraw->status) }}
            @elseif ($investment)
                Invested
            @else
                Recharged
            @endif
        </td>
    </tr>
</table>

<!-- Notes & Terms -->
<br><br>
<div style="width: 50%; font-size: 10px;">
    @if ($walletTransaction->note ?? false)
        <strong>Note:</strong> {{ $walletTransaction->note }}
    @elseif ($withdraw->note?? false)
        <strong>Note:</strong> {{ $withdraw->note }}
    @endif
</div>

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
        <table width="100%" cellspacing="0" cellpadding="5">
            <tr>
                <td width="45%" valign="top" style="text-align: left;">
                    {{-- <img src="{{ public_path('admin/assets/img/location-icon.png') }}" height="20" alt="Location Icon"> --}}
                    Address:
                    {{ $setting->address ?? '---' }}
                </td>
                <td width="25%" valign="top" style="text-align: left;">
                    {{-- <img src="{{ public_path('admin/assets/img/call-icon.png') }}" height="20" alt="Phone Icon"> --}}
                    Phone:
                    {{ $setting->contact_no ?? '---' }}
                </td>
                <td width="30%" valign="top" style="text-align: left;">
                    Website:
                    {{ $setting->website ?? '---' }}
                </td>
            </tr>
        </table>
    </div>
</footer>

</body>
</html>
