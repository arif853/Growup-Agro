<!-- Project Media Modal -->
<div id="exampleModalgrid-project-media-{{ $project->id }}" class="modal fade bs-example-modal-center" tabindex="-1"
     aria-labelledby="exampleModalgridLabel" style="display: none;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title">
                    <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Add Project Media
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="
            @if ($project->projectMedia)
                {{ route('investment.growup.project-media.update', $project->id) }}
            @else
                {{ route('investment.growup.project-media.store') }}

            @endif"
                  method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')
                <input type="hidden" name="project_id" value="{{ $project->id }}">
                <div class="modal-body px-3">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="youtube_embed_link">Youtube video embed info:</label>
                                <textarea class="form-control custom-input-s" id="youtube_embed_link" rows="5"
                                          name="youtube_embed_link"
                                          placeholder="Youtube video embed info">{{$project->projectMedia?->youtube_embed_link}}</textarea>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="meta_description">Meta Description</label>
                                <input type="text" class="form-control custom-input" id="meta_description"
                                       name="meta_description" placeholder="Meta Description" value="{{ $project->projectMedia?->meta_description }}">
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="thumbnil_image">Thumbnail Image</label>
                                <input type="file" class="form-control custom-input" id="thumbnil_image_{{ $project->id }}"
                                       name="thumbnil_image">
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <img class="border" id="image_preview_{{ $project->id }}" src="@if($project->projectMedia){{ asset('storage/' . $project->projectMedia->thumbnil_image) }}@else{{ asset('admin/assets/gallery.jpg') }}@endif"
                                     width="96px" height="72px" alt="image">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-select form-control custom-input" id="status" name="status">
                                    <option value="1" {{ $project->projectMedia?->status == 1 ? 'selected' : ''}}>Active</option>
                                    <option value="0" {{ $project->projectMedia?->status == 0 ? 'selected' : ''}}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="hstack gap-2 justify-content-center pt-4 pb-3">
                                <a href="#" class="cancel-button-1" data-bs-dismiss="modal">
                                    <i class='bx bx-x bx-flashing'></i> Cancel
                                </a>
                                <button type="submit" class="submit-button-1">
                                    <i class='bx bx-upload bx-flashing'></i> Submit
                                </button>
                            </div>
                        </div>
                    </div>
                    <!--end row-->
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function () {
    var projectId = {{ $project->id }};
    $('#thumbnil_image_' + projectId).on('change', function (event) {
        var file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#image_preview_' + projectId).attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>

@endpush
<!-- End of Project Media Modal -->
