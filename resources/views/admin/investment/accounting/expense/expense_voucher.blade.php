<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense Voucher</title>
    <style>
        @page {
            /* size: A5 landscape; */
            margin: 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
        }
        .voucher-container {
            width: 100%;
            border: none;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            font-size: 20px;
        }
        .header p {
            margin: 2px 0;
        }
        .section-title {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .voucher-table {
            width: 100%;
            border-collapse: collapse;
        }
        .voucher-table td {
            padding: 6px;
            vertical-align: top;
        }
        .voucher-table .label {
            font-weight: bold;
            width: 25%;
        }
        .footer {
            margin-top: 130px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }
        .footer div {
            width: 33%;
            text-align: center;
        }
        .border-box {
            border: 1px solid #000;
            padding: 8px;
            min-height: 60px;
        }
    </style>
</head>
<body>
    <div class="voucher-container">
        @php
            $companyInfo = App\Models\Admin\SystemConfiguration\CompanyInformation::first();
        @endphp
        <!-- Company Header -->
        <div class="header">
            <h2>{{$companyInfo->company_name}}</h2>
            <p>522/B North Shajahanpur, Dhaka 1217.</p>
            <p>Phone: {{$companyInfo->contactInformation->landline_number}} | Email: {{$companyInfo->contactInformation->email_address}}</p>
            <h3>Expense Voucher</h3>
        </div>

        <!-- Expense Details -->
        <table class="voucher-table">
            <tr>
                <td class="label">Voucher Date:</td>
                <td>{{ \Carbon\Carbon::parse($expense->transaction_date)->format('d M Y') }}</td>
                <td class="label">Voucher No:</td>
                <td>EXP-{{ $expense->id }}</td>
            </tr>
            <tr>
                <td class="label">Expense Category:</td>
                <td>{{ $expense->expense_category }}</td>
                <td class="label">Account (COA):</td>
                <td>{{ $expense->expenseAccount->account_name ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Paid From:</td>
                <td>{{ $expense->cashandbankaccount->cash_or_bank_account_name ?? '' }}</td>
                <td class="label">Amount:</td>
                <td><strong>{{ number_format($expense->expense_amount, 2) }} BDT</strong></td>
            </tr>
            <tr>
                <td class="label">Expense For:</td>
                <td>{{ $expense->expense_for }}</td>
                <td class="label">Expense By:</td>
                <td>{{ $expense->expenseBy->team_member_name ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Description:</td>
                <td colspan="3" class="border-box">{{ $expense->description }}</td>
            </tr>
        </table>

        <!-- Footer Section -->
        <div class="footer" >
            <div style="float: left;">
                ---------------------------<br>
                Prepared By
            </div>
            <div style="float: left;">
                ---------------------------<br>
                Approved By
            </div>
            <div style="float: left;">
                ---------------------------<br>
                Received By
            </div>
        </div>
    </div>
</body>
</html>
