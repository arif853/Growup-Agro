<div id="edit-media-{{$package->id}}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="package-details-card-header-title"><i
                        class="bx bxs-videos bx-tada bx-flip-horizontal"></i>Add Media</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('package.media') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <input type="hidden" name="package_id" value="{{$package->id}}">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="other_image_{{ $loop->index }}">Other Images</label>
                                    <input type="file" class="form-control custom-input other-image-input"
                                        id="other_image_{{ $loop->index }}" name="other_image[]" multiple>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="row g-2 other-image-preview" id="preview_{{ $loop->index }}"></div>
                            </div>
                            <div class="col-sm-12 mt-1">
                                <div class="row g-2 other-image-preview" id="">
                                    @foreach ($package->images as $image)
                                    <div class="col-auto position-relative image-box" id="image-{{ $image->id }}">
                                        <img src="{{ asset('storage/' . $image->other_image) }}" class="img-thumbnail"
                                            style="width: 120px; height: 120px;">
                                        <button type="button"
                                            class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-image"
                                            data-id="{{ $image->id }}">&times; </button>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="youtube_embed_link">You Tube video (Embed Link)</label>
                                    <input type="text" class="form-control custom-input" name="youtube_embed_link"
                                        placeholder="You Tube video (Embed Link)"
                                        value="{{ $package?->media?->youtube_embed_link ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="meta_description">Meta Description</label>
                                    <input type="text" class="form-control custom-input" name="meta_description"
                                        placeholder="Meta Description"
                                        value="{{ $package?->media?->meta_description ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="project_description">Project Description</label>
                                    <textarea type="text" class="form-control custom-input summernote"
                                        name="project_description"
                                        placeholder="Project Description">{{ $package?->media?->project_description ?? '' }}</textarea>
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

         $('#add-package').on('shown.bs.modal', function () {
             const modal = $(this);
             modal.find('#mother_project, #project_type, #status, #finally_closed').select2({
                 dropdownParent: modal,
                 dropdownAutoWidth: true,
                 width: '100%'
             });
         });
     });
     $(document).ready(function () {
    $('.other-image-input').off('change').on('change', function () {
        const input = this;
        const files = input.files;
        const previewId = $(input).attr('id').replace('other_image_', 'preview_');
        const previewContainer = $(`#${previewId}`);

        // Clear previous previews
        previewContainer.empty();

        for (let i = 0; i < files.length; i++) {
            const file = files[i];

            if (file.type.match('image.*')) {
                const reader = new FileReader();

                // Use let to maintain the correct file context
                reader.onload = function (e) {
                    const previewElement = $(`
                        <div class="col-auto position-relative image-box">
                            <img src="${e.target.result}" class="img-thumbnail" style="width: 120px; height: 120px;">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-image">&times;</button>
                        </div>
                    `);

                    // Add click handler for remove button
                    previewElement.find('.remove-image').click(function () {
                        previewElement.remove();

                        // Rebuild file list excluding the removed one
                        const dataTransfer = new DataTransfer();
                        for (let j = 0; j < input.files.length; j++) {
                            if (input.files[j].name !== file.name) {
                                dataTransfer.items.add(input.files[j]);
                            }
                        }
                        input.files = dataTransfer.files;
                    });

                    previewContainer.append(previewElement);
                };

                reader.readAsDataURL(file);
            }
        }
    });
});



$(document).on('click', '.remove-image', function () {
        let button = $(this);
        let imageId = button.data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: 'This image will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/dashboard/grow-up/package/image/' + imageId,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (res) {
                        if (res.success) {
                            $('#image-' + imageId).remove();
                            Swal.fire('Deleted!', 'Image has been deleted.', 'success');
                        } else {
                            Swal.fire('Error', 'Failed to delete image.', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Something went wrong.', 'error');
                    }
                });
            }
        });
    });

</script>
@endpush
