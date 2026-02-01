@extends('layouts.admin')
@section('title','Additional Setup - Security')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            {{-- Form for Creating and Editing Security Information --}}
            <div class="col-md-4">
                <div class="card card-round mb-0">
                    <div class="card-header project-details-card-header">
                        <h4 class="project-details-card-header-title" id="form-title">
                            <i class='bx bx-shield-quarter bx-tada'></i> Create New Security Info
                        </h4>
                    </div>
                    <div class="card-body">
                        <form id="securityInfoForm" action="{{ route('project-security-information.store') }}" method="POST">
                            @csrf
                            {{-- This div will be used by JavaScript to add the @method('PUT') for updates --}}
                            <div id="form-method-spoofing"></div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="name">Security Information <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control custom-input" id="name" placeholder="Enter Security Information" required>
                                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer p-0">
                                <div class="hstack gap-2 justify-content-center pt-4 pb-3">
                                    {{-- This button resets the form to "Create" mode --}}
                                    <button type="button" id="reset-form-btn" class="w-25 cancel-button-1 p-1" style="display: none;"><i class="bx bx-refresh fs-23"></i> Reset</button>
                                    {{-- This button submits for both creating and updating --}}
                                    <button type="submit" id="submit-btn" class="w-75 submit-button-1"><i class='bx bx-upload bx-flashing'></i> Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Table to Display Security Information --}}
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i> All Security Information</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display table table-striped table-hover basic-datatables">
                                <thead>
                                    <tr>
                                        <th class="text-center">Sl</th>
                                        <th class="text-start">Security Information</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($projectSecurityInformations as $projectSecurityInformation)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-start">{{ $projectSecurityInformation->name }}</td>
                                        <td class="text-center">
                                            @can('Toggle AdditionalSetting')
                                            <form action="{{ route('project-security-information.toggle', $projectSecurityInformation->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $projectSecurityInformation->status == 1 ? 'status-box-1' : 'status-box-2' }}">
                                                    {{ $projectSecurityInformation->status == 1 ? 'Active' : 'Inactive' }}
                                                </button>
                                            </form>
                                            @endcan
                                        </td>
                                        <td class="text-center">
                                            <div class="form-button-action">
                                                @can('Update AdditionalSetting')
                                                {{-- This button populates the form on the left --}}
                                                <button type="button" class="btn btn-primary btn-link btn-lg me-2"
                                                        data-security-info='{!! json_encode($projectSecurityInformation) !!}'
                                                        onclick="populateEditForm(this)"
                                                        data-bs-toggle="tooltip" title="Edit Security Info">
                                                    <i class='bx bxs-edit bx-tada'></i>
                                                </button>
                                                @endcan

                                                @can('Delete AdditionalSetting')
                                                <form id="delete-security-info-form-{{ $projectSecurityInformation->id }}" action="{{ route('project-security-information.destroy', $projectSecurityInformation->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="#" class="btn btn-link btn-danger btn-lg"
                                                       onclick="confirmSecurityInfoDelete(event, {{ $projectSecurityInformation->id }})"
                                                       data-bs-toggle="tooltip" title="Delete">
                                                        <i class='bx bx-trash-alt'></i>
                                                    </a>
                                                </form>
                                                @endcan
                                            </div>
                                        </td>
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
@endsection

@push('scripts')
<script>
    // Function to populate the form on the left for editing
    function populateEditForm(button) {
        const securityInfo = JSON.parse(button.dataset.securityInfo);
        const form = $('#securityInfoForm');
        // Construct the update URL using the new route
        const updateUrl = `{{ route('project-security-information.update', ':id') }}`.replace(':id', securityInfo.id);

        // Change form title and submit button text
        $('#form-title').html("<i class='bx bxs-edit bx-tada'></i> Edit Security Info");
        $('#submit-btn').html("<i class='bx bx-upload bx-flashing'></i> Update");

        // Update form's action and add the PUT method for spoofing
        form.attr('action', updateUrl);
        $('#form-method-spoofing').html('@method("PUT")');

        // Populate the form field
        form.find('[name="name"]').val(securityInfo.name);

        // Show the reset button and adjust button widths
        $('#reset-form-btn').show();
        $('#submit-btn').removeClass('w-75').addClass('w-50');
        $('#reset-form-btn').removeClass('w-25').addClass('w-25');

        // Scroll to the form for better user experience
        $('html, body').animate({
            scrollTop: form.offset().top - 20
        }, 500);
    }

    // Function to reset the form to its initial "Create New" state
    function resetForm() {
        const form = $('#securityInfoForm');
        const storeUrl = `{{ route('project-security-information.store') }}`;

        // Restore original title and button text
        $('#form-title').html("<i class='bx bx-shield-quarter bx-tada'></i> Create New Security Info");
        $('#submit-btn').html("<i class='bx bx-upload bx-flashing'></i> Submit");

        // Restore original action and remove the PUT method spoofing
        form.attr('action', storeUrl);
        $('#form-method-spoofing').html('');

        // Use the native form reset
        form.trigger('reset');

        // Hide the reset button and restore original button width
        $('#reset-form-btn').hide();
        $('#submit-btn').removeClass('w-50').addClass('w-75');
    }

    // SweetAlert confirmation for deleting an item
    function confirmSecurityInfoDelete(event, id) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-security-info-form-${id}`).submit();
            }
        });
    }

    // Event listener for the reset button
    $(document).ready(function() {
        $('#reset-form-btn').on('click', function() {
            resetForm();
        });
    });
</script>
@endpush
