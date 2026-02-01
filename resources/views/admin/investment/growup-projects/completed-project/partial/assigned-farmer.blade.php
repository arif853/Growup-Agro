{{-- Your logic for displaying the assigned farmer would go here --}}

<div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
    <div class="d-flex align-items-center justify-content-between">
        <div class="text-start">
            <p class="project-semi-title-3 text-white">Assign farmer</p>
        </div>
        <button type="button" class="d-flex align-items-center btn p-0 ps-1 pe-2 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-assignfarmer-{{$row->id}}">
             <span class="me-2 project-semi-title-3 fs-25"><i class='bx bx-user-plus bx-flashing text-warning' ></i></span>Assign
        </button>
    </div>
</div>

{{-- IMPORTANT: Include any modals needed by this cell HERE --}}
@include('admin.investment.growup-projects.project.partial.assign-farmer-modal', ['project' => $row])
