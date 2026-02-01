<td>
    <div class="d-flex align-items-center">
        @if ($row->image)
        <img src="{{ asset('storage/' . $row->image) }}" alt="{{$row->project_name}}"
            class="img-fluid img-thumbnail p-0" width="75">
        @endif
        <div class="d-grid ms-2">
            <a href="#" class="">
                <p class="expense-title-1 mb-0">
                    {{$row->project_name}}</p>
            </a>
            <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                <b>Category:</b> <span class="text-dark">({{$row?->projectCategory?->project_category_name}})</span>
            </p>
            <p class="fs-12 m-0 p-0 fw-300 client-details-title-2">
                <b>Project ID:</b> <span class="text-dark">({{$row->project_code}})</span>
            </p>
        </div>
    </div>
</td>
