<div id="edit_testimonial_{{ $testimonial->id }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog-centered modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i> Edit Testimonial</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('testimonial.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="customer_name">Customer Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control custom-input" id="customer_name" name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}"
                                        placeholder="Customer Name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="customer_designation">Customer Designation</label>
                                    <input type="text" class="form-control custom-input" id="customer_designation" name="customer_designation" value="{{ old('customer_designation', $testimonial->customer_designation) }}"
                                        placeholder="Customer Designation" >
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="customer_designation">Organaization Name</label>
                                    <input type="text" class="form-control custom-input" id="customer_organization" name="customer_organization" value="{{ old('customer_organization', $testimonial->customer_organization) }}"
                                        placeholder="Organaization Name" >
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="title">Title<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="title"
                                        value="{{ old('title', $testimonial->title) }}" placeholder="Enter title" required />
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                   <label for="review">Details Review<span class="text-danger"> *</span></label>
                                   <textarea type="text" class="form-control summernote" id="description" name="description" placeholder="Write Here" value="{{ old('description', $testimonial->description) }}" required>{{$testimonial->description}}</textarea>
                                </div>
                             </div>
                            <div class="col-sm-6 image ">
                                <div class="form-group">
                                    <label for="image">Image<span class="text-danger"> *</span></label>
                                    <input type="file" class="form-control mb-3 edit_image" name="image"
                                        accept="image/*">
                                    @if($testimonial->image)
                                    <img class="edit_image_preview mt-2" id="edit_image_preview"
                                        src="{{ asset('storage/' . $testimonial->image) }}" alt="Old Image" width="96"
                                        height="72">
                                    @else
                                    <img class="edit_image_preview d-none mt-2" src="" alt="Preview Image" width="96"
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

