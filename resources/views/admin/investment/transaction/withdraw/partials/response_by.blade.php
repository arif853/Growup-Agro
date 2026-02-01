<td class="text-center">
    @if($row?->actionedBy)
        <div class="d-flex align-items-center justify-content-center gap-2">
            {{-- <img src="{{ asset('admin/assets/img/user.jpg') }}" alt="User Image" width="40" height="40" class="rounded border"> --}}
            <div class="text-start">
                <strong class="d-block">{{ $row->actionedBy->name }}</strong>
                @if($row->send_money_at)
                <strong>Date:</strong>
                    <small class="text-muted" style="font-size: 12px;">
                        {{ \Carbon\Carbon::parse($row->send_money_at)->timezone('Asia/Dhaka')->format('d M, Y h:i A') }}
                    </small>
                @endif
            </div>
        </div>
    @endif
</td>
