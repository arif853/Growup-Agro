
@can('Toggle Projects')
<form action="{{ route('investment.growup.projects.toggle-status', $row->id) }}" method="GET" class="d-inline p-0 m-0">
    <div class="button r" id="button-2">
        <input type="checkbox" class="checkbox toggle-status" {{ $row->status == 0 ? 'checked' : '' }} {{ $row->status == 0 ? 'disabled' : '' }}>
        <div class="knobs"></div>
        <div class="layer"></div>
    </div>
</form>
@endcan

<div class="text-center">
    <div class="mt-2 form-button-action align-items-center">
        <a href="{{ route('investment.growup.project.details', $row->id) }}" class="action-btn-info me-2" title="View">
            <i class='bx bx-show'></i>
        </a>
        @can('Update Projects')
        <a href="#" data-bs-toggle="modal" class="action-btn-warning me-1" data-bs-target="#edit_project_{{ $row->id }}" title="Edit">
            <i class="bx bxs-edit bx-tada"></i>
        </a>
        @endcan
        {{-- @can('Delete Projects')
        <a href="#" class="btn btn-warning btn-link btn-md delete-project-link" data-project-id="{{ $row->id }}" title="delete">
            <i class="bx bx-trash-alt"></i>
        </a>
        <form id="delete-project-form-{{ $row->id }}" action="{{ route('investment.growup.projects.destroy', $row->id) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
        @endcan --}}
    </div>
</div>

{{-- IMPORTANT: Include the edit modal here, passing the $row as $project --}}
@include('admin.investment.growup-projects.project.partial.edit-project-modal', ['project' => $row])
