<div id="edit_gallery_{{ $gallery->id }}" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Update Product</h4>
             <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
            <form action="{{ route('plastic-gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">

                            <!-- Category Select input -->
                            <div class="col-md-12 mb-7">
                                <div class="form-group">
                                    <label for="plastic_album_id" class="form-label">Plastic Album Category<span class="text-danger">*</span></label>
                                    <select class="form-control" id="plastic_album_id" name="plastic_album_id" required>
                                        <option value="">Select a Category</option>
                                        @foreach($albums as $album)
                                        <option value="{{ $album->id }}" {{ old('plastic_album_id',$gallery->plastic_album_id) == $album->id ? 'selected' : '' }}>
                                            {{ $album->title }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('plastic_album_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-sm-12 image">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="image">Image<span class="text-danger">*</span></label>
                                        <input type="file" class="form-control mb-1 edit_image" name="gallery_image"
                                            accept="image/*">
                                        @if($gallery->gallery_image)
                                        <img class="edit_image_preview mt-2" id="edit_image_preview"
                                            src="{{ asset('storage/' . $gallery->gallery_image) }}" alt="Old Image" width="96"
                                            height="72">
                                        @endif
                                    </div>
                                </div>
                            </div>
                             <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="1" @if ($gallery->status == 1) selected @endif>Active</option>
                                        <option value="0" @if ($gallery->status == 0) selected @endif>Inactive</option>
                                    </select>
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
