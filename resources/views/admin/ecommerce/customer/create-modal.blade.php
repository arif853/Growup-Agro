<div id="create-customer" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Create Customer</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row px-2">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label >Full Name<span class="text-danger">*</span> </label>
                            <input type="text" class="form-control custom-input"
                                placeholder="Name">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label >Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control custom-input"
                                placeholder="Contact Number">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label >Email Address</label>
                            <input type="email" class="form-control custom-input" placeholder="Email Address">
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="image">Image</label>
                            <input type="file" class="form-control custom-input" id="image">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control custom-input">
                                <option >Active</option>
                                <option >Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <img class="border border-1 border-black rounded" src="{{ asset('frontend') }}\assets\images\gallery.jpg" width="120px" height="85px">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mt-3 custom-border-purple-1 custom-bg-purple-100 rounded">
                            <div class="card-body p-3 pt-2">
                            <a class="align-items-center" role="button">
                                <h5 class="pb-1 pt-2 m-0 d-flex align-items-center justify-content-center client-main-title">Billing Address<i class="bx bx-badge-check text-success ms-1"></i></h5>
                            </a>
                            </div>
                            <div class="pt-2 pb-2 card-body client-details-inner">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label >Division <span class="text-danger">*</span></label>
                                            <select class="form-control custom-input">
                                                <option>Dhaka</option>
                                                <option>Rajshahi</option>
                                                <option>Chittagong</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label >District<span class="text-danger">*</span></label>
                                            <select class="form-control custom-input">
                                                <option >Dhaka</option>
                                                <option >Natore</option>
                                                <option >Chandpur</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label >Upazilla<span class="text-danger">*</span></label>
                                            <select class="form-control custom-input">
                                                <option >Savar</option>
                                                <option >Bonpara</option>
                                                <option >Motlab</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label >Post Code </label>
                                            <input type="text" class="form-control custom-input" placeholder="1217">
                                        </div>
                                    </div>
                                        <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="address">Address <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control custom-input" name="address"
                                                placeholder="Address">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <div class="modal-button-box">
                    <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>Cancel</a>
                    <a href="#" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Submit</a>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
