<td class="text-center">
    <div class="p-2">
        <div class="d-flex justify-content-between">
            <span>Amount:</span>
            <span>{{ $row->amount ?? '0.00' }} BDT</span>
        </div>
        @php
            $status = strtolower($row->depositRequest->status ?? 'pending');
            $statusBadge = [
                'pending' => ['icon' => 'bx bx-time', 'class' => 'badge bg-secondary text-white'],
                'approved' => ['icon' => 'bx bx-check-double', 'class' => 'badge bg-primary text-white'],
                'rejected' => ['icon' => 'bx bx-x-circle', 'class' => 'badge bg-danger text-white'],
            ][$status] ?? ['icon' => 'bx bx-time', 'class' => 'badge bg-secondary text-white'];
        @endphp

        <span class="{{ $statusBadge['class'] }} d-flex align-items-center gap-1 px-2 py-1 rounded-pill">
            <i class="{{ $statusBadge['icon'] }}"></i>
            <span class="text-capitalize">{{ $status }}</span>
        </span>
    </div>
</td>

