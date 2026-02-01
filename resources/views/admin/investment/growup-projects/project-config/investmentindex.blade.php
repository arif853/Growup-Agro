@extends('layouts.admin')
@section('title','Investment Type Configuration')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            {{-- Form for Creating and Editing Investment Types --}}
            <div class="col-md-4">
                <div class="card card-round mb-0">
                    <div class="card-header project-details-card-header text-center d-flex justify-content-between">
                        <h4 class="project-details-card-header-title" id="form-title">
                            <i class="bx bx-edit bx-tada"></i> Create New Investment Type
                        </h4>
                    </div>
                    <form id="investmentTypeForm" action="{{ route('investment.growup.investment-types.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{-- This div will be used by JavaScript to add the @method('PUT') for updates --}}
                        <div id="form-method-spoofing"></div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="name">Investment Type Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control custom-input" id="name" name="name"
                                            placeholder="Investment Type Name" required>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="code">Investment Type ID</label>
                                        <input type="text" class="form-control custom-input" id="code" name="code"
                                            placeholder="Investment Type ID">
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
                                <button type="button" id="reset-form-btn" class="w-25 cancel-button-1 p-1" style="display: none;"><i class="bx bx-refresh fs-23"></i> Cancel</button>
                                {{-- This button submits the form for both creating and updating --}}
                                <button type="submit" id="submit-btn" class="w-75 submit-button-1"><i class="bx bx-upload bx-flashing"></i> Create</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Table to Display Investment Types --}}
            <div class="col-md-8">
                <div class="card card-round">
                   <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                            <div class="table-title">
                                <h4 class="project-details-card-header-title"><i class="bx bx-list-ul bx-tada"></i> All Investment Types</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="add-row" class="display table table-striped table-hover basic-datatables">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Investment Type Name</th>
                                        <th class="text-center">Projects</th>
                                        @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig'])
                                        <th class="text-center">Action</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($investmenttypes as $key => $investmenttype)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            <p class="expense-title-1 mb-0">{{ $investmenttype->name }}</p>
                                            <p class="fs-12 m-0 p-0 mt-1 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{$investmenttype->code}})</span></p>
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
                                                    <button type="button" class="d-flex align-items-center custom-border-success-1 btn p-1 px-2 custom-bg-success-100 fs-10 text-black-1 btn-investment-type" data-id="{{$investmenttype->id}}"
                                                        data-bs-toggle="modal" data-bs-target="#projectListModalInvestmentType">
                                                        <span class="me-2 project-semi-title-3">{{$investmenttype->projects->count()}}</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig'])
                                        <td class="text-center">
                                             @can('Toggle ProjectConfig')
                                            <form action="{{ route('investment.growup.investment-types.toggle-status', $investmenttype->id) }}" method="GET" class="d-inline p-0 m-0">
                                                <div class="button r" id="button-1">
                                                    <input type="checkbox"
                                                        class="checkbox status-toggle"
                                                        data-entity="Investment Type"
                                                        {{ $investmenttype->status == 0 ? 'checked' : '' }}>
                                                    <div class="knobs"></div>
                                                    <div class="layer"></div>
                                                </div>
                                            </form>
                                            @endcan
                                            <div class="mt-2 form-button-action align-items-center">
                                                @can('Update ProjectConfig')
                                                {{-- This button triggers the JavaScript to populate the form for editing --}}
                                                <button type="button" class="btn btn-primary btn-link btn-md"
                                                        data-investment='{!! json_encode($investmenttype) !!}'
                                                        onclick="populateEditForm(this)"
                                                        data-bs-toggle="tooltip" data-bs-title="Edit Investment Type">
                                                    <i class="bx bxs-edit bx-tada"></i>
                                                </button>
                                                @endcan
                                                @can('Delete ProjectConfig')
                                                <form id="deleteInvestmentType-{{ $investmenttype->id }}" action="{{ route('investment.growup.investment-types.destroy', $investmenttype->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="#" class="btn btn-warning btn-link btn-md"
                                                        onclick="confirmInvestmentTypeDelete(event, {{ $investmenttype->id }})"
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

{{-- This modal is for displaying projects --}}
<div class="modal fade" id="projectListModalInvestmentType" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Projects Under this Investment Type</h5>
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
        const investmentType = JSON.parse(button.dataset.investment);
        const form = $('#investmentTypeForm');
        // Construct the update URL dynamically
        const updateUrl = `{{ route('investment.growup.investment-types.update', ':id') }}`.replace(':id', investmentType.id);

        // Change form title and submit button text/style
        $('#form-title').html('<i class="bx bx-edit bx-tada"></i> Edit Investment Type');
        $('#submit-btn').html('<i class="bx bx-upload bx-flashing"></i> Update');

        // Update form's action attribute and add method for Laravel
        form.attr('action', updateUrl);
        $('#form-method-spoofing').html('@method("POST")');

        // Populate the form fields with data from the selected row
        form.find('[name="name"]').val(investmentType.name);
        form.find('[name="code"]').val(investmentType.code);
        form.find('[name="create_date"]').val(investmentType.create_date);
        form.find('[name="status"]').val(investmentType.status);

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
        const form = $('#investmentTypeForm');
        const storeUrl = `{{ route('investment.growup.investment-types.store') }}`;

        // Restore original title and button text
        $('#form-title').html('<i class="bx bx-edit bx-tada"></i> Create New Investment Type');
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
    function confirmInvestmentTypeDelete(event, id) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: 'This Investment Type will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`deleteInvestmentType-${id}`).submit();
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
        $(document).on('click', '.btn-investment-type', function () {
            let investmentTypeId = $(this).data('id');
            let modalBody = $('#projectListModalInvestmentType .modal-body');
            modalBody.html('<p class="text-center">Loading...</p>'); // Show loading indicator

            $.ajax({
                url: "{{ route('investment.growup.project.byInvestmentType') }}", // Assumes you create this new route
                type: "GET",
                data: { investment_type_id: investmentTypeId },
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
                        modalBody.html('<p class="text-danger text-center">No projects found for this investment type.</p>');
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
