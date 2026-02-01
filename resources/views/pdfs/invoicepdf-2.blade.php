<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        @page {
            margin: 40px 60px; /* top-bottom 20mm, left-right 15mm */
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

        .invoice-no-date{
            padding: 0 !important;
        }
        .bordered td, .bordered th {
            border: 1px solid #ccc;
        }
        .bordered-pay{
            font-size: 10px !important;
        }
        .header-title {
            font-size: 40px;
            color: #007bff;
            font-weight: bold;
            text-align: right;
        }
        .section-title {
            color: #007bff;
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
        .information td{
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }
        .title-border {
            border: 1px solid #007bff;
            padding: 10px;
        }
        /* .title-border p{
            padding-bottom: 200px !important;
        } */
        .company-info {
            background-color: #d9f7ff;
        }
        /* .title-border.address {
            padding: 200px!important;
        } */

        .footer {
            font-size: 12px;
            border-top: 1.5px solid #007bff;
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
            left: 60px;
            text-align: right;
            font-size: 10px;
        }
        .invoice-info-section p{
           margin: 5px 0px !important;
        }
        .invoice-info-section h4 {
            margin: 0px;
            margin-bottom: 8px;
        }
        .invoice-info-section{
            margin-bottom: 20px;
        }
        /* payment box */
        .payment-box {
            width: 45%;
            border: 1px solid #007bff;
            border-radius: 10px;
            padding: 15px 20px;
            font-family: Arial, sans-serif;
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

    </style>
</head>
<body>
<!-- Invoice Header -->
<table>
    <tr>
        <td class="text-left">
            <img src="{{ public_path('storage/' . ($setting?->growup_invoice_logo ?? 'default-logo.png')) }}" alt="" style="width: 200px; height: auto;">

        </td>
        <td style="width: 200px;"></td>
        <td class="text-right">
            <span class="header-title">INVOICE</span><br>
        </td>
    </tr>
    <tr>
        <td class="invoice-no-date"> </td>
        <td class="invoice-no-date"> </td>
        <td class="invoice-no-date">
            <table>
                <tr>
                    <td class="invoice-no-date">Invoice No:</td>
                    <td class="invoice-no-date text-right">{{ $transaction->invoice_no ?? '--' }}</td>
                </tr>
                <tr>
                    <td class="invoice-no-date">Invoice Date:</td>
                    <td class="invoice-no-date text-right">{{ \Carbon\Carbon::parse($transaction->date ?? $invoice?->investment?->investment_date?? $invoice?->created_at ?? now())->format('d M, Y') }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<!-- Invoice From and To -->
<div class="invoice-info-section" style="width: 100%; ">
    <div class="invoice-from" style="float: left; width: 48%; margin-right: 10px;">
        <h4 style="text-align: left; font-style: italic; color: #007bff;">Invoice From</h4>
        <div class="title-border company-info"  style="border-radius: 10px;  height: 110px;">
            <h4>{{ $setting->company_name ?? '---' }}</h4>
            <p>{{ $setting->address ?? '---' }}</p>
            <p><b>Phone:</b> {{ $setting?->contact_no ?? '---' }}</p>
            <p><b>Email:</b> {{ $setting?->email ?? '---' }}</p>
            <p><b>Web:</b> {{ $setting?->website ?? '---' }}</p>
        </div>
    </div>
     <div class="invoice-to" style="float: right; width: 48%;">
        <h4 style="text-align: left; font-style: italic; color: #007bff;">Invoice To</h4>
        <div class="title-border" style="border-radius: 10px;  height: 110px;">
            <p><b>{{ $investor->name ?? '---' }}</b></p>
            <p>{{ $investor->investor_code ?? '---' }}</p>
            <p><b>Phone:</b> {{ $investor->phone ?? '---' }}</p>
            <p><b>Email:</b> {{ $investor->email ?? '---' }}</p>
        </div>
    </div>
</div>


<!-- Item Table -->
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

<!-- Bank Details -->
<div style="width: 40%; font-size: 10px; font-family: Arial, sans-serif; margin-bottom: 20px; margin-left:20px">
    <div style="width: 50%; font-size: 10px;">
    @if ($transaction->note ?? false)
        <strong>Note:</strong> {{ $transaction->note }}
    @endif
</div>
</div>


<!-- Payment Schedule -->
<div class="payment-box">
    <div class="payment-row">
        <div class="payment-label bold">Total Payable Amount</div>
        <div class="payment-value bold">{{ number_format($invoice->totalwithvattax, 2) }}</div>
    </div>

    @foreach ($payemnts as $key => $payment)
        <div class="payment-row">
            <div class="payment-label">

                    {{ $key + 1 }}<sup>
                        @php
                            echo ['st','nd','rd'][$key] ?? 'th';
                        @endphp
                    </sup> Installment ({{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }})
            </div>
            <div class="payment-value">{{ number_format($payment->payment_amount, 2) }}</div>
        </div>
    @endforeach

    <div class="payment-row">
        <div class="payment-label">Commission</div>
        <div class="payment-value">{{ number_format($invoice->discount, 2) }}</div>
    </div>

    <div class="payment-row">
        <div class="payment-label bold">Total Paid</div>
        <div class="payment-value bold">{{ number_format($invoice->totalwithvattax - $subinvoice->due_amount, 2) }}</div>
    </div>

    <div class="payment-divider"></div>

    <div class="payment-row">
        <div class="payment-label highlight">Balance (Due)</div>
        <div class="payment-value highlight">{{ number_format($subinvoice->due_amount, 2) }}</div>
    </div>
</div>
<br>
<br>
<div  style="width: 50%; font-size: 10px;">
    @if ($invoice?->termsandcondition)
        <strong>Terms & Conditions: </strong>
        {{ $invoice?->termsandcondition }}<br><br>
    @endif

    @if ($invoice?->mainnote)
        <strong>Note: </strong>
        {{ $invoice?->mainnote }}
    @endif

</div>
<!-- Signature -->
<div class="signature-block">
    __________________________________<br>
    <span class="small-text">Signature of Authorized Signatory</span>
</div>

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
