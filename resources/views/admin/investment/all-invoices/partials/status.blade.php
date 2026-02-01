<div style="font-size: 12px; line-height: 1.4;">
    @php
        $status = 'completed';
        if ($row->type === 'deposit' && $row->depositRequest) {
            $status = strtolower($row->depositRequest->status);
        } elseif ($row->type === 'withdraw' && $row->withdrawRequest) {
            $status = strtolower($row->withdrawRequest->status);
        }

        $statusBadge = [
            'pending' => ['icon' => 'bx bx-time', 'class' => 'badge bg-secondary text-white'],
            'approved' => ['icon' => 'bx bx-check-double', 'class' => 'badge bg-primary text-white'],
            'rejected' => ['icon' => 'bx bx-x-circle', 'class' => 'badge bg-danger text-white'],
            'completed' => ['icon' => 'bx bx-check-circle', 'class' => 'badge bg-success text-white'],
        ][$status] ?? ['icon' => 'bx bx-help-circle', 'class' => 'badge bg-secondary text-white'];
    @endphp

    {{-- Status Badge --}}
    <div class="mb-1">
        <span class="{{ $statusBadge['class'] }} d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill">
            <i class="{{ $statusBadge['icon'] }}"></i>
            <span class="text-capitalize">{{ $status }}</span>
        </span>
    </div>

    {{-- Optional Note --}}
    @if($row->note)
        <div>
            <strong>Note:</strong> {{ $row->note }}
        </div>
    @endif
</div>

