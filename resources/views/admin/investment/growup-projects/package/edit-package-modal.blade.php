<div id="edit-package-{{$package->id}}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="package-details-card-header-title"><i
                        class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Edit Package</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('package.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-4">
                            <input type="text" name="id" value="{{$package->id}}" hidden>
                                <div class="form-group">
                                    <label for="package_code">Package Code <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control custom-input" name="package_code"
                                        placeholder="Serial Number" value="{{$package->package_code}}" readonly required>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="project_name">Project Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="project_name"
                                        placeholder="Project Name" value="{{$package->project_name}}" required>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                   <label for="feature_image">Upload Feature Image</label>
                                   <input type="file" class="form-control custom-input" name="feature_image" id="feature_image-{{$package->id}}">
                                </div>
                             </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="project_category">Project Category</label>
                                    <select class="form-select select2" id="project_category-{{$package->id}}"
                                        name="project_category_id">
                                        @foreach ($projectCategories as $projectCategory)
                                        <option value="{{ $projectCategory->id }}" @if ($projectCategory->id == $package->project_category_id) selected @endif>
                                            {{ $projectCategory->project_category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="project_type">Project Type</label>
                                    <select class="form-select select2" id="project_type" name="project_type">
                                        <option value="shorttime" @if ($projectCategory->project_type == 'shorttime') selected @endif >Short Time</option>
                                        <option value="longtime" @if ($projectCategory->project_type == 'longtime') selected @endif >Long Time</option>
                                        <option value="shariah" @if ($projectCategory->project_type == 'shariah') selected @endif >Shariah</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    @if ($package->feature_image)
                                <img class="border border-1 border-black rounded" src="{{ asset('storage/' . $package->feature_image) }}" width="120px" height="85px" id="feature_image_preview-{{$package->id}}">
                                    @else
                                        <img class="border border-1 border-black rounded" src="{{ asset('frontend') }}\assets\images\gallery.jpg" width="120px" height="85px" id="feature_image_preview-{{$package->id}}">
                                    @endif
                                </div>
                             </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-select select2" id="status" name="status">
                                        <option value="1" @if ($package->status == 1) selected @endif >Active</option>
                                        <option value="0" @if ($package->status == 0) selected @endif >Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>
                            Cancel</a>
                        <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i>
                            Save</button>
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
        // Initialize Select2 after the modal is shown

        $('#edit-package').on('shown.bs.modal', function () {
            const modal = $(this);
            modal.find('#mother_project, #project_type, #status, #finally_closed').select2({
                dropdownParent: modal,
                dropdownAutoWidth: true,
                width: '100%'
            });
        });
    });

    $(document).ready(function () {
        $('#feature_image-{{$package->id}}').on('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#feature_image_preview-{{$package->id}}').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            }
        });
    });

</script>
@endpush
