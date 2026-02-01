<div id="add-nominee-info" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title">
                    <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Nominee Information
                </h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST"
                action="{{ isset($nomineeinformation) ? route('investor.nomineeinformation.update', $nomineeinformation->id) : route('investor.nomineeformation.store') }}">
                @csrf
                @if(isset($nomineeinformation))
                @method('PUT')
                @endif
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <!-- NOMINEE INFO SECTION -->
                            <div class="col-lg-12 method-section">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Name<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control custom-input" name="name"
                                                placeholder="Name" required value="{{ isset($nomineeinformation) ? $nomineeinformation->name : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Relation</label>
                                            <select class="form-select custom-input" name="relation" required>
                                                <option value="" disabled selected>Select Relation</option>
                                                @foreach ($relations as $relation)
                                                <option value="{{$relation->id}}" {{ isset($nomineeinformation) && $nomineeinformation->relation_id == $relation->id ? 'selected' : '' }}>{{$relation->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Contact Number<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control custom-input" name="contact"
                                                placeholder="01XXXXXXXXXX" required value="{{ isset($nomineeinformation) ? $nomineeinformation->contact : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>NID Number<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control custom-input" name="nid"
                                                placeholder="XXXXXXXXXX" required value="{{ isset($nomineeinformation) ? $nomineeinformation->nid : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Address</label>
                                            <input type="text" class="form-control custom-input" name="address"
                                                placeholder="Address...." value="{{ isset($nomineeinformation) ? $nomineeinformation->address : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row custom-border-success-1 custom-bg-success-100 rounded text-center">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Account Holder Name</label>
                                            <input type="text" class="form-control custom-input"
                                                name="nominee_bank_account_name" placeholder="Account Holder Name"
                                                value="{{ isset($nomineeBankInfo) ? $nomineeBankInfo->bank_account_name : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Bank Name</label>
                                            <input type="text" class="form-control custom-input" name="nominee_bank_name"
                                                placeholder="Bank Name" value="{{ isset($nomineeBankInfo) ? $nomineeBankInfo->bank_name : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Branch Name</label>
                                            <input type="text" class="form-control custom-input" name="nominee_branch_name"
                                                placeholder="Branch Name" value="{{ isset($nomineeBankInfo) ? $nomineeBankInfo->branch_name : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Account Number</label>
                                            <input type="text" class="form-control custom-input" name="nominee_account_number"
                                                placeholder="Account Number"
                                                value="{{ isset($nomineeBankInfo) ? $nomineeBankInfo->account_number : '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="create-btn-danger" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </a>
                        <button class="create-btn-success">
                            <i class='bx bx-upload bx-flashing'></i> Save
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
