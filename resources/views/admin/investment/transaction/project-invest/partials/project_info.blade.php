<div class="d-flex align-items-center">
    {{-- <img src="{{ asset('storage/'.$row->image) }}"
        class="img-fluid img-thumbnail p-0 me-2" width="60" style="border-radius: 5px" alt="{{ $row->project_name }}"> --}}
    <div>
        <h6 class="mb-0">{{ $row->project_name }}</h6>
        <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>Category:</b> <span class="text-dark">({{$row?->projectCategory?->project_category_name}})</span></p>
        <p class="fs-12 m-0 p-0 fw-300 client-details-title-2"><b>Project ID:</b> <span class="text-dark">({{$row->project_code}})</span></p>
    </div>
</div>
