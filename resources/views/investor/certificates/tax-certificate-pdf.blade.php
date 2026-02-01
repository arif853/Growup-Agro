<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Tax Deduction Certificate</title>
<style>
    @page { margin: 30px 20px; }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 9pt; /* reduced from 10.5pt */
        color: #333;
        line-height: 1.4;
    }

    .certificate {
        height: 100%;
        border: 8px double #198754; /* slightly smaller border */
        padding: 20px 25px;
    }

    /* Header */
    .header {
        text-align: center;
        border-bottom: 2px solid #198754;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
    .header img {
        margin-bottom: 4px;
    }
    .header h1 {
        font-size: 18pt; /* reduced from 20pt */
        color: #198754;
        margin: 4px 0;
        text-transform: uppercase;
    }
    .header p {
        margin: 0;
        font-size: 10pt; /* reduced from 11pt */
        color: #444;
    }

    /* Certificate Body */
    .certificate-body {
        text-align: center;
        margin: 15px 0;
    }
    .certificate-body p {
        margin: 6px 0;
        font-size: 10pt; /* uniform body font size */
    }
    .investor-name {
        font-weight: bold;
        font-size: 12pt; /* reduced from 16pt */
        color: #198754;
        display: inline-block;
        padding: 1px 6px;
        margin: 8px 0;
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
        font-size: 8.5pt; /* reduced from 10pt */
    }
    th, td {
        border: 1px solid #ccc;
        padding: 4px 6px; /* slightly smaller padding */
    }
    th {
        background: #198754;
        color: #fff;
        text-transform: uppercase;
        font-size: 10pt; /* reduced */
    }
    tbody tr:nth-child(even) {
        background: #f9f9f9;
    }
    tfoot td {
        background: #eaf6ed;
        font-weight: bold;
        color: #198754;
        font-size: 10pt;
    }

    /* Footer */
    .footer {
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
        font-size: 10pt; /* reduced */
    }
    .signature-block {
        text-align: center;
        width: 100%;
    }
    .signature-line {
        border-bottom: 1px solid #333;
        margin: 1px auto 4px auto;
    }
    .signature-title {
        font-size: 9pt; /* reduced */
        color: #333;
    }
    table.header {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    table.header td {
        padding: 8px;
        vertical-align: top;
    }
    .no-border td {
        border: none !important;
    }
</style>
</head>
<body>
    <div class="certificate">

        <!-- Header -->
        <table class="header no-border">
            <tr>
                <td class="text-left" style="width: 250px">
                    <img src="{{ public_path('storage/' . ($setting?->growup_invoice_logo ?? 'default-logo.png')) }}" alt=""
                    style="width: 250px; height: auto;">
                </td>
                <td style="width: 200px;"></td>
                <td class="text-left">
                    <div class="title-border company-info" style="border-radius: 10px; height: 110px; text-align: left; padding: 10px;">
                        <h4>{{ $setting->company_name ?? '---' }}</h4>
                        <p>{{ $setting->address ?? '---' }}</p>
                        <p><b>Phone:</b> {{ $setting?->contact_no ?? '---' }}</p>
                        <p><b>Email:</b> {{ $setting?->email ?? '---' }}</p>
                        <p><b>Web:</b> {{ $setting?->website ?? '---' }}</p>
                    </div>
                </td>
            </tr>
        </table>
            <div style="text-align: right; margin-top: -10px; margin-bottom: 10px;">
                <p>Date of Issue: {{ \Carbon\Carbon::now()->format('d M, Y') }}</p>
            </div>
        <!-- Body -->
        <div class="certificate-body">
            <br>
            <br>
            <h3>TO WHOM IT MAY CONCERN</h3>
            <br>
            <br>
            <p>
                This is to certify that <span class="investor-name">{{ $investor->name }}</span>, NID No: {{$investor->nid??'--'}}, presently residing at
                {{ $investor->address }} has been a member of Grow Up since {{ \Carbon\Carbon::parse($investor->created_at)->format('d M, Y') }} and
                has been maintaining the following investments in Agriculture Project with Grow Up during the fiscal year {{ $fiscal_year['start']->format('Y') }} – {{ $fiscal_year['end']->format('Y') }}:
            </p>
        </div>

        <!-- Table -->
        <table>
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Project Name</th>
                    <th>Total Investment</th>
                    <th>ROI Earned (BDT)</th>
                    <th>Disbursement date</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalInvestment = $project_details->sum('total_investment');
                    $net_roi = $project_details->sum('roi_amount');
                @endphp
                @foreach($project_details as $detail)
                <tr>
                    <td style="text-align:right;">{{ $detail['invoice_no'] }}</td>
                    <td>{{ $detail['project']->project_name }}</td>
                    <td style="text-align:right;">{{ number_format($detail['total_investment'], 2) }}</td>
                    <td style="text-align:right;">{{ number_format($detail['roi_amount'], 2) }}</td>
                    <td style="text-align:center;">{{ \Carbon\Carbon::parse($detail['project']->project_end_date)->format('d M, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" style="text-align:right;"><strong>Total</strong></td>
                    <td style="text-align:right;">{{ number_format($totalInvestment, 2) }}</td>
                    <td style="text-align:right;">{{ number_format($net_roi, 2) }}</td>
                    <td style="text-align:right;"></td>
                </tr>
            </tfoot>
        </table>

        <!-- Footer -->
        <div class="footer">
            <div>
                @php
                    $issueDate = $fiscal_year['end']->copy()->addDay();
                    $displayDate = $issueDate->isFuture() ? now() : $issueDate;
                @endphp

                <p>Issued on: {{ $displayDate->format('d M, Y') }}</p>

            </div>
            <div class="signature-block">

                {{-- <div class="signature-line"></div> --}}
                <p class="signature-title">Note: This is computer generated certificate. No signature is required</p>
                {{-- <p class="signature-title">{{ $setting->company_name ?? 'Company Name' }}</p> --}}
            </div>
        </div>

    </div>
</body>
</html>
