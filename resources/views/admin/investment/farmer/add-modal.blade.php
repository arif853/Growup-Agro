<div id="add-farmer" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i
                        class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Add Farmer</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <form id="addFarmerForm">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="category_name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="name"
                                        placeholder="Farmer name">
                                        <span class="text-danger error-message" id="error-name"></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="category_name">Contact Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="contact_number"
                                        placeholder="Contact Number">
                                        <span class="text-danger error-message" id="error-contact_number"></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="category_name">District <span class="text-danger"></span></label>
                                   <select class="form-control custom-input select2" name="district" id="district">
                                        <option value=""selected disabled>---Please Select---</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->name }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="address">Address <span class="text-danger"></span></label>
                                    <input type="text" class="form-control custom-input" name="address"
                                        placeholder="Address">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="gender">Gender </label>
                                    <select class="form-control custom-input select2" name="gender" id="gender">
                                        <option value=""selected disabled>---Please Select---</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="others">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="email">Email </label>
                                    <input type="email" class="form-control custom-input" name="email"
                                        placeholder="Email">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="address">NID Number</label>
                                    <input type="text" class="form-control custom-input" name="nid_number"
                                        placeholder="Enter NID Number">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control custom-input" name='status'>
                                        <option value=1>Active</option>
                                        <option value=0>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="image">Image</label>
                                    <input type="file" class="form-control custom-input" name="image">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer border-0">
                <div class="modal-button-box">
                    <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>
                        Cancel</a>
                    <a href="javascript:void(0);" class="submit-button-1"id="submitFarmer"><i class='bx bx-upload bx-flashing'></i> Save</a>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

$(document).ready(function () {
    $('#add-farmer').on('shown.bs.modal', function () {
        const modal = $(this);
        modal.find(
            '#district, #gender'
        ).select2({
            dropdownParent: modal,
        });
    });
    $('#submitFarmer').click(function (e) {
        e.preventDefault();

        var form = $('#addFarmerForm')[0]; // Get raw DOM element
        var formData = new FormData(form); // Create FormData object

        $.ajax({
            url: '/farmers/store', // Adjust the endpoint as needed
            method: 'POST',
            data: formData,
            processData: false, // Required for FormData
            contentType: false, // Required for FormData
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // If you're using Laravel
            },
            success: function (response) {
                // alert('Farmer added successfully!');
                $('#farmerTable').DataTable().ajax.reload(null, false);
                $.notify(response.message, "success");
                $('#add-farmer').modal('hide');
                $('#addFarmerForm')[0].reset();
                // Optionally reload your DataTable or UI
            },
           error: function (xhr) {
    $('.error-message').text(''); // Clear all previous errors

    if (xhr.status === 422) {
        let errors = xhr.responseJSON.errors;
        $.each(errors, function (key, messages) {
            $('#error-' + key).text(messages[0]); // Show the first validation message
        });
    } else {
        $.notify("Failed to add farmer.", "error");
    }
}

        });
    });
});

</script>
