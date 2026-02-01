<div class="d-flex align-items-center">
    {{-- <img src="{{ asset('storage/'.$row->image) }}"
        class="img-fluid img-thumbnail p-0 me-2" width="60" style="border-radius: 5px" alt="{{ $row->project_name }}"> --}}
    <div class="w-100 text-center">
        <p class="pt-1 fs-12 m-0 p-0 fw-300">Start: <span class="text-dark"><b>{{ \Carbon\Carbon::parse($row?->project_start_date)->format('d, M Y') ?? '-' }}</b></span></p>
        <p class="fs-12 m-0 p-0 fw-300">Matuered: <span class="text-dark"><b>{{ \Carbon\Carbon::parse($row?->project_end_date)->format('d, M Y') ?? '-' }}</b></span></p>
    </div>
</div>
