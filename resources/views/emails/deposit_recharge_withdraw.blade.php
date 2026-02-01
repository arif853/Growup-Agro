<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ config('app.name') }}</title>
</head>
<body style="margin:0; padding:0; background:#f3f6f4; font-family:'Helvetica Neue', Arial, sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="max-width:700px; margin:auto; background:#ffffff; border:1px solid #e0e0e0; border-radius:8px;">

    <!-- Header -->
    <tr>
      <td style="padding:20px 30px; background:#2ecc71; color:#ffffff; border-top-left-radius:8px; border-top-right-radius:8px;">
        <h2 style="margin:0; font-size:22px;">
            @if ($walletTransaction->type === 'deposit')
                Deposit Invoice
            @elseif ($walletTransaction->type === 'recharge')
                Recharge Invoice
            @elseif ($walletTransaction->type === 'withdraw')
                Withdraw Invoice
            @elseif ($walletTransaction->type === 'project_capital_back_to_wallet')
                Capital Return Invoice
            @elseif ($walletTransaction->type === 'project_roi')
                ROI Return Invoice
            @elseif ($walletTransaction->type === 'investment')
                Investment Invoice
            @else
                Transaction Invoice
            @endif
        </h2>
      </td>
    </tr>

    <!-- Status and Date -->
    <tr>
      <td style="padding:10px 30px; background:#fef9e7; border-bottom:1px solid #e0e0e0; font-size:14px;">
        <table width="100%" cellpadding="0" cellspacing="0">
          <tr>
            <td style="text-align:left;">
              <strong>Status:</strong>
              <span style="color:#27ae60; font-weight:bold;">
                @if (in_array($walletTransaction->type, ['project_capital_back_to_wallet', 'project_roi']))
                    Completed
                @elseif ($deposit)
                    {{ ucfirst($deposit->status) }}
                @elseif ($withdraw)
                    {{ ucfirst($withdraw->status) }}
                @elseif ($investment)
                    Invested
                @else
                    Recharge
                @endif
              </span>
            </td>
            <td style="text-align:right;">
              <strong>Date:</strong>
              <span>{{ \Carbon\Carbon::parse($walletTransaction->created_at)->format('d M, Y') }}</span>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Body -->
    <tr>
      <td style="padding:30px;">

        <!-- Investor Info -->
        <table width="100%" cellpadding="5" cellspacing="0" style="margin-bottom:20px;">
          <tr>
            <td colspan="2" style="font-size:16px; color:#2c3e50; font-weight:600;">Investor Information</td>
          </tr>
          <tr>
            <td style="width:150px;"><strong>Name:</strong></td>
            <td>{{ $investor->name ?? '---' }}</td>
          </tr>
          <tr>
            <td><strong>Investor ID:</strong></td>
            <td>{{ $investor->investor_code ?? '---' }}</td>
          </tr>
          <tr>
            <td><strong>Phone:</strong></td>
            <td>{{ $investor->phone ?? '---' }}</td>
          </tr>
          <tr>
            <td><strong>Email:</strong></td>
            <td>{{ $investor->email ?? '---' }}</td>
          </tr>
        </table>

        <!-- Transaction Details Header -->
        <h3 style="font-size:18px; color:#2ecc71; margin-bottom:12px; font-weight:700;">
            @if ($walletTransaction->type === 'deposit')
                Deposit Details
            @elseif ($walletTransaction->type === 'recharge')
                Recharge Details
            @elseif ($walletTransaction->type === 'withdraw')
                Withdraw Details
            @elseif ($walletTransaction->type === 'project_capital_back_to_wallet')
                Capital Return Details
            @elseif ($walletTransaction->type === 'project_roi')
                ROI Return Details
            @elseif ($walletTransaction->type === 'investment')
                Investment Details
            @else
                Transaction Details
            @endif
        </h3>

        <!-- Transaction Info -->
        <table width="100%" cellpadding="10" cellspacing="0" style="margin-bottom:30px; border:1px solid #e0e0e0; border-radius:6px; font-size:14px; color:#34495e;">
          <tr style="background:#e6f4ea; color:#2c3e50; font-weight:600;">
            <td align="center">TX ID</td>
            <td align="center">Type</td>
            <td align="center">
                @if ($walletTransaction?->project)
                    Project
                @else
                    Description
                @endif
            </td>
            <td align="center">Amount</td>
            <td align="center">Status</td>
          </tr>
          <tr style="font-weight:500;">
            <td align="center">{{ $walletTransaction->trx_id ?? '---' }}</td>
            <td align="center">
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
            <td align="center">

                @if ($walletTransaction?->project)
                    <strong>{{$walletTransaction?->project?->project_name ?? '---'}}</strong>
                    <div style="font-size: 9px; color: #666;">{{$walletTransaction?->project?->project_code ?? '---'}}</div>
                @else
                    {{ $walletTransaction->note ?? '---' }}
                @endif

            </td>
            <td align="center">{{ number_format($walletTransaction->amount ?? 0) }}</td>
            <td align="center" style="color:#27ae60; font-weight:bold;">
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

        <div style="background:#e8f8f5; padding:15px; border-radius:6px; margin-bottom:20px;">
            <p style="margin:0; font-size:14px;">
                @if ($walletTransaction->type === 'project_capital_back_to_wallet')
                    Your capital investment has been successfully returned to your wallet. Please find attached invoice for details.
                @elseif ($walletTransaction->type === 'project_roi')
                    Your ROI earnings have been successfully credited to your wallet. Please find attached invoice for details.
                @else
                    Your transaction has been processed successfully. Please find attached invoice for details.
                @endif
            </p>
        </div>

      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="background:#f9f9f9; padding:20px; text-align:center; font-size:12px; color:#7f8c8d; border-bottom-left-radius:8px; border-bottom-right-radius:8px;">
        This is a system-generated invoice from {{ config('app.name') }}.<br>
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
      </td>
    </tr>
  </table>
</body>
</html>
