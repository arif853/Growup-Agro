<td class="text-center">
    @can('Toggle Investors')
    <div class="button r" id="button-1">
        <input type="checkbox" class="checkbox toggle-status" data-id="{{ $row->id }}" {{ $row->status == 0 ? 'checked' : '' }}>
        <div class="knobs"></div>
        <div class="layer"></div>
    </div>
    @endcan
    @can('Update Investors')
    <div class="mt-4 d-flex justify-content-center align-items-center">
        <a href="{{ route('investor.details', $row->id) }}" class="action-btn-primary me-2" title="View"><i class='bx bx-show'></i></a>
        <button type="button" class="action-btn-warning edit-investor-btn" data-id="{{ $row->id }}" title="Edit">
            <i class="bx bxs-edit bx-tada"></i>
        </button>
        {{-- <button class="btn btn-warning btn-link btn-md" data-bs-toggle="tooltip" data-bs-title="delete">
            <i class="bx bx-trash-alt"></i>
        </button> --}}
    </div>
    @endcan

</td>
