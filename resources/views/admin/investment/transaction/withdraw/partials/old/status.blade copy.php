<td class="text-center">
    <div class="border border-dashed bg-white rounded ps-0 p-2 m-0">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                    @php
                        $statusColor = [
                            'pending' => ['border' => 'info', 'bg' => 'info-2', 'icon' => 'history', 'icon-color' => 'text-info'],
                            'approved' => ['border' => 'success', 'bg' => 'success-2', 'icon' => 'check-circle', 'icon-color' => 'text-success'],
                            'rejected' => ['border' => 'danger', 'bg' => 'danger-2', 'icon' => 'x-circle', 'icon-color' => 'text-danger']
                        ][$row->status ?? 'pending'];
                    @endphp

                <span class="d-block border border-2 h-40 border-{{ $statusColor['border'] }} rounded-5 me-2"></span>
                <div class="text-start">
                    <a class="btn custom-bg-{{ $statusColor['bg'] }} px-3 p-1 m-0 mt-2 expense-title-1 w-100 text-white">
                        <span class="fs-12 fw-300 me-2">Withdraw: </span>{{ $row->amount ?? '' }} <span class="fs-10">BDT</span>
                    </a>
                </div>
            </div>
            <button type="button" class="d-flex align-items-center btn p-0 px-1 bg-white fs-10 text-black-1">
                    <span class="me-2 project-semi-title-3 fs-17">{{ ucfirst($row?->status ?? 'pending') }}</span>
                    <span class="me-2 project-semi-title-3"><i class='bx bx-{{ $statusColor['icon'] }} {{ $statusColor['icon-color'] }} fs-1'></i></span>
            </button>
        </div>
    </div>
</td>
