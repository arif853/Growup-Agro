<div id="create-ngo-modal" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Create Ngo Activities</h4>
             <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ route('ngo.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="title">Title<span class="text-danger">*</span></label>
                                <input type="text" class="form-control custom-input" name="title" id="title"
                                    placeholder="Title">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="date">Publish  Date</label>
                                <input type="date" class="form-control custom-input" id="date" name="date"
                                    placeholder="Date">
                                @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" class="form-control custom-input" id="location" name="location"
                                    placeholder="Location" >
                                @error('location') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="tag">Tag</label>
                                <input type="text" class="form-control custom-input tagsinput" name="tags" id="tag"
                                    placeholder="Enter new tag">
                                @error('tags') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="description">News/Event Description</label>
                                <textarea type="text" class="form-control summernote" name="description" cols="10" rows="10"
                                    id="description" placeholder="Write Here"></textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-12 image">
                            <div class="form-group">
                                <label for="image">Feature Image<span class="text-danger">*</span></label>
                                <input type="file" class="form-control mb-3" id="image" name="image" required>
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
