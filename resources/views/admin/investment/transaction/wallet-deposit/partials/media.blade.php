<div style="font-size: 12px; line-height: 1.4;">
    @if($row->type == 'deposit' && $row->depositRequest && $row->depositRequest->payment_method)
        <div>
            {{ $row->depositRequest->payment_method ?? 'N/A' }}<br>
            @if($row->depositRequest->created_at)
                <strong>Date:</strong> {{ \Carbon\Carbon::parse($row->depositRequest->created_at)->timezone('Asia/Dhaka')->format('d M Y h:i A') }}
            @endif
        </div>
    @endif
</div>
