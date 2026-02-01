<div id="edit-cover-{{ $allCoverImage->id }}" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" class="update-cover-form" enctype="multipart/form-data" data-id="{{ $allCoverImage->id }}">
                @csrf
                @method('POST') <!-- overridden by JS to PUT -->
                <div class="modal-header">
                    <h5 class="modal-title">Update Cover Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label for="cover_image">Choose New Image</label>
                    <input type="file" name="cover_image" class="form-control mb-2" accept="image/*">
                    @if ($allCoverImage->cover_images)
                        <img src="{{ asset('storage/' . $allCoverImage->cover_images) }}" width="120" class="mt-2">
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
