@extends('layouts.admin')
@section('title','Board Of Director')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title">
                                <i class='bx bx-list-ul bx-tada'></i> Board Of Director List
                            </h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#createModal">
                                <i class="bx bx-message-square-add bx-tada"></i> Add Member
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display table table-striped table-hover basic-datatables">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Board Of Director</th>
                                        <th>Contact</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($members as $member)
                                    <tr>
                                        <td>{{ $member->sl_no }}</td>
                                        <td>
                                            <div class="d-flex align-items-center overflow-hidden w-100">
                                                <img src="{{ $member->image ? asset('storage/'.$member->image) : 'admin/assets/img/user.jpg' }}"
                                                     class="rounded border avatar avatar-md me-2" alt="img" style="height: 70px; width: 70px;">
                                                <div class="w-100">
                                                    <a href="#" class="text-start">
                                                        <p class="expense-title-1 mb-0">{{ $member->name }}</p>
                                                    </a>
                                                    <a href="#" class="text-start">
                                                        <p class="expense-title-2 mb-0">{{ $member->designation }}</p>
                                                    </a>
                                                    <div class="w-100">
                                                        <p class="project-semi-title-3 mt-2 mb-0">
                                                            <i class="bx bxs-map me-1"></i>{{ $member->address }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
                                                <div class="d-flex align-items-center">
                                                    <a href="tel:{{ $member->contact_no }}" class="w-100 project-semi-title-3">
                                                        <i class="bx bx-phone me-1"></i>{{ $member->contact_no }}
                                                    </a>
                                                </div>
                                            </div>
                                            @if($member->email)
                                            <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
                                                <div class="d-flex align-items-center">
                                                    <a href="mailto:{{ $member->email }}" class="w-100 project-semi-title-3">
                                                        <i class="bx bx-envelope me-1"></i>{{ $member->email }}
                                                    </a>
                                                </div>
                                            </div>
                                            @endif
                                        </td>
                                        <td class="text-center">

                                            <div class="button r" id="button-1">
                                                <input type="checkbox" class="checkbox toggle-status"
                                                    data-url="{{ route('board-of-director.toggle-status', $member->id) }}"
                                                    {{ $member->status == 0 ? 'checked' : '' }}>
                                                <div class="knobs"></div>
                                                <div class="layer"></div>
                                            </div>
                                            <div class="mt-2 form-button-action align-items-center">
                                                <button class="btn btn-info btn-link btn-md btn-edit"
                                                        data-member="{{ json_encode($member) }}"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal"
                                                        data-bs-title="Edit">
                                                    <i class="bx bxs-edit bx-tada"></i>
                                                </button>
                                                <button class="btn btn-danger btn-link btn-md btn-delete"
                                                        data-url="{{ route('board-of-director.destroy', $member->id) }}"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-title="Delete">
                                                    <i class="bx bx-trash-alt"></i>
                                                </button>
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

<!-- Create Modal -->
<div id="createModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <form id="createForm" action="{{ route('board-of-director.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h4 class="project-details-card-header-title">
                        <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Add Committee Member
                    </h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row px-2">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control custom-input" placeholder="Name" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Designation <span class="text-danger">*</span></label>
                                <input type="text" name="designation" class="form-control custom-input" placeholder="Designation" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Serial Number <span class="text-danger">*</span></label>
                                <input type="number" name="sl_no" class="form-control custom-input" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" class="form-control custom-input" required>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="image">Image</label>
                                <input type="file" name="image" class="form-control custom-input" id="image">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <img id="imagePreview" class="border border-1 border-black rounded"
                                     src="{{ asset('frontend/assets/images/gallery.jpg') }}"
                                     width="120px" height="85px" style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mt-3 p-3 custom-border-purple-1 custom-bg-purple-100 rounded">
                                <div class="card-body p-3 pt-2">
                                    <a class="align-items-center" role="button">
                                        <h5 class="pb-1 pt-2 m-0 d-flex align-items-center justify-content-center client-main-title">
                                            Contact <i class="bx bx-badge-check text-success ms-1"></i>
                                        </h5>
                                    </a>
                                </div>
                                <div class="pt-2 pb-2 card-body client-details-inner">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Phone Number <span class="text-danger">*</span></label>
                                                <input type="text" name="contact_no" class="form-control custom-input"
                                                       placeholder="Contact Number" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Email Address</label>
                                                <input type="email" name="email" class="form-control custom-input"
                                                       placeholder="Email Address">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="address">Address <span class="text-danger">*</span></label>
                                                <input type="text" name="address" class="form-control custom-input"
                                                       placeholder="Address" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </a>
                        <button type="submit" class="submit-button-1">
                            <i class='bx bx-upload bx-flashing'></i> Submit
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h4 class="project-details-card-header-title">
                        <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Edit Committee Member
                    </h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row px-2">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_name" class="form-control custom-input" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Designation <span class="text-danger">*</span></label>
                                <input type="text" name="designation" id="edit_designation" class="form-control custom-input" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Serial Number <span class="text-danger">*</span></label>
                                <input type="number" name="sl_no" id="edit_sl_no" class="form-control custom-input" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="edit_status">Status</label>
                                <select name="status" id="edit_status" class="form-control custom-input" required>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="edit_image">Image</label>
                                <input type="file" name="image" class="form-control custom-input" id="edit_image">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <img id="editImagePreview" class="border border-1 border-black rounded"
                                     width="120px" height="85px" style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mt-3 p-3 custom-border-purple-1 custom-bg-purple-100 rounded">
                                <div class="card-body p-3 pt-2">
                                    <a class="align-items-center" role="button">
                                        <h5 class="pb-1 pt-2 m-0 d-flex align-items-center justify-content-center client-main-title">
                                            Contact <i class="bx bx-badge-check text-success ms-1"></i>
                                        </h5>
                                    </a>
                                </div>
                                <div class="pt-2 pb-2 card-body client-details-inner">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Phone Number <span class="text-danger">*</span></label>
                                                <input type="text" name="contact_no" id="edit_contact_no"
                                                       class="form-control custom-input" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Email Address</label>
                                                <input type="email" name="email" id="edit_email" class="form-control custom-input">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="edit_address">Address <span class="text-danger">*</span></label>
                                                <input type="text" name="address" id="edit_address"
                                                       class="form-control custom-input" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </a>
                        <button type="submit" class="submit-button-1">
                            <i class='bx bx-upload bx-flashing'></i> Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
$(document).ready(function() {
    // Image preview for create modal
    $('#image').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    // Image preview for edit modal
    $('#edit_image').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#editImagePreview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    // Edit button click handler
    $('.btn-edit').click(function() {
        const member = $(this).data('member');
        const url = "{{ route('board-of-director.update', ':id') }}".replace(':id', member.id);

        $('#editForm').attr('action', url);
        $('#edit_name').val(member.name);
        $('#edit_designation').val(member.designation);
        $('#edit_sl_no').val(member.sl_no);
        $('#edit_contact_no').val(member.contact_no);
        $('#edit_email').val(member.email);
        $('#edit_address').val(member.address);
        $('#edit_status').val(member.status ? '1' : '0');

        // Set image preview
        if(member.image) {
            $('#editImagePreview').attr('src', "{{ asset('storage') }}/" + member.image);
        } else {
            $('#editImagePreview').attr('src', "{{ asset('frontend/assets/images/gallery.jpg') }}");
        }
    });

    // Delete button click handler with SweetAlert
    $('.btn-delete').click(function(e) {
        e.preventDefault();
        const url = $(this).data('url');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if(response.success) {
                            $.notify(
                                {
                                    message: "<strong>" + response.message + "</strong>",
                                    icon: 'fas fa-check-circle',
                                },
                                {
                                    type: "success",
                                    delay: 3000,
                                    placement: {
                                        from: "top",
                                        align: "right"
                                    },
                                    z_index: 99999
                                }
                            );
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function(xhr) {
                        $.notify(
                            {
                                message: "<strong>Error deleting member. Please try again.</strong>",
                                icon: 'fas fa-exclamation-circle',
                            },
                            {
                                type: "danger",
                                delay: 3000,
                                placement: {
                                    from: "top",
                                    align: "right"
                                },
                                z_index: 99999
                            }
                        );
                    }
                });
            }
        });
    });

// Status toggle handler with SweetAlert
    $('.toggle-status').change(function() {
        const url = $(this).data('url');
        const isChecked = $(this).is(':checked');
        const memberId = $(this).closest('tr').find('td:first').text();
        const memberName = $(this).closest('tr').find('.expense-title-1').text();
        const statusText = isChecked ? 'activate' : 'deactivate';
        const checkbox = $(this); // Store reference to the checkbox

        Swal.fire({
            title: 'Are you sure?',
            html: `Do you want to ${statusText} <strong>${memberName}</strong> (Serial: ${memberId})?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: `Yes, ${statusText} it!`,
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // User confirmed, proceed with AJAX
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: isChecked ? 1 : 0
                    },
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                title: 'Status Updated!',
                                html: `<strong>${memberName}</strong> (Serial: ${memberId}) has been ${statusText}d.`,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });

                            $.notify(
                                {
                                    message: `<strong>${memberName} status updated to ${statusText}d</strong>`,
                                    icon: 'fas fa-check-circle',
                                },
                                {
                                    type: "success",
                                    delay: 3000,
                                    placement: {
                                        from: "top",
                                        align: "right"
                                    },
                                    z_index: 99999
                                }
                            );
                        }
                    },
                    error: function() {
                        $.notify(
                            {
                                message: "<strong>Error updating status. Please try again.</strong>",
                                icon: 'fas fa-exclamation-circle',
                            },
                            {
                                type: "danger",
                                delay: 3000,
                                placement: {
                                    from: "top",
                                    align: "right"
                                },
                                z_index: 99999
                            }
                        );
                        // Revert the toggle if there's an error
                        checkbox.prop('checked', !isChecked);
                    }
                });
            } else {
                // User cancelled, revert the toggle
                checkbox.prop('checked', !isChecked);
            }
        });
    });

    // Form submission handling with notifications
    $('#createForm, #editForm').submit(function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = new FormData(form[0]);
        const isCreateForm = form.attr('id') === 'createForm';
        const successMessage = isCreateForm ? 'Committee member added successfully' : 'Committee member updated successfully';

        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if(response.success) {
                    $.notify(
                        {
                            message: "<strong>" + response.message + "</strong>",
                            icon: 'fas fa-check-circle',
                        },
                        {
                            type: "success",
                            delay: 3000,
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            z_index: 99999
                        }
                    );

                    // Close the modal
                    if (isCreateForm) {
                        $('#createModal').modal('hide');
                    } else {
                        $('#editModal').modal('hide');
                    }

                    // Reset form and reload after a delay
                    form.trigger('reset');
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                let errorMessages = [];

                for (const field in errors) {
                    errorMessages.push(errors[field][0]);
                }

                $.notify(
                    {
                        message: "<strong>" + errorMessages.join('<br>') + "</strong>",
                        icon: 'fas fa-exclamation-circle',
                    },
                    {
                        type: "danger",
                        delay: 5000,
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        z_index: 99999
                    }
                );
            }
        });
    });

    // Reset create form when modal is closed
    $('#createModal').on('hidden.bs.modal', function () {
        $('#createForm').trigger('reset');
        $('#imagePreview').attr('src', "{{ asset('frontend/assets/images/gallery.jpg') }}");
    });
});
</script>
@endpush
