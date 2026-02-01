@extends('layouts.admin')
@section('title','GrowUp Certificates')
@section('content')
<div class="container">
    <div class="page-inner ms-lg-0">
        <div class="row">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title" id="form-card-title">Add New Certificate</div>
                    </div>
                    <div class="card-body">
                        <form id="addCertificateForm" action="{{ route('admin.certificate.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="title" class="form-label">Certificate Title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="e.g., Organic Farming Standard" required>
                            </div>
                            <div class="mb-3">
                                <label for="issuing_authority" class="form-label">Issuing Authority</label>
                                <input type="text" class="form-control" id="issuing_authority" name="issuing_authority" placeholder="e.g., International Organic Certifiers" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="A brief description of the certificate..."></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="image" class="form-label">Main Image</label>
                                    <input class="form-control" type="file" id="image" name="image" required>
                                    <small class="form-text text-muted">High-resolution image for lightbox view.</small>
                                    <div class="mb-3" id="main-image-previews" style="display: none;">
                                        <img id="main-image" src="" alt="Current Image" class="img-thumbnail" width="100">
                                    </div>

                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="thumbnail" class="form-label">Thumbnail Image</label>
                                    <input class="form-control" type="file" id="thumbnail" name="thumbnail" required>
                                    <small class="form-text text-muted">Smaller image for the grid view.</small>
                                    <div class="mb-3" id="image-previews" style="display: none;">
                                        <img id="image-preview-thumb" src="" alt="Current Thumbnail" class="img-thumbnail" width="100">
                                    </div>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="order" name="order" value="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" id="submit-btn" class="btn btn-primary">
                                    <i class="icon-plus"></i> Save Certificate
                                </button>
                                <button type="button" id="cancel-edit-btn" class="btn btn-secondary" style="display: none;">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                     <div class="card-header">
                        <div class="card-title">Certificate List</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">SL</th>
                                        <th scope="col">Main Image</th>
                                        <th scope="col">Thumbnail</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach($certificates as $key => $cert)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            <img src="{{ $cert['image'] }}" alt="Thumbnail" width="60" class="img-thumbnail">
                                        </td>
                                        <td>
                                            <img src="{{ $cert['thumbnail'] }}" alt="Thumbnail" width="60" class="img-thumbnail">
                                        </td>
                                        <td>{{ $cert['title'] }}</td>
                                        <td>
                                            @if($cert['status'] == 1)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="javascript:void(0);"
                                                class="btn btn-sm btn-warning me-1 btn-edit"
                                                data-id="{{ $cert->id }}">
                                                    <i class="icon-note"></i>
                                                </a>
                                            <a href="#" class="btn btn-sm btn-danger delete-certificate" data-id="{{ $cert->id }}">
                                                <i class="icon-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    {{-- End of Loop --}}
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
@push('script')
@push('script')
<script>
$(document).ready(function() {
    const form = $('#addCertificateForm');
    const formCardTitle = $('#form-card-title');
    const submitButton = $('#submit-btn');
    const cancelEditButton = $('#cancel-edit-btn');
    const imagePreviews = $('#image-previews');
    const imagePreviewThumb = $('#image-preview-thumb');
    const mainImagePreviews = $('#main-image-previews');
    const mainImage = $('#main-image');
    const originalFormAction = form.attr('action');

    // --- FORM SUBMISSION LOGIC (from previous step, no changes needed) ---
    form.on('submit', function(e) {
        e.preventDefault(); // Prevent the default browser submission

        // Clear previous errors
        $('.form-control, .form-select').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        var formData = new FormData(this);
        var submitButton = $(this).find('button[type="submit"]');
        var originalButtonText = submitButton.html();

        // Disable button and show loading state
        submitButton.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false, // Important for file uploads
            contentType: false, // Important for file uploads
            dataType: 'json',
            success: function(response) {
                // Use a notification library like Toastr or SweetAlert for better UX
                // Inside your AJAX success function:
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message,
                    icon: 'success'
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message, // Your error message from the server
                    icon: 'error'
                });
            }

                // Reset the form
                $('#addCertificateForm')[0].reset();

                // Optionally, reload the certificate list on the right
                // For a full dynamic update, you'd need another AJAX call to fetch and render the new list
                location.reload();
            },
            error: function(xhr) {
                if (xhr.status === 422) { // Validation Error
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        var field = $('#' + key);
                        field.addClass('is-invalid');
                        field.after('<div class="invalid-feedback">' + value[0] + '</div>');
                    });
                } else {
                    // Generic error
                    alert('An unexpected error occurred. Please try again.');
                }
            },
            complete: function() {
                 // Re-enable button and restore original text
                submitButton.prop('disabled', false).html(originalButtonText);
            }
        });
    });

    // --- NEW: LOGIC TO HANDLE EDIT BUTTON CLICK ---
    $('.table').on('click', '.btn-edit', function() {
        $('#image, #thumbnail').removeAttr('required');
        const certId = $(this).data('id');
        const url = `/admin/certificates/${certId}`; // The 'show' route

        // Fetch the certificate data
        $.get(url, function(data) {
            // Switch form to "Edit Mode"
            formCardTitle.text('Edit Certificate');
            submitButton.html('<i class="icon-check"></i> Update Certificate').removeClass('btn-primary').addClass('btn-success');
            cancelEditButton.show();
            imagePreviews.show();
            mainImagePreviews.show();

            // Change form action and method for updating
            form.attr('action', `/admin/certificates/${certId}`);
            // Add the PUT method spoofing for Laravel
            if (form.find('input[name="_method"]').length === 0) {
                form.append('<input type="hidden" name="_method" value="PUT">');
            }

            // Populate the form fields with fetched data
            $('#title').val(data.title);
            $('#issuing_authority').val(data.issuing_authority);
            $('#description').val(data.description);
            $('#order').val(data.order);
            $('#status').val(data.status);
            imagePreviewThumb.attr('src', data.thumbnail);
            mainImage.attr('src', data.image);
        });
    });

    // --- NEW: LOGIC FOR THE CANCEL BUTTON ---
    cancelEditButton.on('click', function() {
        // Reset form to "Add New" state
        form[0].reset();
        formCardTitle.text('Add New Certificate');
        submitButton.html('<i class="icon-plus"></i> Save Certificate').removeClass('btn-success').addClass('btn-primary');
        cancelEditButton.hide();
        imagePreviews.hide();
        mainImagePreviews.hide();

        // Remove validation error classes and messages
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        // Reset form action and remove method spoofing
        form.attr('action', originalFormAction);
        form.find('input[name="_method"]').remove();
    });
});
</script>

<script>
    $(document).ready(function() {
       $('.delete-certificate').on('click', function(e) {
            e.preventDefault();
            var certificateId = $(this).data('id');
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var url = '/admin/certificates/delete/' + certificateId;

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
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        success: function(response) {
                            if (response.success) {
                                location.reload();
                            } else {
                                alert(response.message);
                            }
                        },
                        error: function(xhr) {
                            alert('An error occurred while deleting the certificate.');
                        }
                    });
                }
            });
        });
    });
</script>

@endpush

