<div id="add-bank-withdrawal-account-info" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title">
                    <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Bank Account
                </h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form
                action="{{ isset($bankinginformation) ? route('investor.bankinginformation.update', $bankinginformation->id) : route('investor.bankinginformation.store') }}"
                method="POST">
                @csrf
                @if(isset($bankinginformation))
                    @method('PUT')
                @endif
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <!-- BANK ACCOUNT SECTION -->
                            <div class="col-lg-12 method-section">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Account Holder Name</label>
                                            <input type="text" class="form-control custom-input"
                                                name="bank_account_name" placeholder="Account Holder Name"
                                                value="{{$bankinginformation->bank_account_name?? ''}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Bank Name</label>
                                            <input type="text" class="form-control custom-input" name="bank_name"
                                                placeholder="Bank Name" value="{{$bankinginformation->bank_name?? ''}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Branch Name</label>
                                            <input type="text" class="form-control custom-input" name="branch_name"
                                                placeholder="Branch Name" value="{{$bankinginformation->branch_name?? ''}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Account Number</label>
                                            <input type="text" class="form-control custom-input" name="account_number"
                                                placeholder="Account Number"
                                                value="{{$bankinginformation->account_number?? ''}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Routing No</label>
                                            <input type="text" class="form-control custom-input" name="routing_no"
                                                placeholder="Routing No"
                                                value="{{$bankinginformation->routing_no?? ''}}">
                                        </div>
                                    </div>
                                    <input type="text" name="bkash_number" value="{{ $bankinginformation->bkash_number ?? '' }}" style="display: none;">
                                    <input type="text" name="rocket_number" value="{{ $bankinginformation->rocket_number ?? '' }}" style="display: none;">
                                    <input type="text" name="nagad_number" value="{{ $bankinginformation->nagad_number ?? '' }}" style="display: none;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </a>
                        <button class="submit-button-1">
                            <i class='bx bx-upload bx-flashing'></i> Save
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
