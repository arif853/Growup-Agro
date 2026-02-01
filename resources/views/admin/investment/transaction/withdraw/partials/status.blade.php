<td class="text-center">
    @php
        $status = strtolower($row->status ?? 'pending');
        $statusBadge = [
            'pending' => ['icon' => 'bx bx-time', 'class' => 'badge bg-secondary text-white'],
            'approved' => ['icon' => 'bx bx-check-double', 'class' => 'badge bg-primary text-white'],
            'rejected' => ['icon' => 'bx bx-x-circle', 'class' => 'badge bg-danger text-white'],
        ][$status] ?? ['icon' => 'bx bx-help-circle', 'class' => 'badge bg-secondary text-white'];
    @endphp

    <div style="font-size: 13px;">
        {{-- <div class="mb-1">
            <strong>Withdraw:</strong> {{ $row->amount ?? '0.00' }} BDT
        </div> --}}

        <span class="{{ $statusBadge['class'] }} d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill">
            <i class="{{ $statusBadge['icon'] }}"></i>
            <span class="text-capitalize">{{ $status }}</span>
        </span>
    </div>
</td>
