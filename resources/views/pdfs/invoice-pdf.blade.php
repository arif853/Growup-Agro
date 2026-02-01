<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice - {{ $invoice->invoice_no }} - {{ $setting->company_name ?? 'GrowUp Agrotech Limited' }}</title>
    <style>
        /* --- MPDF COMPATIBILITY STYLES --- */
        body {
            margin: 0;
            background: #ECEFF3;
            color: #222;
            font-family: 'notosansbengali', system-ui, sans-serif; /* Use font name configured in mPDF */
            font-size: 13px;
            line-height: 1.55;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            position: relative; /* Crucial for absolute footer positioning */
            padding: 15mm;
            box-sizing: border-box;
        }

        .content-wrap {
            padding-bottom: 140px; /* Provides space for the absolute footer */
        }

        .topbar {
            height: 7px;
            background: linear-gradient(to right, #0A472E, #B9975B);
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #E6E8EB;
            padding-bottom: 16px;
            margin-bottom: 18px;
        }

        .brand-name { font-size: 26px; font-weight: 800; letter-spacing: .3px; color: #0A472E; line-height: 1.1; }
        .brand-sub { font-size: 11px; color: #666; letter-spacing: 1.2px; font-weight: 700; }
        .meta h1 { margin: 0; font-size: 24px; letter-spacing: .6px; }

        .chip { display: inline-block; font-size: 11px; font-weight: 700; padding: 6px 10px; border-radius: 999px; border: 1px solid #b7efc5; color: #137a34; background: #dcfce7; margin-top: 6px; }
        .chip-pending { display: inline-block; font-size: 11px; font-weight: 700; padding: 6px 10px; border-radius: 999px; border: 1px solid #FCD34D; color: #A16207; background: #FEF9C3; margin-top: 6px; }

        .meta-grid { margin-top: 8px; font-size: 12px; color: #666; }
        .meta-grid b { color: #222; }

        .card { border: 1px solid #E6E8EB; border-radius: 12px; padding: 12px 14px; height: 100%; }
        .section-title { margin: 0 0 6px; font-weight: 800; font-size: 12px; letter-spacing: .6px; color: #0A472E; border-bottom: 2px solid #B9975B; padding-bottom: 4px; display: inline-block; }
        .card p { margin: 2px 0; }
        .strong { font-weight: 800; color: #222; }

        .tbl-wrap { border: 1px solid #E6E8EB; border-radius: 12px; overflow: hidden; margin: 10px 0 18px; }
        table.items { width: 100%; border-collapse: collapse; }
        table.items thead th { padding: 12px 14px; background: #0A472E; color: #fff; text-align: left; font-size: 12px; letter-spacing: .3px; }
        table.items tbody td { padding: 12px 14px; vertical-align: top; border-top: 1px solid #E6E8EB; }

        .right { text-align: right; }
        .muted { color: #666; }

        .pill { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; border: 1px solid #FCD34D; color: #A16207; background: #FEF9C3; }
        .totals { border: 1px solid #E6E8EB; border-left: 4px solid #B9975B; border-radius: 12px; padding: 12px; }
        .grand { font-size: 18px; color: #0A472E; font-weight: 800; }
        .amount-words { margin-top: 8px; font-size: 12px; color: #666; }
        .qrbox { border: 1px dashed #E6E8EB; border-radius: 10px; padding: 10px; text-align: center; color: #666; }

        /* --- FOOTER STYLES --- */
        .footer {
            position: absolute;
            bottom: 15mm;
            left: 15mm;
            right: 15mm;
        }
        .signwrap { width: 100%; }
        .seal { width: 96px; height: 96px; }
        .signature { max-width: 170px; height: auto; margin-bottom: -6px; }
        .sign .line { border-top: 1px solid #333; padding-top: 6px; font-weight: 800; }
        .footbar { border-top: 2px solid #0A472E; padding-top: 8px; font-size: 11px; text-align: center; }
        .footbar span { padding: 0 10px; }
        .footbar b { color: #222; }

    </style>
</head>
<body>
    <div class="page">
        <div class="topbar"></div>

        <div class="content-wrap">
            <!-- Header -->
            <table class="header">
                <tr>
                    <td style="width: 50%; vertical-align: top;">
                        <table style="border-collapse: collapse;">
                            <tr>
                                <td style="vertical-align: middle;">
                                <img src="{{ public_path('storage/' . ($setting?->growup_invoice_logo ?? 'default-logo.png')) }}" alt=""
                                    style="width: 180px; height: auto;">
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 50%; vertical-align: top; text-align: right;" class="meta">
                        <h1>INVOICE</h1>
                        <div>
                            @if($transaction->status == 'completed')
                                <span class="chip" title="Payment status">● Confirmed</span>
                            @else
                                <span class="chip-pending" title="Payment status">● Pending</span>
                            @endif
                        </div>
                        <div class="meta-grid">
                            <table style="width: 100%; text-align: right; border-collapse: collapse;">
                                <tr><td style="padding: 2px;">No:</td><td style="text-align:right; padding: 2px;"><b>#{{ $invoice->invoice_no }}</b></td></tr>
                                <tr><td style="padding: 2px;">Date:</td><td style="text-align:right; padding: 2px;"><b>{{ \Carbon\Carbon::parse($invoice->created_at)->format('d M, Y') }}</b></td></tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- From / To -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 18px;">
                <tr>
                    <td style="width: 50%; padding-right: 9px; vertical-align: top;">
                        <div class="card">
                            <h3 class="section-title">BILLED FROM</h3>
                            <p class="strong">{{ $setting->company_name ?? 'GrowUp Agrotech Limited' }}</p>
                            <p>{{ $setting->company_address ?? 'Ambon Complex 99, Mohakhali C/A, Dhaka' }}</p>
                            <p>{{ $setting->company_phone ?? '+8801713269591' }}</p>
                            <p>{{ $setting->company_email ?? 'info@growupagro.tech' }}</p>
                        </div>
                    </td>
                    <td style="width: 50%; padding-left: 9px; vertical-align: top;">
                        <div class="card">
                            <h3 class="section-title">BILLED TO</h3>
                            <p class="strong">{{ $investor->name }}</p>
                            <p>Investor ID: {{ $investor->investor_id }}</p>
                            <p>{{ $investor->phone }}</p>
                            <p>{{ $investor->email }}</p>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Items -->
            <div class="tbl-wrap">
                <table class="items">
                    <thead>
                        <tr>
                            <th style="width:8%">#</th>
                            <th style="width:50%">Description</th>
                            <th style="width:22%">Transaction ID</th>
                            <th class="right" style="width:20%">Amount (BDT)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>01</td>
                            <td>
                                @switch($transaction->type)
                                    @case('investment')
                                        <div class="strong">{{ $transaction->projectReturn->investment->project->name ?? 'Project Investment' }}</div>
                                        <div class="muted" style="font-size:12px">
                                            Start Date: {{ \Carbon\Carbon::parse($transaction->projectReturn->investment->project->start_date)->format('d M, Y') ?? 'N/A' }}
                                            <br>
                                            Mature Date: {{ \Carbon\Carbon::parse($transaction->projectReturn->investment->project->mature_date)->format('d M, Y') ?? 'N/A' }}
                                        </div>
                                        @break
                                    @case('deposit')
                                        <div class="strong">Wallet Deposit</div>
                                        @break
                                    @case('withdraw')
                                        <div class="strong">Wallet Withdrawal</div>
                                        @break
                                    @case('recharge')
                                        <div class="strong">Wallet Recharge</div>
                                        @break
                                    @default
                                        <div class="strong">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</div>
                                @endswitch
                            </td>
                            <td>{{ $transaction->transaction_no }}</td>
                            <td class="right">{{ number_format($displayAmount, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Payment + Totals -->
            <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                    <td style="width: 50%; padding-right: 9px; vertical-align: top;">
                        <div class="card">
                            <h3 class="section-title">PAYMENT</h3>
                            <p class="strong">By Wallet</p>
                            <p class="muted">Reference: <b>{{ $transaction->reference ?? '—' }}</b></p>
                            <div style="margin-top:10px"><span class="pill">VAT Exempt (0%)</span></div>
                            <div style="margin-top:14px">
                                <h3 class="section-title">NOTES</h3>
                                <p class="muted">{{ $transaction->note ?? 'Thank you for your investment.' }}</p>
                            </div>
                        </div>
                    </td>
                    <td style="width: 50%; padding-left: 9px; vertical-align: top;">
                        <div class="totals">
                            <table style="width:100%">
                                <tr class="muted"><td>Subtotal</td><td class="right">{{ number_format($displayAmount, 2) }}</td></tr>
                                <tr class="muted"><td>VAT (0%)</td><td class="right">0.00</td></tr>
                                <tr><td colspan="2" style="padding-top: 10px; border-top:1px dashed #E6E8EB;"></td></tr>
                                <tr>
                                    <td class="grand">Total Investment</td>
                                    <td class="grand right">{{ number_format($displayAmount, 2) }} BDT</td>
                                </tr>
                            </table>
                            <div class="amount-words">Amount in words: <em>{{ $amountInWords }}</em></div>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Extras: Terms + QR -->
            <table style="width: 100%; border-collapse: collapse; margin-top:18px;">
                <tr>
                    <td style="width: 66%; padding-right: 9px; vertical-align: top;">
                        <div class="card">
                            <h3 class="section-title">TERMS</h3>
                            <ul style="margin:6px 0 0 16px; padding:0; line-height:1.6">
                                <li>This document is generated electronically and valid without signature.</li>
                                <li>Keep the Transaction ID for future reference.</li>
                            </ul>
                        </div>
                    </td>
                    <td style="width: 34%; padding-left: 9px; vertical-align: top;">
                        <div class="qrbox">
                            <div class="muted" style="margin-bottom:6px; font-weight:700">QR / Barcode</div>
                            @if(isset($qrCode) && $qrCode)
                                <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
        </div><!-- End Content Wrap -->

        <!-- Footer -->
        <div class="footer">
            <table class="signwrap">
                <tr>
                    <td style="width: 33%; text-align: left; vertical-align: bottom;">
                         @if(file_exists(public_path('seal.png')))
                            <img class="seal" src="{{ public_path('seal.png') }}" alt="Official Seal">
                         @endif
                    </td>
                    <td style="width: 34%;"></td>
                    <td style="width: 33%; text-align: center; vertical-align: bottom;" class="sign">
                        @if ($setting?->authority_signature && file_exists(public_path('storage/' . $setting->authority_signature)))
                            <img class="signature" src="{{ public_path('storage/' . $setting->authority_signature) }}" alt="Signature" style="width: 100px; height: auto;">
                        @endif
                        <div class="line">Authorized Signatory</div>
                    </td>
                </tr>
            </table>
            <div class="footbar" style="margin-top: 18px;">
                <span><b>Address:</b> {{ $setting->company_address ?? 'Ambon Complex 99, Mohakhali C/A, Dhaka' }}</span>
                <span><b>Phone:</b> {{ $setting->company_phone ?? '+8801713269591' }}</span>
                <span><b>Email:</b> {{ $setting->company_email ?? 'info@growupagro.tech' }}</span>
            </div>
        </div>
    </div>
</body>
</html>

