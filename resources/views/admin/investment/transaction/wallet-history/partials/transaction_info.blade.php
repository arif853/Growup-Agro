<div style="font-size: 12px; line-height: 1.4;">
    @if ($row->project)
    <div><strong>{{ $row?->project?->project_name??'N/A' }}</strong></div>
    <div><strong>ID:</strong> <span>{{ $row?->project?->project_code??'N/A' }}</span></div>
    @endif

    @php
        $typeLabels = [
            'recharge' => 'Recharge',
            'deposit' => 'Deposit',
            'withdraw' => 'Withdraw',
            'investment' => 'Investment',
            'project_roi' => 'ROI',
            'project_capital_back_to_wallet' => 'Capital back',
        ];
    @endphp

    {{-- <div><strong>Type:</strong>
        <span class="text-capitalize badge badge-info">{{ $typeLabels[$row->type] ?? ucfirst($row->type) }}</span>
    </div> --}}
    {{-- <div><strong>Date :</strong> <span>{{ $row->created_at->format('d M Y h:i A') }}</span></div> --}}
</div>
