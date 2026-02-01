<div id="create-coupon" class="modal fade"  tabindex="-1" role="dialog" style="display:none;">
    <div class="modal-dialog large-modal modal-dialog-centered" role="document">
        <form>
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Create New Coupon</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mt-3 custom-border-purple-1 custom-bg-purple-100 rounded">
                                <div class="card-body p-3 pt-2">
                                <a class="align-items-center" role="button">
                                    <h5 class="pb-1 pt-2 m-0 d-flex align-items-center justify-content-center client-main-title">General Information<i class="bx bx-badge-check text-success ms-1"></i></h5>
                                </a>
                                </div>
                                <div class="pt-2 pb-2 card-body client-details-inner">
                                    <div class="row">
                                        <div class="col-sm-8">
                                            <div class="form-group">
                                            <label >Coupon Title</label>
                                            <input type="text" class="form-control custom-input"  placeholder="Coupon Title">
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                            <label >Coupon Code</label>
                                            <input type="text" class="form-control custom-input"  placeholder="Coupon Code">
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                            <label >Start Date</label>
                                            <input type="text" class="form-control custom-input datepicker"  placeholder="Start Date">
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                            <label >End Date</label>
                                            <input type="text" class="form-control custom-input datepicker"  placeholder="End Date">
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                            <label >Quantity</label>
                                            <input type="number" class="form-control custom-input" min="0"  placeholder="Quantity">
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Discount Type</label>
                                                <div class="d-flex gap-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="discountType" id="percentageRadio" value="Percentage" checked>
                                                        <label class="form-check-label" for="percentageRadio">Percentage</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="discountType" id="fixedRadio" value="Fixed Amount">
                                                        <label class="form-check-label" for="fixedRadio">Fixed Amount</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 d-none" id="fixedAmountContainer">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Fixed Amount</label>
                                                <input type="number" class="form-control" min="0" placeholder="Fixed Amount" id="fixedAmountInput">
                                            </div>
                                        </div>
                                        <div class="col-sm-4" id="percentageContainer">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Percentage (%)</label>
                                                <input type="number" class="form-control" min="0" placeholder="Percentage (%)" id="percentageInput">
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select class="form-select">
                                                    <option value="1">Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mt-3 custom-border-success-1 custom-bg-success-100 rounded">
                                <div class="card-body p-3 pt-2">
                                <a class="align-items-center" role="button">
                                    <h5 class="pb-1 pt-2 m-0 d-flex align-items-center justify-content-center client-main-title">Restriction<i class="bx bx-badge-check text-danger ms-1"></i></h5>
                                </a>
                                </div>
                                <div class="pt-2 pb-2 card-body client-details-inner">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label >Product</label>
                                                <select class="form-select">
                                                    <option value="">--Select--</option>
                                                    <option value="">Product 1</option>
                                                    <option value="">Product 2</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                            <label >Category</label>
                                                <select class="form-select">
                                                    <option value="">--Select--</option>
                                                    <option value="">Category 1</option>
                                                    <option value="">Category 2</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                            <label >Min Spend</label>
                                            <input type="number" class="form-control custom-input" min="0"  placeholder="Min Spend">
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                            <label >Max Spend</label>
                                            <input type="number" class="form-control custom-input" min="0"  placeholder="Max Spend">
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                            <label>Usage Limit Per Coupon</label>
                                            <input type="number" class="form-control custom-input" min="0"  placeholder="Per Coupon">
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                            <label>Usage Limit Per Customer</label>
                                            <input type="number" class="form-control custom-input" min="0"  placeholder="Per Customer">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="modal-button-box">
                    <a href="#" class="cancel-button-1"><i class='bx bx-x bx-flashing' ></i> Cancel</a>
                    <a href="#" class="submit-button-1"><i class='bx bx-upload bx-flashing' ></i> Submit</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- /.modal-dialog -->
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize with Percentage selected
            $('#fixedAmountContainer').addClass('d-none');
            $('#percentageContainer').removeClass('d-none');
            $('#fixedAmountInput').val('');

            // Handle radio button change
            $('input[name="discountType"]').change(function() {
                if ($('#percentageRadio').is(':checked')) {
                    $('#percentageContainer').removeClass('d-none');
                    $('#fixedAmountContainer').addClass('d-none');
                    $('#fixedAmountInput').val('');
                } else {
                    $('#fixedAmountContainer').removeClass('d-none');
                    $('#percentageContainer').addClass('d-none');
                    $('#percentageInput').val('');
                }
            });
        });
    </script>
@endpush