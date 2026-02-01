<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        @page {
            margin: 40px 40px;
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
        .header-title {
            font-size: 40px;
            color: #4f8929;
            font-weight: bold;
            text-align: right;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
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
            position: fixed;
            bottom: 0;
            width: 100%;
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
            <img src="{{ public_path('storage/' . ($setting?->growup_invoice_logo ?? 'default-logo.png')) }}" alt="" style="width: 250px; height: auto;">
        </td>
        <td style="width: 400px;"></td>
        <td>
            <span class="header-title text-right">INVOICE</span>
            <table class="no-border invoice-part" style="width: 100%; margin-top: 20px; font-size: 12px;">
                <tr>
                    <td class="invoice-no-date">Date:</td>
                    <td class="invoice-no-date text-left">{{ \Carbon\Carbon::parse($transaction->date ?? $invoice?->investment?->investment_date?? $invoice?->created_at ?? now())->format('d M, Y') }}</td>
                </tr>
                <tr>
                    <td class="invoice-no-date">Invoice No:</td>
                    <td class="invoice-no-date text-left" style="font-size: 14px; font-weight: bold">{{ $transaction->invoice_no ?? '--' }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table style="width: 100%;">
    <tr>
        <td style="width: 70%;"></td>
        <td style="width: 30%; text-align: right; font-size: 12px;">
            <strong>Status:</strong>
            <span style="color: #f39c12;">
              @if ($transaction->type === 'deposit')
                {{ ucfirst($transaction?->depositRequest?->status ?? 'pending') }}
              @elseif ($transaction->type === 'withdraw')
                {{ ucfirst($transaction?->withdrawRequest?->status ?? 'pending') }}
              @elseif ($transaction->type === 'recharge')
                Recharged
              @elseif ($transaction->type === 'investment')
                Invested
              @elseif ($transaction->type == 'project_roi' || $transaction->type == 'project_capital_back_to_wallet')
                Approved
              @else
                ---
              @endif
            </span>
        </td>
    </tr>
</table>

<!-- From & To -->
<div class="invoice-info-section" style="clear: both; width: 100%;">
    <div style="float: left; width: 48%; margin-right: 10px;">
        <h4 style="color: #4f8929;">Invoice From</h4>
        <div class="title-border company-info" style="border-radius: 10px; height: 110px;">
            <h4>{{ $setting->company_name ?? '---' }}</h4>
            <p>{{ $setting->address ?? '---' }}</p>
            <p><b>Phone:</b> {{ $setting?->contact_no ?? '---' }}</p>
            <p><b>Email:</b> {{ $setting?->email ?? '---' }}</p>
            <p><b>Web:</b> {{ $setting?->website ?? '---' }}</p>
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
<div style="clear: both;"></div>

<!-- Items -->
<table class="bordered">
    <thead>
    <tr>
        <th class="text-center " style="width:5%; background-color: #4f8929; color: #fff;"><b>Sl.</b></th>
        <th class="text-center" style="background-color: #4f8929; color: #fff;"><b>TX ID</b></th>
        <th class="text-center" style="width:15%; background-color: #4f8929; color: #fff;"><b>Type</b></th>
        <th class="text-center" style="width:30%; background-color: #4f8929; color: #fff;">
            <b>@if ($transaction->type === 'investment') Project @else Method @endif</b>
        </th>
        <th class="text-center" style="width:15%;background-color: #4f8929; color: #fff;"><b>Amount</b></th>
        <th class="text-center" style="width:15%;background-color: #4f8929; color: #fff;"><b>Status</b></th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td class="text-center">01</td>
        <td>{{ $transaction->trx_id ?? '---' }}</td>
        <td class="text-center">
            @if ($transaction->type == 'deposit') Deposit
            @elseif ($transaction->type == 'recharge') Recharge
            @elseif ($transaction->type == 'withdraw') Withdraw
            @elseif ($transaction->type == 'investment') Investment
            @elseif ($transaction->type == 'project_roi') ROI
            @elseif ($transaction->type == 'project_capital_back_to_wallet') Capital Back
            @else Transaction
            @endif
        </td>
        <td class="text-center">
             @if ($transaction->type == 'deposit')
                {{ ucfirst($transaction?->depositRequest?->payment_method ?? '---') }}
              @elseif ($transaction->type == 'withdraw')
                {{ ucfirst($transaction?->withdrawRequest?->send_money_mobile_media ?? '---') }}
                @if ($transaction?->withdrawRequest?->send_money_mobile_media == 'bank')
                  <p>{{ $transaction?->withdrawRequest?->send_money_bank_info ?? '' }}</p>
                @elseif (in_array($transaction?->withdrawRequest?->send_money_mobile_media, ['bkash', 'nagad', 'rocket']))
                  <p>{{ $transaction?->withdrawRequest?->send_money_mob_number ?? '' }}</p>
                @endif
              @elseif ($transaction->type == 'recharge')
                Recharge from office
              @elseif ($transaction->type == 'investment')
                <span style="font-size: 12px; font-weight: bold;">{{ $transaction?->project?->project_name ?? '---' }}</span><br>
                <span style="font-size: 10px;">Start Date: {{ \Carbon\Carbon::parse($transaction?->project?->project_start_date)->format('d M, Y') ?? '---' }}</span><br>
                <span style="font-size: 10px;">Mature Date: {{ \Carbon\Carbon::parse($transaction?->project?->project_end_date)->format('d M, Y') ?? '---' }}</span>
              @elseif (in_array($transaction->type, ['project_roi', 'project_capital_back_to_wallet']))
                {{ $transaction?->project?->project_name ?? '---' }}<br>
                ({{ $transaction?->project?->project_code ?? '---' }})
              @else
                ----
              @endif
        </td>
        <td class="text-center">{{ number_format($displayAmount ?? 0, 2) }}</td>
        <td class="text-center">
          @if ($transaction->type === 'deposit')
            {{ ucfirst($transaction?->depositRequest?->status ?? 'pending') }}
          @elseif ($transaction->type === 'withdraw')
            {{ ucfirst($transaction?->withdrawRequest?->status ?? 'pending') }}
          @elseif ($transaction->type === 'recharge')
            Recharged
          @elseif ($transaction->type === 'investment')
            Invested
          @elseif (in_array($transaction->type, ['project_roi', 'project_capital_back_to_wallet']))
            Added to Wallet
          @else
            ---
          @endif
        </td>
    </tr>
    </tbody>
</table>

<!-- Notes -->
<div style="width: 50%; font-size: 10px;">
    @if ($transaction->note ?? false)
        <strong>Note:</strong> {{ $transaction->note }}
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
                    Address: {{ $setting->address ?? '---' }}
                </td>
                <td width="25%" valign="top" style="text-align: left;">
                    Phone: {{ $setting->contact_no ?? '---' }}
                </td>
                <td width="30%" valign="top" style="text-align: left;">
                    Website: {{ $setting->website ?? '---' }}
                </td>
            </tr>
        </table>
    </div>
</footer>

</body>
</html>

