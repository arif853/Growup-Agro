@can('Update Projects')

<div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
    <div class="d-flex align-items-center justify-content-between">
        <div class="text-start">
            <p class="project-semi-title-3 text-white">Project Description</p>
        </div>
        <button type="button" class="d-flex align-items-center btn p-0 ps-1 pe-2 bg-white fs-10 text-black-1 editButton" data-bs-toggle="modal"
         data-bs-target="#project-description_{{$row->id}}" data-project-id="{{$row->id}}">
            <span class="me-2 project-semi-title-3 fs-25"><i class='bx bxs-edit-alt bx-flashing text-primary' ></i></span>Update
        </button>
    </div>
</div>
<div class="d-flex align-items-center justify-content-between">
    <div class="border custom-bg-purple-1 rounded custom-border-purple-1 p-0 ps-2 w-48">
        <div class="d-flex align-items-center justify-content-between">
            <div class="text-start">
                <p class="project-semi-title-3 text-white">Media</p>
            </div>
            <button type="button" class="d-flex align-items-center btn p-0 ps-1 pe-2 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-media-{{$row->id}}">
                <span class="me-2 project-semi-title-3 fs-23"><i class='bx bxs-videos bx-tada text-purple' ></i></span>Add
            </button>
        </div>
    </div>
    <div class="border custom-bg-warning-1 rounded custom-border-warning-1 p-0 ps-2 w-48">
        <div class="d-flex align-items-center justify-content-between">
            <div class="text-start">
                <p class="project-semi-title-3 text-white">Farmer ROI</p>
            </div>
            <button type="button" class="d-flex align-items-center btn p-0 px-1 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#farmer-roi-modal-{{$row->id}}">
                <span class="me-2 project-semi-title-3 fs-23"><i class='bx bx-trending-up text-warning-1'></i></span>
            </button>
        </div>
    </div>
</div>
{{-- IMPORTANT: Include the modals for this cell here, passing the $row as $project --}}
@include('admin.investment.growup-projects.project.partial.project-description-modal', ['project' => $row])
@include('admin.investment.growup-projects.project.partial.media-modal', ['project' => $row])
{{-- @include('admin.investment.growup-projects.project.partial.farmer-roi-modal', ['project' => $row]) --}}
@endcan
