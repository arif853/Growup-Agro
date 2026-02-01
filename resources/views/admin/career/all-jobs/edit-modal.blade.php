<div id="edit-job" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i
                        class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Update Job</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="job_title">Job Title </label>
                                    <input type="text" class="form-control custom-input" name="job_title"
                                        placeholder="Job Title">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="job_title">Employment type </label>
                                    <select class="form-select">
                                        <option value="hide">Full Time</option>
                                        <option value="show">Part Time</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-select">
                                        <option value="hide">Active</option>
                                        <option value="show">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="educational_information">Educational Information </label>
                                    <input type="text" class="form-control custom-input" name="educational_information"
                                        placeholder="Educational Information">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="vacancy">No. of Vacancy </label>
                                    <input type="number" min="1" class="form-control custom-input" name="vacancy"
                                        placeholder="No. of Vacancy">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="last_date">Last Date </label>
                                    <input type="date" class="form-control custom-input" name="last_date"
                                        placeholder="Last Date">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="experience_information">Experience Information </label>
                                    <input type="text" class="form-control custom-input" name="experience_information"
                                        placeholder="Experience Information">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="salary">Salary Info </label>
                                    <input type="text" class="form-control custom-input" name="salary"
                                        placeholder="Salary Info">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="job_categiry">Job Category </label>
                                    <select class="form-select" name="job_categiry">
                                        <option value="hide">HR</option>
                                        <option value="show">Admin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="job_image">Job image </label>
                                    <input type="file" class="form-control custom-input" name="job_image"
                                        placeholder="Job image">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <img class="border border-1 border-black rounded" src="{{ asset('frontend') }}\assets\images\gallery.jpg" width="120px" height="85px">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="job_description">Job Description: </label>
                                    <textarea type="text" class="form-control custom-input summernote" name="job_description"
                                        placeholder="Job Description"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="compensation_and_other">Compensation & other info: </label>
                                    <textarea type="text" class="form-control custom-input summernote" name="compensation_and_other"
                                        placeholder="Job Description"></textarea>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer border-0">
                <div class="modal-button-box">
                    <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>
                        Cancel</a>
                    <a href="#" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Update</a>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
