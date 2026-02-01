<div id="add-investor-info" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title">
                    <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Investor Information
                </h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ isset($investor) ? route('investor.information.update', $investor->id) : route('investor.information.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($investor))
                    @method('PUT')
                @endif
                <div class="modal-body">
                    <div class="card-body">
                            <div class="row">
                                <!-- CONTACT INFO SECTION -->
                                <div class="col-lg-12 method-section">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Phone Number</label>
                                                <input type="text" class="form-control custom-input" name="phone"
                                                    placeholder="01XXXXXXXXX" value="{{$investor->phone ?? ''}}">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Email Address</label>
                                                <input type="email" class="form-control custom-input" name="email"
                                                    placeholder="email@example.com" value="{{$investor->email ?? ''}}">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="district">District<span class="text-danger">*</span></label>
                                                <select class="form-select form-control custom-input select2"
                                                    name="district_id" id="district" required>
                                                    <option value="" disabled selected>--Select--</option>
                                                    @foreach ($districts as $district)
                                                        <option value="{{ $district->id }}" {{ $district->id == $investor->district_id ? 'selected' : '' }}>{{ $district->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="city">City/Upazila<span class="text-danger">*</span></label>
                                                <select class="form-select form-control custom-input select2"
                                                    name="upazila_id" id="city" required>
                                                    <option value="" selected disabled>--Select--</option>
                                                    @if ($investor->district_id)
                                                        @foreach ($upazilas as $upazila )
                                                        <option value="{{ $upazila->id }}" {{ $upazila->id == $investor->upazila_id ? 'selected' : '' }}>{{ $upazila->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="nid">NID Number</label>
                                                <input type="text" class="form-control custom-input" name="nid"
                                                    placeholder="NID Number" value="{{$investor->nid ?? ''}}">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="address">Address</label>
                                                <input type="text" class="form-control custom-input" name="address"
                                                    placeholder="Address..." value="{{$investor->address ?? ''}}">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="nid_front">NID Front</label>
                                                <input type="file" class="form-control custom-input" name="nid_front" id="nid_front" accept="image/*">
                                                <div class="mt-2">
                                                    @if ($investor->nid_front)
                                                    <img id="preview_nid_front" src="{{ asset('storage/'.$investor->nid_front) }}" alt="NID Front Preview"
                                                        style="max-width:100%; height:150px; border:1px solid #ddd; border-radius:6px; padding:5px; object-fit:cover;">
                                                    @else
                                                    <img id="preview_nid_front" src="#" alt="NID Front Preview"
                                                        style="display:none; max-width:100%; height:150px; border:1px solid #ddd; border-radius:6px; padding:5px; object-fit:cover;">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="nid_back">NID Back</label>
                                                <input type="file" class="form-control custom-input" name="nid_back" id="nid_back" accept="image/*">
                                                <div class="mt-2">
                                                    @if ($investor->nid_back)
                                                    <img id="preview_nid_back" src="{{ asset('storage/'.$investor->nid_back) }}" alt="NID Back Preview"
                                                        style="max-width:100%; height:150px; border:1px solid #ddd; border-radius:6px; padding:5px; object-fit:cover;">
                                                    @else
                                                    <img id="preview_nid_back" src="#" alt="NID Back Preview"
                                                        style="display:none;  max-width:100%; height:150px; border:1px solid #ddd; border-radius:6px; padding:5px; object-fit:cover;">
                                                    @endif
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
                        <a href="#" class="create-btn-danger" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </a>
                        <button class="create-btn-success">
                            <i class='bx bx-upload bx-flashing'></i> Save
                        </button>
                    </div>
                </div>
            </form>
        </div>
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
    // Preview for NID Front
    $('#nid_front').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview_nid_front').attr('src', e.target.result).show();
            }
            reader.readAsDataURL(file);
        } else {
            $('#preview_nid_front').hide().attr('src', '#');
        }
    });

    // Preview for NID Back
    $('#nid_back').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview_nid_back').attr('src', e.target.result).show();
            }
            reader.readAsDataURL(file);
        } else {
            $('#preview_nid_back').hide().attr('src', '#');
        }
    });
});
</script>
<script>
    $(document).ready(function() {
        // Initialize select2 when modal is shown
        $('#add-investor-info').on('shown.bs.modal', function() {
            $('#district, #city').select2({
                dropdownParent: $('#add-investor-info'),
                dropdownAutoWidth: true,
                width: '100%'
            });
        });

        // District change handler
        $('#district').change(function() {
            const districtId = $(this).val();
            const citySelect = $('#city');

            if (districtId) {

                $.ajax({
                    url: '/investor/upazilas/' + districtId,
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

    });
</script>
@endpush
