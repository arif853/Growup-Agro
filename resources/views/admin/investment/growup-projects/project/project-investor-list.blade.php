<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investor List - {{ $project->project_name }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header h3 { margin: 5px 0; font-size: 16px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $project->project_name }}</h1>
        <h3>Investor List</h3>
        <p>Generated on: {{ date('d M, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th >#</th>
                <th>Invoice No</th>
                <th>Investor Name</th>
                <th>Investment Date</th>
                <th>Amount (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($project->projectInvestment as $investment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{$investment?->invoice_no ?? 'N/A'}}
                    </td>
                    <td>
                        {{ $investment?->investor?->name ?? 'N/A' }} <br>
                        <span class="text-muted " style="font-size: 8px;">{{ $investment?->investor?->investor_id ?? 'N/A' }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($investment->investment_date)->format('d M, Y') }}</td>
                    <td>{{ number_format($investment->amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">No Investments Found</td>
                </tr>
            @endforelse
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align: right;">Total:</td>
                    <td>{{ number_format($project->projectInvestment->sum('amount'), 2) }}</td>
                </tr>
            </tfoot>
        </tbody>
    </table>
</body>
</html>
