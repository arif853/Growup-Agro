@extends('layouts.admin')
@section('title','Project Configuration')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            {{-- Form for Creating and Editing Business Types --}}
            <div class="col-md-4">
                <div class="card card-round mb-0">
                    <div class="card-header project-details-card-header text-center d-flex justify-content-between">
                        <h4 class="project-details-card-header-title" id="form-title">
                            <i class="bx bx-edit bx-tada"></i> Create New Business Type
                        </h4>
                    </div>
                    <form id="businessTypeForm" action="{{ route('investment.growup.business-types.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{-- This div will be used by JavaScript to add the @method('PUT') for updates --}}
                        <div id="form-method-spoofing"></div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="name">Business Type Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control custom-input" id="name" name="name"
                                            placeholder="Business Type Name" required>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="code">Business Type ID</label>
                                        <input type="text" class="form-control custom-input" id="code" name="code"
                                            placeholder="Business Type ID">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="create_date">Create Date</label>
                                        <input type="date" class="form-control custom-input" id="create_date" name="create_date">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-select form-control custom-input" id="status" name="status">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <div class="hstack gap-2 justify-content-center p-3">
                                {{-- This button will reset the form --}}
                                <button type="button" id="reset-form-btn" class="w-25 cancel-button-1 p-1" style="display: none;"><i class="bx bx-refresh"></i> Cancel</button>
                                {{-- This button submits the form for both creating and updating --}}
                                <button type="submit" id="submit-btn" class="w-75 submit-button-1"><i class="bx bx-upload bx-flashing"></i> Create</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Table to Display Business Types --}}
            <div class="col-md-8">
                <div class="card card-round">
                   <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                            <div class="table-title">
                                <h4 class="project-details-card-header-title"><i class="bx bx-list-ul bx-tada"></i> All Business Types</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="add-row" class="display table table-striped table-hover basic-datatables">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Business Type Name</th>
                                        <th class="text-center">Projects</th>
                                        @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig'])
                                        <th class="text-center">Action</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($businesstypes as $key => $businesstype)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            <p class="expense-title-1 mb-0">{{ $businesstype->name }}</p>
                                            <p class="fs-12 m-0 p-0 mt-1 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{$businesstype->code}})</span></p>
                                        </td>
                                        <td class="text-center">
                                            <div class="border border-dashed bg-white rounded p-2 m-0">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center">
                                                        <span class="d-block border border-2 h-15 border-success rounded-5 me-2"></span>
                                                        <div class="text-start">
                                                            <p class="project-semi-title-3">Projects Inside</p>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="d-flex align-items-center custom-border-success-1 btn p-1 px-2 custom-bg-success-100 fs-10 text-black-1 brn-business-type" data-id="{{$businesstype->id}}"
                                                        data-bs-toggle="modal" data-bs-target="#projectListModalBusinessType">
                                                        <span class="me-2 project-semi-title-3">{{$businesstype->projects->count()}}</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig'])
                                        <td class="text-center">
                                             @can('Toggle ProjectConfig')
                                            <form action="{{ route('investment.growup.business-types.toggle-status', $businesstype->id) }}" method="GET" class="d-inline p-0 m-0">
                                                <div class="button r" id="button-1">
                                                    <input type="checkbox"
                                                        class="checkbox status-toggle"
                                                        data-entity="Business Type"
                                                        {{ $businesstype->status == 0 ? 'checked' : '' }}>
                                                    <div class="knobs"></div>
                                                    <div class="layer"></div>
                                                </div>
                                            </form>
                                            @endcan
                                            <div class="mt-2 form-button-action align-items-center">
                                                @can('Update ProjectConfig')
                                                {{-- This button triggers the JavaScript to populate the form for editing --}}
                                                <button type="button" class="btn btn-primary btn-link btn-md"
                                                        data-business='{!! json_encode($businesstype) !!}'
                                                        onclick="populateEditForm(this)"
                                                        data-bs-toggle="tooltip" data-bs-title="Edit Business Type">
                                                    <i class="bx bxs-edit bx-tada"></i>
                                                </button>
                                                @endcan
                                                @can('Delete ProjectConfig')
                                                <form id="deleteBusinessType-{{ $businesstype->id }}" action="{{ route('investment.growup.business-types.destroy', $businesstype->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="#" class="btn btn-warning btn-link btn-md"
                                                        onclick="confirmBusinessTypeDelete(event, {{ $businesstype->id }})"
                                                        data-bs-toggle="tooltip" data-bs-title="Delete">
                                                        <i class="bx bx-trash-alt"></i>
                                                    </a>
                                                </form>
                                                @endcan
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

{{-- This modal is for displaying projects and remains unchanged --}}
<div class="modal fade" id="projectListModalBusinessType" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Projects Under this Business Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Content will be loaded via AJAX --}}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Function to populate the form for editing
    function populateEditForm(button) {
        const businessType = JSON.parse(button.dataset.business);
        const form = $('#businessTypeForm');
        // Construct the update URL dynamically
        const updateUrl = `{{ route('investment.growup.business-types.update', ':id') }}`.replace(':id', businessType.id);

        // Change form title and submit button text/style
        $('#form-title').html('<i class="bx bx-edit bx-tada"></i> Edit Business Type');
        $('#submit-btn').html('<i class="bx bx-upload bx-flashing"></i> Update');

        // Update form's action attribute and add POST method for Laravel
        form.attr('action', updateUrl);
        $('#form-method-spoofing').html('@method("POST")');

        // Populate the form fields with data from the selected row
        form.find('[name="name"]').val(businessType.name);
        form.find('[name="code"]').val(businessType.code);
        form.find('[name="create_date"]').val(businessType.create_date);
        form.find('[name="status"]').val(businessType.status);


        // Show the reset button and adjust button widths
        $('#reset-form-btn').show();
        $('#submit-btn').removeClass('w-75').addClass('w-50');
        $('#reset-form-btn').removeClass('w-25').addClass('w-25');

        // Scroll to the form for better user experience
        $('html, body').animate({
            scrollTop: form.offset().top - 20
        }, 500);
    }

    // Function to reset the form to its initial "create" state
    function resetForm() {
        const form = $('#businessTypeForm');
        const storeUrl = `{{ route('investment.growup.business-types.store') }}`;

        // Restore original title and button text
        $('#form-title').html('<i class="bx bx-edit bx-tada"></i> Create New Business Type');
        $('#submit-btn').html('<i class="bx bx-upload bx-flashing"></i> Create');

        // Restore original action and remove the PUT method
        form.attr('action', storeUrl);
        $('#form-method-spoofing').html('');

        // Use the native form reset and set default status
        form.trigger('reset');
        form.find('[name="status"]').val('1');

        // Hide the reset button and restore original button width
        $('#reset-form-btn').hide();
        $('#submit-btn').removeClass('w-50').addClass('w-75');
    }

    // SweetAlert confirmation for deletion
    function confirmBusinessTypeDelete(event, id) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: 'This Business Type will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`deleteBusinessType-${id}`).submit();
            }
        });
    }

    $(document).ready(function () {
        // Event listener for the reset button
        $('#reset-form-btn').on('click', function() {
            resetForm();
        });

        // Handler for status toggle switch
        $('.status-toggle').on('change', function (e) {
            const checkbox = $(this);
            const form = checkbox.closest('form');
            // The logic here is reversed because the change event fires *after* the state has changed.
            // If it's now checked, it means the user wants to set it to Active (value 1).
            const newStatus = checkbox.is(':checked') ? 'Inactive' : 'Active';
            const entity = checkbox.data('entity') || 'item';

            e.preventDefault();

            Swal.fire({
                title: 'Confirm Status Change',
                text: `Set this ${entity} to ${newStatus}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                } else {
                    // Revert the checkbox state if the user cancels
                    checkbox.prop('checked', !checkbox.is(':checked'));
                }
            });
        });

        // AJAX call to fetch and display projects in a modal
        $(document).on('click', '.brn-business-type', function () {
            let businessTypeId = $(this).data('id');
            let modalBody = $('#projectListModalBusinessType .modal-body');
            modalBody.html('<p class="text-center">Loading...</p>'); // Show loading indicator

            $.ajax({
                url: "{{ route('investment.growup.project.byBusinessType') }}",
                type: "GET",
                data: { business_type_id: businessTypeId },
                success: function (response) {
                    if (response.success && response.data.length > 0) {
                        let projects = response.data;
                        let html = `<div class="table-responsive"><table class="table table-bordered table-striped"><thead><tr>
                                        <th>#</th>
                                        <th>Project Name</th>
                                        <th>Project ID</th>
                                        <th>Created At</th>
                                    </tr></thead><tbody>`;

                        projects.forEach(function (project, index) {
                            let formattedDate = 'N/A';
                            if (project.created_at) {
                                let dateObj = new Date(project.created_at);
                                formattedDate = dateObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                            }
                            html += `<tr>
                                        <td>${index + 1}</td>
                                        <td>${project.project_name ?? 'N/A'}</td>
                                        <td>${project.project_code ?? 'N/A'}</td>
                                        <td>${formattedDate}</td>
                                     </tr>`;
                        });
                        html += `</tbody></table></div>`;
                        modalBody.html(html);
                    } else {
                        modalBody.html('<p class="text-danger text-center">No projects found for this business type.</p>');
                    }
                },
                error: function () {
                    modalBody.html('<p class="text-danger text-center">An error occurred while fetching data.</p>');
                }
            });
        });
    });
</script>
@endpush
