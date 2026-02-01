<div id="edit_privacy" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog-centered modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i> Edit Privacy and Policy</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('privacy.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">Description<span class="text-danger"> *</span></label>
                                    <textarea type="text" class="form-control" id="description1" name="description" required placeholder="Write Here">{{ old('description', $privacy->description) }}</textarea>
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
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="{{asset('admin/assets/js/plugin')}}/richtexteditor/rte_theme_default.css" />
@endpush

@push('script')
<script type="text/javascript" src="{{asset('admin/assets/js/plugin')}}/richtexteditor/rte.js"></script>
<script type="text/javascript" src='{{asset('admin/assets/js/plugin')}}/richtexteditor/plugins/all_plugins.js'></script>
<script>
    $(document).ready(function() {
        var editor1 = null;

        $('#edit_privacy').on('shown.bs.modal', function () {
            if (!editor1) {
                editor1 = new RichTextEditor("#description1", {
                    width: "80%",
                    height: "350px",
                    maxHeight: "400px",
                    minHeight: "200px"
                });
            }
        });

        $('#edit_privacy').on('hidden.bs.modal', function () {
            if (editor1) {
                editor1.destroy();
                editor1 = null;
            }
        });
    });
</script>
@endpush
