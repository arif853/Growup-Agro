@if($row->type == 'recharge' && $row->recharge)
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center overflow-hidden">
            <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
            <div class="d-grid">
                <a href="#" class="text-start">
                    <p class="project-semi-title-3">{{ $row->recharge->rechargeBy->name ?? '' }}</p>
                    <span class="me-2 project-semi-title-1 text-dark fs-12">
                        @if($row->recharge->created_at)
                            {{ \Carbon\Carbon::parse($row->recharge->created_at)->timezone('Asia/Dhaka')->format('d M Y h:i A') }}
                        @endif
                    </span>
                </a>
            </div>
        </div>
    </div>
@elseif($row->type == 'deposit' && $row->depositRequest && $row->depositRequest->actioned_by)
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center overflow-hidden">
            <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
            <div class="d-grid">
                <a href="#" class="text-start">
                    <p class="project-semi-title-3">{{ $row->depositRequest->actionedBy->name ?? '' }}</p>
                    <span class="me-2 project-semi-title-1 text-dark fs-12">
                        @if($row->depositRequest->actioned_at)
                            {{ \Carbon\Carbon::parse($row->depositRequest->actioned_at)->timezone('Asia/Dhaka')->format('d M Y h:i A') }}
                        @endif
                    </span>
                </a>
            </div>
        </div>
    </div>
@endif
