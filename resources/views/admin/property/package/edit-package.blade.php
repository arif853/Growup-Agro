@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
</style>
@endpush
<div id="edit_package_{{ $package->id }}" class="modal fade edit_package" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog-centered modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i> Edit Package</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('property-info.update', $package->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        @csrf
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label class="form-label" for="name">Package name<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" id="package_name"
                                        value="{{ old('package_name', $package->package_name) }}"
                                        name="package_name" placeholder="Package name" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-7">
                                <div class="form-group">
                                    <label for="property_id" class="form-label">Property Name<span class="text-danger">*</span></label>
                                    <select class="form-control select2-dropdown" id="property_id" name="property_id">
                                        <option value="">Select Property</option>
                                        @foreach($properties as $property)
                                        <option value="{{ $property->id }}" {{ old('property_id',$package->property_id) == $property->id ? 'selected' : '' }}>
                                            {{ $property->property_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('property_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="form-label" for="serial_no">Serial No</label>
                                    <select id="serial_no" name="serial_no" class="form-control custom-input select2-dropdown ">
                                        <option value="">Select Serial No</option>
                                        @for ($i = 1; $i <= 1000; $i++)
                                            <option value="{{ $i }}" {{ (old('serial_no', $package->serial_no ?? '') == $i) ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>

                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea type="text" class="form-control summernote" id="description"
                                        name="description" placeholder="Write Here">{{$package->description}}</textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 image">
                                <div class="form-group">
                                    <label class="form-label" for="image">Image<span
                                            class="text-danger">*</span></label>
                                            <input type="file" class="form-control mb-3 edit_logo custom-input" name="image"
                                            accept="image/*">
                                        @if($package->image)
                                        <img class="edit_logo_preview mt-2"
                                            src="{{ asset('storage/' . $package->image) }}" alt="Old Image" width="96"
                                            height="72">
                                        @else
                                        <img class="edit_logo_preview d-none mt-2" src="" alt="Preview Image" width="96"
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
        $('.edit_package').on('shown.bs.modal', function () {
            const modal = $(this);
            modal.find('#serial_no,#property_id').select2({
                dropdownParent: modal,
                dropdownAutoWidth: true,
                width: '100%'
            });
            });
});
</script>
@endpush
