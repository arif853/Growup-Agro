<div id="edit_ngo_{{ $ngo->id }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog-centered modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i> Edit Ngo Activities</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('ngo.update', $ngo->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" class="form-control custom-input" id="title" name="title"
                                        value="{{ old('title', $ngo->title) }}" placeholder="Title">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="date">Publish Date</label>
                                    <input type="date" class="form-control custom-input" id="date" name="date"
                                        value="{{ old('date', $ngo->date) }}" placeholder="Date">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="location">Location</label>
                                    <input type="text" class="form-control custom-input" id="location" name="location"
                                        value="{{ old('location', $ngo->location) }}" placeholder="location">
                                    @error('location') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="tag">Tag</label>
                                    <input type="text" class="form-control custom-input tagsinput" value="{{ old('tags', $ngo->tags) }}" name="tags" id="tag"
                                        placeholder="Enter new tag">
                                    @error('tags') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">News/Event Description</label>
                                    <textarea type="text" class="form-control summernote" id="description" cols="10" rows="10"
                                        name="description" placeholder="Write Here">{{$ngo->description}}</textarea>
                                </div>
                            </div>
                            <div class="col-sm-6 image">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="image">Feature Image</label>
                                        <input type="file" class="form-control mb-3 edit_image" name="image"
                                            accept="image/*">
                                        @if($ngo->image)
                                        <img class="edit_image_preview mt-2" id="edit_image_preview"
                                            src="{{ asset('storage/' . $ngo->image) }}" alt="Old Image" width="96"
                                            height="72">
                                        @else
                                        <img class="edit_image_preview d-none mt-2" src="" alt="Preview Image"
                                            width="96" height="72">
                                        @endif
                                    </div>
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
