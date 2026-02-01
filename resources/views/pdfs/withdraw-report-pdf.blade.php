<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Withdraw Report - {{ $companyInformation->company_name ?? 'Company' }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            /* border-bottom: 2px solid #333; */
            /* padding-bottom: 15px; */
        }
        .company-info {
            margin-bottom: 5px;
        }
        .company-name {
            font-size: 22px;
            font-weight: bold;
            margin: 5px 0;
            color: #333;
        }
        .company-address {
            font-size: 12px;
            color: #555;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 16px;
            /* margin: 10px 0; */
            color: #333;
        }
        .report-meta {
            font-size: 10px;
            color: #666;
        }
        .logo {
            height: 30px;
        }
        .filters {
            margin-bottom: 15px;
            font-size: 12px;
            background: #f5f5f5;
            padding: 8px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 12px;
        }
        th {
            background-color: #333;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 20px;
            font-size: 10px;
            text-align: center;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }

        .summary {
            margin-top: 15px;
            font-size: 12px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        @if($companyInformation?->brandSetting?->main_logo)
            <img class="logo" src="{{ public_path('storage/'.$companyInformation->brandSetting->main_logo) }}" alt="Company Logo">
        @endif
        <div class="company-info">
            {{-- <div class="company-name">{{ $companyInformation->company_name ?? 'Company Name' }}</div> --}}
            <div class="company-address">
                {{ $companyInformation->contactInformation->office_address ?? 'Company Address' }}<br>
                Phone: {{ $companyInformation->contactInformation->official_contact_number ?? 'N/A' }} |
                Email: {{ $companyInformation->contactInformation->email_address ?? 'N/A' }}
            </div>
        </div>
        <div class="report-title">Withdraw Transaction Report</div>
        <div class="report-meta">
            Generated on: {{ \Carbon\Carbon::parse($filters['generated_at'])->format('d F, Y h.i A') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Sl</th>
                <th>Invoice No</th>
                <th>Investor</th>
                <th>Date</th>
                <th>Method</th>
                <th>Note</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($withdrawRequests as $key => $request)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $request?->walletTransaction?->invoice_no ?? 'N/A' }}</td>
                    <td>
                        <strong> {{ $request->investor?->name ?? 'N/A' }}</strong>
                        <div style="font-size: 9px; color: #666;">{{$request?->investor?->investor_code ?? '---'}}</div>

                       </td>
                    <td>{{ $request->updated_at->format('d M, Y h:i A') }}</td>
                    <td>
                        @if($request->withdraw_media == 1)
                            Mobile Banking
                        @elseif($request->withdraw_media == 2)
                            Bank Account
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                         @if($request->withdraw_media == 1)
                            <span>{{ $request->send_money_mob_number ?? 'N/A' }}</span>
                        @elseif($request->withdraw_media == 2)
                            <span>{{ $request->send_money_bank_info ?? 'N/A' }}</span>
                        @endif
                    </td>
                    <td style="text-align: right;">{{ number_format($request->amount, 2) }}</td>
                    <td>
                        <span>
                            {{ ucfirst($request->status) }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>Total Records:</strong> {{ count($withdrawRequests) }} |
        <strong>Total Amount:</strong> {{ number_format($withdrawRequests->sum('amount'), 2) }}
    </div>

    <div class="footer">
        {{ $companyInformation->company_name ?? 'Company' }} | Page {PAGENO} of {nbpg} | Printed on: {{ date('d/m/Y h:i A') }}
    </div>
</body>
</html>
