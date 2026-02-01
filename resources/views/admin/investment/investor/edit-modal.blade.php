<div id="edit-investor" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form id="editInvestorForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Edit Investor</h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="edit_name">Full Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="name" id="edit_name" placeholder="Enter Full Name" required>
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="edit_phone">Phone Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="phone" id="edit_phone" placeholder="Enter Phone Number" required>
                                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="edit_email">Email Address<span class="text-danger">*</span></label>
                                    <input type="email" class="form-control custom-input" name="email" id="edit_email" placeholder="Email Address" required>
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="edit_district">District<span class="text-danger">*</span></label>
                                    <select class="form-select form-control custom-input select2" name="district_id" id="edit_district" required>
                                        <option value="" disabled selected>--Select--</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('district_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="edit_address">Address</label>
                                    <input type="text" class="form-control custom-input" name="address" id="edit_address" placeholder="Address">
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="edit_city">City/Upazila<span class="text-danger">*</span></label>
                                    <select class="form-select form-control custom-input select2" name="upazila_id" id="edit_city" required disabled>
                                        <option value="" disabled selected>--Select--</option>
                                    </select>
                                    @error('upazila_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="edit_image">Image</label>
                                    <input type="file" class="form-control custom-input" id="edit_imageInput" name="image" accept="image/*">
                                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <img id="edit_imagePreview" class="border border-1 border-black rounded mt-2" src="{{ asset('frontend') }}/assets/images/gallery.jpg" width="120px" height="85px">
                                <input type="hidden" name="current_image" id="edit_current_image">
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="edit_nid">Nid Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="nid" id="edit_nid" placeholder="Enter NID Number" required>
                                    @error('nid') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="edit_status">Status</label>
                                    <select class="form-control custom-input" name="status" id="edit_status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-12 d-flex justify-content-end">
                                <div class="d-flex align-items-center ms-3">
                                    <div class="form-check form-switch me-2">
                                        <input class="form-check-input me-2" type="checkbox" role="switch" name="has_nominee" id="edit_nomineeToggle">
                                    </div>
                                    <label class="form-check-label mt-0 me-2 text-dark">Has Nominee</label>
                                </div>
                            </div>
                            <div class="col-lg-12" id="edit_nomineeSection" style="display: none;">
                                <div class="mt-3 custom-border-success-1 custom-bg-success-100 rounded">
                                    <div class="p-2 card-body">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="edit_nominee_name">Nominee Name<span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control custom-input edit-nominee-field" name="nominee_name" id="edit_nominee_name" placeholder="Nominee Name">
                                                    @error('nominee_name') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="edit_relation">Relation<span class="text-danger">*</span></label>
                                                    <select class="form-control custom-input edit-nominee-field" name="relation_id" id="edit_relation">
                                                        <option value="" selected disabled>--Select--</option>
                                                        @foreach ($relations as $relation)
                                                        <option value="{{ $relation->id }}">{{ $relation->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('relation_id') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="edit_nominee_contact">Nominee Contact Number</label>
                                                    <input type="tel" class="form-control custom-input" name="nominee_contact" id="edit_nominee_contact" placeholder="Nominee Contact Number">
                                                    @error('nominee_contact') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="edit_nominee_nid">Nominee NID Number</label>
                                                    <input type="text" class="form-control custom-input" name="nominee_nid" id="edit_nominee_nid" placeholder="Nominee NID Number">
                                                    @error('nominee_nid') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="edit_nominee_address">Nominee Address</label>
                                                    <input type="text" class="form-control custom-input" name="nominee_address" id="edit_nominee_address" placeholder="Nominee Address">
                                                    @error('nominee_address') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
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
                        <button type="button" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i> Cancel</button>
                        <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Update</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function () {
    let currentUpazilaId = null; // Temporarily store upazila_id

    // Initialize select2 when modal is shown
    $('#edit-investor').on('shown.bs.modal', function () {
        $('#edit_district, #edit_city, #edit_relation').select2({
            dropdownParent: $('#edit-investor'),
            dropdownAutoWidth: true,
            width: '100%'
        });
    });

    // Reset select2 when modal is hidden
    $('#edit-investor').on('hidden.bs.modal', function () {
        $('#editInvestorForm')[0].reset();
        $('#edit_district, #edit_city, #edit_relation').val(null).trigger('change');
        $('#edit_city').prop('disabled', true);
    });

    // Nominee toggle
    $('#edit_nomineeToggle').change(function () {
        const isChecked = $(this).is(':checked');
        $('#edit_nomineeSection').toggle(isChecked);
        $('.edit-nominee-field').prop('required', isChecked);
    });

    // Image preview
    $('#edit_imageInput').change(function () {
        const file = this.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('File size should be less than 2MB');
                $(this).val('');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                $('#edit_imagePreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // District change handler
    $('#edit_district').change(function () {
        const districtId = $(this).val();
        const citySelect = $('#edit_city');

        if (districtId) {
            citySelect.prop('disabled', false);

            $.ajax({
                url: '/investment/dashboard/upazilas/' + districtId,
                type: 'GET',
                success: function (data) {
                    citySelect.empty().append('<option value="" disabled selected>--Select--</option>');

                    $.each(data, function (key, value) {
                        citySelect.append(new Option(value.name, value.id));
                    });

                    if (currentUpazilaId) {
                        citySelect.val(currentUpazilaId).trigger('change');
                    }

                },
                error: function (xhr) {
                    console.error('Error loading upazilas:', xhr.responseText);
                    citySelect.empty().append('<option value="" disabled selected>Error loading data</option>');
                }
            });
        } else {
            citySelect.empty().append('<option value="" disabled selected>Select District First</option>')
                .prop('disabled', true);
        }
    });


});
</script>

@endpush
