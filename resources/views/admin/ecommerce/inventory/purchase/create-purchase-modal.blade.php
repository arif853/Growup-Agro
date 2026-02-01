<div id="create-purchase" class="modal fade"  tabindex="-1" role="dialog" style="display:none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form>
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Create New Purchase</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label >Purchase Date</label>
                                <input type="text" class="form-control custom-input datepicker"  placeholder="Purchase Date">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label>Supplier</label>
                                </div>
                                <select class="form-select form-control custom-input">
                                    <option>--Select--</option>
                                    <option>Option1</option>
                                    <option>Option2</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive mt-5">
                        <table class="invoice-table table table-borderless table-nowrap mb-0">
                            <thead class="align-middle">
                                <tr class="table-active">
                                    <th scope="col" style="width: 3%;">#</th>
                                    <th scope="col" style="width: 38%;">Product</th>
                                    <th scope="col" style="width: 20%;">Purchase Price</th>
                                    <th scope="col" style="width: 15%;">Quantity</th>
                                    <th scope="col" style="width: 20%;">Total Amount</th>
                                    <th scope="col" style="width: 5%;"></th>
                                </tr>
                            </thead>
                            <tbody id="newlink" class="border-0">
                                <tr id="1" class="product border-0">
                                    <th scope="row" class="product-id">1</th>
                                    <td class="text-start  ">
                                        <div class="form-group">
                                            <select class="form-select form-control custom-input">
                                                <option>--Select--</option>
                                                <option>Option1</option>
                                                <option>Option2</option>
                                            </select>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="form-group">
                                        <input type="number" class="form-control custom-input" min="0"  placeholder="Unit Price">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                        <input type="number" class="form-control custom-input" min="0"  placeholder="QTY">
                                        </div>
                                    </td>
                                    
                                    <td class="text-end  ">
                                        <div class="form-group">
                                        <input type="number" class="form-control custom-input" min="0"  placeholder="Total Amount">
                                        </div>
                                    </td>
                                    <td class="product-removal  ">
                                        <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <!--end table-->
                    </div>
                    <div class="col-md-6 ms-auto">
                        <div class="price-summery">
                    
                        <ul>
                            <li>
                                <h5 class=" invoice-price-title-1">Total Purchase Amount</h5>
                            </li>
                            </li>
                            <li>
                                <div class="form-group">
                                    <input type="text" class="form-control custom-input" min="0"  placeholder="0.00 BDT">
                                </div>
                            </li>
                        </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="modal-button-box">
                    <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing' ></i> Cancel</a>
                    <a href="#" class="submit-button-1"><i class='bx bx-upload bx-flashing' ></i> Submit</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- /.modal-dialog -->
</div>