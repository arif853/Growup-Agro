<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Project Report - {{ $companyInformation->company_name ?? 'Company' }}</title>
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
        <div class="report-title">Project Investment Report</div>
        <div class="report-meta">
            Generated on: {{ \Carbon\Carbon::parse($filters['generated_at'])->format('d F, Y h.i A') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Sl</th>
                <th>Project Name</th>
                <th style="text-align: right;">Investment Goal</th>
                <th style="text-align: right;">Raised Amount</th>
                <th style="text-align: center;">Investors</th>
                <th style="text-align: center;">Annual ROI</th>
                <th>Start Date</th>
                <th style="text-align: center;">Duration(days)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $key => $project)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <strong>{{ $project->project_name }}</strong>
                        <div style="font-size: 9px; color: #666;">{{ $project->project_code }}</div>
                    </td>
                    <td style="text-align: right;">{{ number_format($project->investment_goal, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($project->total_raised, 2) }}</td>
                    <td style="text-align: center;">{{ $project->total_investors }}</td>
                    <td style="text-align: center;">{{ $project->annual_roi }}%</td>
                    <td>
                        {{ $project->project_start_date ? \Carbon\Carbon::parse($project->project_start_date)->format('d M,Y') : 'N/A' }}
                    </td>

                    <td style="text-align: center;">{{ $project->project_duration_actual }}</td>
                    <td>
                        <span>
                            @if($project->status == 0)
                            {{ 'Inactive' }}
                            @elseif($project->status == 1)
                            {{ 'Running' }}
                            @endif
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table width="100%">
            <tr>
                <td width="33%"><strong>Total Projects:</strong> {{ count($projects) }}</td>
                <td width="34%" class="text-center"><strong>Total Investment Goal:</strong> {{ number_format($projects->sum('investment_goal'), 2) }}</td>
                <td width="33%" class="text-end"><strong>Total Raised:</strong> {{ number_format($projects->sum('total_raised'), 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        {{ $companyInformation->company_name ?? 'Company' }} | Page {PAGENO} of {nbpg} | Printed on: {{ \Carbon\Carbon::now()->format('d/m/Y h.i A') }}
    </div>
</body>
</html>
