<div id="add-withdrawal-account-info-{{ $investor->id }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form action="{{ route('investor.bank-information.update', $investor->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title">
                        <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Add Withdrawal Account
                    </h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <input type="hidden" name="modal_id" value="#add-withdrawal-account-info-{{ $investor->id }}">
                            <!-- SELECT METHOD -->
                            <div class="col-lg-12 mb-3">
                                <label class="fw-bold mb-2">Select Method <span class="text-danger">*</span></label>
                                <div class="d-flex flex-wrap gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input money-method-{{ $investor->id }}" type="radio"
                                               name="money_method" id="methodBank-{{ $investor->id }}" value="bank" checked>
                                        <label class="form-check-label" for="methodBank-{{ $investor->id }}">Bank</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input money-method-{{ $investor->id }}" type="radio"
                                               name="money_method" id="methodBkash-{{ $investor->id }}" value="bkash">
                                        <label class="form-check-label" for="methodBkash-{{ $investor->id }}">bKash</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input money-method-{{ $investor->id }}" type="radio"
                                               name="money_method" id="methodRocket-{{ $investor->id }}" value="rocket">
                                        <label class="form-check-label" for="methodRocket-{{ $investor->id }}">Rocket</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input money-method-{{ $investor->id }}" type="radio"
                                               name="money_method" id="methodNagad-{{ $investor->id }}" value="nagad">
                                        <label class="form-check-label" for="methodNagad-{{ $investor->id }}">Nagad</label>
                                    </div>
                                </div>
                            </div>

                            <!-- BANK ACCOUNT SECTION -->
                            <div class="col-lg-12 method-section-{{ $investor->id }}" id="bank-section-{{ $investor->id }}">
                                <h5 class="mb-2 text-success fw-bold">Bank Account Information</h5>
                                <div class="mb-3 p-3 border border-success rounded bg-light">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Account Holder Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control custom-input" name="bank_account_name"
                                                    value="{{ old('bank_account_name', $investor->bankinginfo->bank_account_name ?? '') }}"
                                                    placeholder="Account Holder Name">
                                                @error('bank_account_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Bank Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control custom-input" name="bank_name"
                                                    value="{{ old('bank_name', $investor->bankinginfo->bank_name ?? '') }}"
                                                    placeholder="Bank Name">
                                                @error('bank_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Branch Name</label>
                                                <input type="text" class="form-control custom-input" name="branch_name"
                                                    value="{{ old('branch_name', $investor->bankinginfo->branch_name ?? '') }}"
                                                    placeholder="Branch Name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Account Number</label>
                                                <input type="text" class="form-control custom-input" name="account_number"
                                                    value="{{ old('account_number', $investor->bankinginfo->account_number ?? '') }}"
                                                    placeholder="Account Number">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label>Routing No</label>
                                                <input type="text" class="form-control custom-input" name="routing_no"
                                                    value="{{ old('routing_no', $investor->bankinginfo->routing_no ?? '') }}"
                                                    placeholder="Routing No">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- BKASH SECTION -->
                            <div class="col-lg-12 method-section-{{ $investor->id }}" id="bkash-section-{{ $investor->id }}" style="display: none;">
                                <h5 class="mb-2 text-primary fw-bold">bKash Information</h5>
                                <div class="mb-3 p-3 border border-primary rounded bg-light">
                                    <div class="form-group">
                                        <label>bKash Number</label>
                                        <input type="text" class="form-control custom-input" name="bkash_number"
                                            value="{{ old('bkash_number', $investor->bankinginfo->bkash_number ?? '') }}"
                                            placeholder="bKash Number">
                                    </div>
                                </div>
                            </div>

                            <!-- ROCKET SECTION -->
                            <div class="col-lg-12 method-section-{{ $investor->id }}" id="rocket-section-{{ $investor->id }}" style="display: none;">
                                <h5 class="mb-2 text-primary fw-bold">Rocket Information</h5>
                                <div class="mb-3 p-3 border border-primary rounded bg-light">
                                    <div class="form-group">
                                        <label>Rocket Number</label>
                                        <input type="text" class="form-control custom-input" name="rocket_number"
                                            value="{{ old('rocket_number', $investor->bankinginfo->rocket_number ?? '') }}"
                                            placeholder="Rocket Number">
                                    </div>
                                </div>
                            </div>

                            <!-- NAGAD SECTION -->
                            <div class="col-lg-12 method-section-{{ $investor->id }}" id="nagad-section-{{ $investor->id }}" style="display: none;">
                                <h5 class="mb-2 text-primary fw-bold">Nagad Information</h5>
                                <div class="mb-3 p-3 border border-primary rounded bg-light">
                                    <div class="form-group">
                                        <label>Nagad Number</label>
                                        <input type="text" class="form-control custom-input" name="nagad_number"
                                            value="{{ old('nagad_number', $investor->bankinginfo->nagad_number ?? '') }}"
                                            placeholder="Nagad Number">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i> Cancel</a>
                        <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Save</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
