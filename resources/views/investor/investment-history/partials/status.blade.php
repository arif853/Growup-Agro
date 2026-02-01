<div class="text-center">
    @php
        $status = $project->project_end_date > now() ? 'running' : 'Matured';
        $statusBadge = [
            'running'  => ['icon' => 'bx bxs-bolt', 'class' => 'badge bg-success text-white'], // ⚡ for Running
            'Matured' => ['icon' => 'bx bx-power-off', 'class' => 'badge bg-warning text-white'], // ⏻ for Inactive
        ][$status];
    @endphp

    <span class="{{ $statusBadge['class'] }} d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill" style="font-size: 13px;">
        <i class="{{ $statusBadge['icon'] }}"></i>
        <span class="text-capitalize">{{ $status }}</span>
    </span>
</div>
