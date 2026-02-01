<div id="create-board-of-director" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form action="{{ route('board-of-director.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title">
                        <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Create Customer
                    </h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row px-2">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Full Name<span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control custom-input" placeholder="Name" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Designation<span class="text-danger">*</span></label>
                                <input type="text" name="designation" class="form-control custom-input" placeholder="Designation" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="image">Image</label>
                                <input type="file" name="image" class="form-control custom-input" id="image">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" class="form-control custom-input" id="status" required>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <img class="border border-1 border-black rounded"
                                     src="{{ asset('frontend/assets/images/gallery.jpg') }}"
                                     width="120px" height="85px">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mt-3 custom-border-purple-1 custom-bg-purple-100 rounded">
                                <div class="card-body p-3 pt-2">
                                    <a class="align-items-center" role="button">
                                        <h5 class="pb-1 pt-2 m-0 d-flex align-items-center justify-content-center client-main-title">
                                            Contact<i class="bx bx-badge-check text-success ms-1"></i>
                                        </h5>
                                    </a>
                                </div>
                                <div class="pt-2 pb-2 card-body client-details-inner">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Phone Number <span class="text-danger">*</span></label>
                                                <input type="text" name="contact_no" class="form-control custom-input" placeholder="Contact Number" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Email Address</label>
                                                <input type="email" name="email" class="form-control custom-input" placeholder="Email Address">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="address">Address <span class="text-danger">*</span></label>
                                                <input type="text" name="address" class="form-control custom-input" placeholder="Address" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Serial No <span class="text-danger">*</span></label>
                                                <input type="number" name="sl_no" class="form-control custom-input" placeholder="Serial No" required>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- .client-details-inner -->
                            </div>
                        </div> <!-- .col-lg-12 -->
                    </div> <!-- .row -->
                </div> <!-- .modal-body -->
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i>Cancel
                        </a>
                        <button type="submit" class="submit-button-1">
                            <i class='bx bx-upload bx-flashing'></i> Submit
                        </button>
                    </div>
                </div>
            </div> <!-- .modal-content -->
        </form>
    </div>
</div>
