@extends('layouts.admin')
@section('title','Project Category')
@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }

</style>
@section('content')


<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-round">
                    <div class="card-header project-details-card-header text-center">
                        <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada'></i>Project Category
                        </h4>
                    </div>
                    <!--Chart of Accounts Modal-->
                    <form id="categoryForm"
                        action="{{ isset($category) ? route('investment.growup.project.category.update', $category->id) : route('investment.growup.project.category.store') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($category))
                        @method("PUT")
                        @endif
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="project_category_name">Project Category Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control custom-input"
                                            name="project_category_name" id="project_category_name"
                                            value="{{ $category->project_category_name ?? '' }}"
                                            placeholder="Project Category Name" required>
                                        @error('project_category_name') <span class="text-danger">{{ $message
                                            }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="project_category_id">Project Category ID</label>
                                        <input type="text" class="form-control custom-input" name="project_category_id"
                                            id="project_category_id" value="{{ $category->project_category_id ?? '' }}"
                                            placeholder="Project Category ID">
                                        @error('project_category_id') <span class="text-danger">{{ $message
                                            }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="create_date">Create Date</label>
                                        <input type="date" class="form-control custom-input" name="create_date"
                                            id="create_date" value="{{ $category->create_date ?? '' }}"
                                            placeholder="Create Date">
                                        @error('create_date') <span class="text-danger">{{ $message
                                            }}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="thumbnail_image">Thumbnail Image <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control custom-input mb-3"
                                            id="thumbnail_image_input" name="thumbnail_image"
                                            onchange="previewImage(this, '#thumbnail_preview')">

                                        <img class="border" id="thumbnail_preview"
                                            src="{{ isset($category) && $category->thumbnail_image ? asset('storage/' . $category->thumbnail_image) : asset('admin/assets/gallery.jpg') }}"
                                            width="90px" height="90px" alt="image">

                                        @error('thumbnail_image') <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-select" name="status" id="status">
                                            <option value="1" {{ (isset($category) ? $category->status == 1 : true) ?
                                                'selected' : '' }}>Active</option>
                                            <option value="0" {{ (isset($category) && $category->status == 0) ?
                                                'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <div class="hstack gap-2 justify-content-center p-3">
                                <button type="button" class="w-25 cancel-button-1 p-1" id="categoryResetFormBtn"
                                    data-bs-dismiss="modal">
                                    <i class='bx bx-refresh fs-23'></i>
                                </button>

                                <button type="submit" id="categorySubmitBtn" class="w-75 submit-button-1">
                                    <i class="bx bx-upload bx-flashing"></i>{{ isset($category) ? 'Update' : 'Save' }}
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
            <div class="col-md-8">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="text-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada'></i> Manage
                                Project Category</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid"
                                            aria-describedby="add-row_info">
                                            <thead class="">
                                                <tr role="row">
                                                    <th>Sl</th>
                                                    <th>Project Category Name</th>
                                                    <th class="text-center">Thumbnil</th>
                                                    <th class="text-center">Count</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($projectCategories as $projectCategory)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{ $loop->iteration }}</td>
                                                    <td>
                                                        <p class="expense-title-1 mb-0">
                                                            {{$projectCategory->project_category_name}}</p>
                                                        {{-- <p class="fs-12 m-0 p-0 mt-1 fw-300 client-details-title-2">
                                                            <b>Project ID:</b> <span
                                                                class="text-dark">({{$projectCategory->id}})</span>
                                                        </p> --}}
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($projectCategory->thumbnail_image)
                                                        <img src="{{ asset('storage/' . $projectCategory->thumbnail_image) }}"
                                                            alt="image" class="img-fluid img-thumbnail p-0" width="100">
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="border border-dashed bg-white rounded p-2 m-0">
                                                            <div
                                                                class="d-flex align-items-center justify-content-between">
                                                                <div class="d-flex align-items-center">
                                                                    <span
                                                                        class="d-block border border-2 h-15 border-success rounded-5 me-2"></span>
                                                                    <div class="text-start">
                                                                        <p class="project-semi-title-3">Project Inside
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <button type="button"
                                                                    class="d-flex align-items-center custom-border-success-1 btn p-1 px-2 custom-bg-success-100 fs-10 text-black-1 project-list"
                                                                    data-id="{{$projectCategory->id}}"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#projectInsideModal">
                                                                    <span
                                                                        class="me-2 project-semi-title-3">{{$projectCategory->projects->count()}}</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    @canany(['Update ProjectCategory', 'Delete ProjectCategory','Toggle ProjectCategory'])
                                                    <td class="text-center">
                                                        @can('Toggle ProjectCategory')
                                                        <form
                                                            action="{{ route('investment.growup.project.category.toggle-status', $projectCategory->id) }}"
                                                            method="GET" class="d-inline p-0 m-0">
                                                            <div class="button r" id="button-1">
                                                                    <input type="checkbox"
                                                                    class="checkbox status-toggle"
                                                                    data-entity="Project Category"
                                                                    onchange="event.preventDefault();"
                                                                    {{ $projectCategory->status == 0 ? 'checked' : '' }}>
                                                                <div class="knobs"></div>
                                                                <div class="layer"></div>
                                                            </div>
                                                        </form>
                                                        @endcan

                                                        <div class="mt-2 form-button-action align-items-center">

                                                            {{-- <button class="btn btn-secondary btn-link btn-md"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#addRowModal-create-project">
                                                                <i class='bx bx-show'></i> </button> --}}
                                                            @can('Update ProjectCategory')
                                                            <a href="#"
                                                                class="categoryedit action-btn-warning me-2"
                                                                data-id="{{ $projectCategory->id }}"
                                                                data-name="{{ $projectCategory->project_category_name }}"
                                                                data-code="{{ $projectCategory->project_category_id }}"
                                                                data-date="{{ $projectCategory->create_date }}"
                                                                data-status="{{ $projectCategory->status }}"
                                                                data-thumbnail="{{ asset('storage/' . $projectCategory->thumbnail_image) }}">
                                                                <i class="bx bxs-edit bx-tada"></i>
                                                            </a>
                                                            @endcan
                                                            {{-- @can('Delete ProjectCategory')
                                                            <a href="#" id="delete-category-link"
                                                                data-category-id="{{ $projectCategory->id }}"
                                                                title="delete" class="btn btn-warning btn-link btn-md"
                                                                data-original-title="Remove">
                                                                <i class="bx bx-trash-alt"></i></a>
                                                            <form id="delete-category-form-{{ $projectCategory->id }}"
                                                                action="{{ route('investment.growup.project.category.destroy', $projectCategory->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                            @endcan --}}
                                                        </div>
                                                    </td>
                                                    @endcanany
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="projectInsideModal" tabindex="-1" aria-labelledby="projectInsideModal"
    data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title" id="staticBackdropLabel3">Investment List</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="dynamicList">
                <!-- Table will be injected here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="cancel-button-1 border-0" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    function previewImage(input, targetSelector) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.querySelector(targetSelector).src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }


    $(".categoryedit").click(function () {

        let id = $(this).data("id");
        let name = $(this).data("name");
        let code = $(this).data("code");
        let date = $(this).data("date");
        let status = $(this).data("status");
        let thumbnail = $(this).data("thumbnail");

        // Set update action URL
        $("#categoryForm").attr("action",
        `/dashboard/investment/grow-up-project/project-category/update/${id}`);
        $("input[name='_method']").remove();
        $("#categoryForm").append('<input type="hidden" name="_method" value="PUT">');

        // Fill form inputs
        $("#project_category_name").val(name || "");
        $("#project_category_id").val(code || "");
        $("#create_date").val(date || "");
        $("#status").val(status || 0);
        // console.log(status);

        // Image previews
        $("#thumbnail_preview").attr("src", thumbnail || "{{ asset('admin/assets/gallery.jpg') }}");

        // Update UI
        $("#categorySubmitBtn").text("Update");
        $("#categoryResetFormBtn").show();
    });

    // Reset Button Click Handler
    $(document).ready(function () {
        $("#categoryResetFormBtn").click(function (e) {
            e.preventDefault();

            $("#categoryForm").attr("action",
            "{{ route('investment.growup.project.category.store') }}");
            $("input[name='_method']").remove();
            $("#project_category_name").val("");
            $("#project_category_id").val("");
            $("#create_date").val("");
            $("#thumbnail_image_input").val("");
            $("#status").val("1");
            $("#thumbnail_preview").attr("src", "{{ asset('admin/assets/gallery.jpg') }}");
            $("#categorySubmitBtn").text("Save");
        });
    });

</script>
<script>
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function () {
        const deleteLinks = document.querySelectorAll('[id^="delete-category-link"]');

        deleteLinks.forEach(function (deleteLink) {
            deleteLink.addEventListener('click', function (e) {
                e.preventDefault();
                const categoryId = this.getAttribute('data-category-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this action!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, find the form and submit it
                        document.getElementById('delete-category-form-' + categoryId)
                            .submit();
                    }
                });
            });
        });
    });

</script>
<script>
    $(document).ready(function () {
        $('.status-toggle').on('change', function (e) {
            e.preventDefault(); // prevent immediate form submit

            const checkbox = $(this);
            const form = checkbox.closest('form');
            const isChecked = checkbox.is(':checked');
            const entity = checkbox.data('entity') || 'item';
            const newStatus = isChecked ? 'Inactive' : 'Active';

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to set this ${entity} as ${newStatus}.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                } else {
                    checkbox.prop('checked', !isChecked); // revert toggle
                }
            });
        });
    });
</script>



<script>
$(document).ready(function () {
    $(document).on('click', '.project-list', function () {
        let projectId = $(this).data('id');

        let $container = $('#dynamicList');
        $container.html('<div class="text-center py-4">Loading...</div>');

        $.ajax({
            url: '/dashboard/investment/grow-up-project/project-category/project/list/' + projectId,
            type: 'GET',
            success: function(response) {
            console.log("Response from server:", response);

            if (response.success) {
                let projectList = response.data;
                let html = `
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Project Name</th>
                                <th>Project ID</th>
                                <th>Investment Goal</th>
                                <th>Annual ROI</th>
                                <th>Start Date</th>
                                <!-- add more columns as needed -->
                            </tr>
                        </thead>
                        <tbody>
                `;

                projectList.forEach(function(item, index) {
                    const createdAt = item.project_start_date
                        ? new Date(item.project_start_date).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        })
                        : '';

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td class="project-details-card-header-title">${item ? item.project_name : 'N/A'}</td>
                            <td>${item ? item.project_code || '' : ''}</td>
                            <td>${item ? item.investment_goal || '' : ''} BDT</td>
                            <td>${item ? item.annual_roi || '' : ''} %</td>
                            <td>${createdAt}</td>
                        </tr>
                    `;
                });


                html += `</tbody></table>`;

                $container.html(html);  // Assuming $container is the container where you want to show the table
            } else {
                $container.html('<p>No data found.</p>');
            }
        }
        ,
            error: function () {
                $container.html('<div class="text-danger text-center py-4">Failed to load investment data.</div>');
            }
        });
    });
});


</script>
@endpush
