<td class="text-center">
    @if($row?->actionedBy)
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center overflow-hidden">
                <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
                <div class="d-grid">
                    <a href="#" class="text-start">
                        <p class="project-semi-title-3">{{ $row?->actionedBy?->name }}</p>
                        <span class="me-2 project-semi-title-1 text-dark fs-12">
                            @if($row->send_money_at)
                                {{ \Carbon\Carbon::parse($row?->send_money_at)->timezone('Asia/Dhaka')->format('d M,Y h:i A') }}
                            @endif
                        </span>
                    </a>
                </div>
            </div>
        </div>
    @endif
</td>
