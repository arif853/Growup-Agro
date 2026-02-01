<div style="font-size: 12px; line-height: 1.4;">
    @if($row->type == 'recharge' && $row->recharge)
        <div>
            <strong>Recharge By:</strong> {{ $row->recharge->rechargeBy->name ?? 'N/A' }}<br>
            @if($row->recharge->created_at)
                <strong>Date:</strong> {{ \Carbon\Carbon::parse($row->recharge->created_at)->timezone('Asia/Dhaka')->format('d M Y') }} <br>
                <strong>Time:</strong> {{ \Carbon\Carbon::parse($row->recharge->created_at)->timezone('Asia/Dhaka')->format('h:i A') }}
            @endif
        </div>
    @elseif($row->type == 'deposit' && $row->depositRequest && $row->depositRequest->actioned_by)
        <div>
            <strong>{{ $row->depositRequest->actionedBy->name ?? 'N/A' }}</strong> <br>
            @if($row->depositRequest->actioned_at)
                <strong>Date:</strong> {{ \Carbon\Carbon::parse($row->depositRequest->actioned_at)->timezone('Asia/Dhaka')->format('d M Y') }}<br>
                <strong>Time:</strong> {{ \Carbon\Carbon::parse($row->depositRequest->actioned_at)->timezone('Asia/Dhaka')->format('h:i A') }}
            @endif
        </div>
    @endif
</div>
