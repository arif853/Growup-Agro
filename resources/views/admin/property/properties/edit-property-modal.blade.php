@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
</style>
@endpush
<div id="edit_property_{{ $property->id }}" class="modal fade edit_property" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog-centered modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i> Edit Property</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('property.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="form-label" for="name">Property name<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" id="property_name"
                                        value="{{ old('property_name', $property->property_name) }}"
                                        name="property_name" placeholder="Property name" required>
                                </div>
                            </div>
                             <div class="col-sm-8">
                                <div class="form-group">
                                    <label class="form-label" for="location">Location<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" id="location" name="location" value="{{ old('location', $property->location) }}"
                                        placeholder="Location" required>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="form-label" for="serial_no">Serial No</label>
                                    <select id="serial_no" name="serial_no" class="form-control custom-input select2-dropdown ">
                                        <option value="">Select Serial No</option>
                                        @for ($i = 1; $i <= 1000; $i++)
                                            <option value="{{ $i }}" {{ (old('serial_no', $property->serial_no ?? '') == $i) ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>

                                </div>
                            </div>
                            <div class="col-sm-6 image">
                                <div class="form-group">
                                    <label class="form-label" for="image">Image</label>
                                            <input type="file" class="form-control mb-3 edit_logo custom-input" name="image"
                                            accept="image/*">
                                        @if($property->image)
                                        <img class="edit_logo_preview mt-2"
                                            src="{{ asset('storage/' . $property->image) }}" alt="Old Image" width="96"
                                            height="72">
                                        @else
                                        <img class="edit_logo_preview d-none mt-2" src="" alt="Preview Image" width="96"
                                            height="72">
                                        @endif
                                </div>
                            </div>

                            <div class="col-sm-6 image">
                                <div class="form-group">
                                    <label class="form-label" for="logo">Logo</label>
                                    <input type="file" class="form-control mb-3 edit_image custom-input" name="logo"
                                        accept="image/*">
                                    @if($property->logo)
                                    <img class="edit_image_preview mt-2" id="edit_image_preview"
                                        src="{{ asset('storage/' . $property->logo) }}" alt="Old Image" width="96"
                                        height="72">
                                    @else
                                    <img class="edit_image_preview d-none mt-2" src="" alt="Preview Image" width="96"
                                        height="72">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <button type="button" class="cancel-button-1" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </button>
                        <button type="submit" class="submit-button-1">
                            <i class='bx bx-upload bx-flashing'></i> Update
                        </button>
                    </div>

                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


@push('scripts')
<script>
    $(document).ready(function () {
        // Initialize select2 in modal
        $('.edit_property').on('shown.bs.modal', function () {
            const modal = $(this);
            modal.find('#serial_no').select2({
                dropdownParent: modal,
                dropdownAutoWidth: true,
                width: '100%'
            });
            });
});
</script>
@endpush
