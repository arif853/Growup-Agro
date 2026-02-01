<div id="add-investor" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form action="{{ route('investor.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Create Investor</h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <input type="hidden" name="modal_id" value="#add-investor">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="name">Full Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="name" placeholder="Enter Full Name" value="{{ old('name') }}" required>
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="phone">Phone Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="phone" placeholder="Enter Phone Number" value="{{ old('phone') }}" required>
                                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="email">Email Address<span class="text-danger">*</span></label>
                                    <input type="email" class="form-control custom-input" name="email" placeholder="Email Address" value="{{ old('email') }}" required>
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="district">District<span class="text-danger">*</span></label>
                                    <select class="form-select form-control custom-input select2" name="district_id" id="district" required>
                                        <option value="" disabled selected>--Select--</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('district_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <input type="text" class="form-control custom-input" name="address" placeholder="Address" value="{{ old('address') }}">
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="city">City/Upazila<span class="text-danger">*</span></label>
                                    <select class="form-select form-control custom-input select2" name="upazila_id" id="city" required {{ old('district_id') ? '' : 'disabled' }}>
                                        <option value="" disabled selected>--Select--</option>
                                        @if(old('district_id'))
                                            @php
                                                $upazilas = \App\Models\Upazila::where('district_id', old('district_id'))->get();
                                            @endphp
                                            @foreach($upazilas as $upazila)
                                                <option value="{{ $upazila->id }}" {{ old('upazila_id') == $upazila->id ? 'selected' : '' }}>{{ $upazila->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('upazila_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="image">Image</label>
                                    <input type="file" class="form-control custom-input" id="imageInput" name="image" accept="image/*">
                                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <img id="imagePreview" class="border border-1 border-black rounded mt-2" src="{{ old('image_preview') ? asset(old('image_preview')) : asset('frontend/assets/images/gallery.jpg') }}" width="120px" height="85px">
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="nid">Nid Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="nid" placeholder="Enter NID Number" value="{{ old('nid') }}" required>
                                    @error('nid') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control custom-input" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-12 d-flex justify-content-end">
                                <div class="d-flex align-items-center ms-3">
                                    <div class="form-check form-switch me-2">
                                        <input class="form-check-input me-2" type="checkbox" role="switch" name="has_nominee" id="nomineeToggle" {{ old('has_nominee', true) ? 'checked' : '' }}>
                                    </div>
                                    <label class="form-check-label mt-0 me-2 text-dark">Has Nominee</label>
                                </div>
                            </div>
                            <div class="col-lg-12" id="nomineeSection" style="{{ old('has_nominee', true) ? '' : 'display: none;' }}">
                                <div class="mt-3 custom-border-success-1 custom-bg-success-100 rounded">
                                    <div class="p-2 card-body">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="nominee_name">Nominee Name<span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control custom-input nominee-field" name="nominee_name" placeholder="Nominee Name" value="{{ old('nominee_name') }}" {{ old('has_nominee', true) ? 'required' : '' }}>
                                                    @error('nominee_name') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="relation">Relation<span class="text-danger">*</span></label>
                                                    <select class="form-control custom-input nominee-field" name="relation_id" id="relation" {{ old('has_nominee', true) ? 'required' : '' }}>
                                                        <option value="" selected disabled>--Select--</option>
                                                        @foreach ($relations as $relation)
                                                        <option value="{{ $relation->id }}" {{ old('relation_id') == $relation->id ? 'selected' : '' }}>{{ $relation->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('relation_id') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="nominee_contact">Nominee Contact Number</label>
                                                    <input type="tel" class="form-control custom-input" name="nominee_contact" placeholder="Nominee Contact Number" value="{{ old('nominee_contact') }}">
                                                    @error('nominee_contact') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="nominee_nid">Nominee NID Number</label>
                                                    <input type="text" class="form-control custom-input" name="nominee_nid" placeholder="Nominee NID Number" value="{{ old('nominee_nid') }}">
                                                    @error('nominee_nid') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="nominee_address">Nominee Address</label>
                                                    <input type="text" class="form-control custom-input" name="nominee_address" placeholder="Nominee Address" value="{{ old('nominee_address') }}">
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
                        <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
    .select2-container--bootstrap {
        z-index: 9999 !important;
    }
</style>
<script>
    $(document).ready(function() {

        @if(session('show_modal'))
            $("{{ session('show_modal') }}").modal('show');
        @endif

        // Initialize select2 when modal is shown
        $('#add-investor').on('shown.bs.modal', function() {
            $('#district, #city, #relation').select2({
                dropdownParent: $('#add-investor'),
                dropdownAutoWidth: true,
                width: '100%'
            });
        });

        // Reset select2 when modal is hidden
        $('#add-investor').on('hidden.bs.modal', function() {
            // Only reset if there are no validation errors
            @if(!$errors->any())
                $('#district, #city').val(null).trigger('change');
                $('#city').prop('disabled', true);
            @endif
        });

        // Nominee toggle functionality
        const nomineeToggle = $('#nomineeToggle');
        const nomineeSection = $('#nomineeSection');
        const nomineeFields = $('.nominee-field');

        nomineeToggle.change(function() {
            if ($(this).is(':checked')) {
                nomineeSection.fadeIn();
                nomineeFields.prop('required', true);
            } else {
                nomineeSection.fadeOut();
                nomineeFields.prop('required', false);
            }
        });


        // Image preview functionality
        $('#imageInput').change(function() {
            const file = this.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size should be less than 2MB');
                    $(this).val('');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            } else {
                $('#imagePreview').attr('src', "{{ asset('frontend/assets/images/gallery.jpg') }}");
            }
        });

        // District change handler
        $('#district').change(function() {
            const districtId = $(this).val();
            const citySelect = $('#city');

            if (districtId) {
                citySelect.prop('disabled', false);

                $.ajax({
                    url: '/investment/dashboard/upazilas/' + districtId,
                    type: 'GET',
                    success: function(data) {
                        citySelect.empty().append('<option value="" disabled selected>--Select--</option>');

                        $.each(data, function(key, value) {
                            citySelect.append($('<option>', {
                                value: value.id,
                                text: value.name
                            }));
                        });
                    },
                    error: function(xhr) {
                        console.error('Error loading upazilas:', xhr.responseText);
                        citySelect.empty().append('<option value="" disabled selected>Error loading data</option>');
                    }
                });
            } else {
                citySelect.empty().append('<option value="" disabled selected>Select District First</option>')
                             .prop('disabled', true);
            }
        });

        // Initialize based on old input
        @if(old('district_id'))
            $('#district').trigger('change');
        @endif
    });
</script>
@endpush
