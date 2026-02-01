<div style="font-size: 12px; line-height: 1.4;">
    @if($row?->projectInvestment?->investment_media? 1:0)
    {{$row->projectInvestment->investment_media == 1 ? 'Wallet' : ($row->projectInvestment->investment_media == 2 ? 'Payment Gateway' : 'Unknown')}}
    @endif
    <div><strong>Date :</strong> <span>{{ $row->projectInvestment->created_at->format('d M Y h:i A') }}</span></div>
</div>
