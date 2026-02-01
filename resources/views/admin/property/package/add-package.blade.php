@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
</style>
@endpush
<div id="add-package" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>
                    Create Package</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('property-info.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card-body">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="form-label" for="name">Package name<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" id="name" name="package_name"
                                        placeholder="Package name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="property_name">Property Name<span class="text-danger">*</span></label>
                                    <select class="form-control custom-input select2" id="property_id"
                                        name="property_id" required>
                                        <option value="">Select a Property</option>
                                        @foreach($properties as $property)
                                        @if($property->property_name)
                                        <option value="{{ $property->id }}">{{ $property->property_name }}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                    @error('property_id') <span class="text-danger">{{ $message }}</span> @enderror

                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="serial_no">Serial No</label>
                                    <select id="serial_no" name="serial_no" class="form-control custom-input select2">
                                        <option value="">Select Serial No</option>
                                        @for ($i = 1; $i <= 1000; $i++) <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                    </select>

                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea type="text" class="form-control summernote" name="description"
                                        id="description" placeholder="Write Here"></textarea>
                                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-12 image">
                                <div class="form-group">
                                    <label class="form-label" for="image">Image<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control mb-5 custom-input" id="image" name="image"
                                        required>
                                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                                    <br><img class="border" id="image_preview"
                                        src="{{ asset('admin/assets/gallery.jpg') }}" width="96px" height="72px"
                                        alt="image">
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
                            <i class='bx bx-upload bx-flashing'></i> Save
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
        $('#add-package').on('shown.bs.modal', function () {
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
