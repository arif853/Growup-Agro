 <!--Chart of Account MODAL-->
 <div class="modal fade bs-example-modal-center" id="editAccountModal" tabindex="-1" aria-labelledby="exampleModalgridLabel"
    style="display: none;" aria-modal="true" role="dialog">
    <div class="modal-dialog large-modal modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="project-details-card-header-title">
                <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Edit Chart of Account
            </h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="#" method="post" id="coaEditForm">
        @csrf
        @method('put')
        <div class="modal-body">
            <div class="row">
                <div class="col-lg-9">
                    <div class="form-group">
                        <label for="accountName">Ledger Head Name <span class="text-danger">*</span> </label>
                        <input type="text" class="form-control custom-input" id="accountName2"
                        name="accountName" placeholder="Ledger Head Name" required>
                    </div>
                    @error('accountName')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label for="ledgerCode" >Ledger Head Code</label><br>
                        <input type="text" class="form-control custom-input" id="ledgerCode2" name="ledgerCode"
                        placeholder="Ledger Head Code" disabled>
                        <small class="fs-10 text-warning">!!Empty field Auto Generate code</small>
                    </div>
                    @error('ledgerCode')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="ledgerType">Ledger Type <span class="text-danger">*</span></label>
                        <input type="text" class="form-control custom-input ledgerType" id="ledgerType2" name="ledgerType" disabled>
                        {{-- <select class="form-select form-control custom-input ledgerType" id="ledgerType2" name="ledgerType" required>
                            <option value="">Select Ledger Type</option>
                            @foreach ($accountTypes as $type)
                                @if ($type->status == true)
                                    <option value="{{ $type->id }}">{{ $type->account_type }}</option>
                                @endif
                            @endforeach
                        </select> --}}
                    </div>
                    @error('ledgerType')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="parentLedger">Parent Ledger Head</label>
                        <input type="text" class="form-control custom-input" name="parentLedger" id="parentLedger2" disabled>

                    </div>
                    @error('ledgerType')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="col-lg-6">
                    <div class="form-group p-2 custom-bg-success-100 d-flex align-items-center justify-content-space-between">
                        <div class="d-block align-items-center ms-3" >
                            <label for="email2">Is Transaction Head?</label>
                            <div class="form-check form-switch me-2">
                                <input class="form-check-input me-2" type="checkbox" name="is_transaction_head" role="switch">
                            </div>
                        </div>
                    </div>
                    @error('ledgerType')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                    <label for="accountType">Account Type <span class="text-danger">*</span></label>
                    <select class="form-select form-control custom-input" id="accountType2" name="accountType" required>
                        <option value="">Select Account Type</option>
                        <option value="1" data-account-type="Cash in Hand">Cash in Hand</option>
                        <option value="2" data-account-type="Cash at Bank">Cash at Bank</option>
                        <option value="3" data-account-type="Fixed Asset">Fixed Asset</option>
                        <option value="4" data-account-type="Accounts Receivable">Accounts Receivable</option>
                        <option value="5" data-account-type="Accounts Payable">Accounts Payable</option>
                    </select>
                    </div>
                    @error('ledgerType')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="col-lg-12">
                    <!-- RECEIVABLE SECTION -->
                    <div class="row  toggle-section" id="receivableSection2" style="display: none;">
                        <div class="col-lg-12">
                            <h4 class="mb-3 project-details-card-header-title">
                                <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Receivable Information
                            </h4>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label>Receivable Name</label>
                                <input type="text" class="form-control custom-input" placeholder="Receivable Name" name="receivableName">
                            </div>
                            @error('receivableName')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-lg-7">
                            <div class="form-group">
                                <label>Receivable Address</label>
                                <input type="text" class="form-control custom-input" placeholder="Receivable Address" name="receivableAddress">
                            </div>
                            @error('receivableAddress')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" class="form-control custom-input" placeholder="Phone Number" name="receivablePhone">
                            </div>
                            @error('receivablePhone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control custom-input" placeholder="Email Address" name="receivableEmail">
                            </div>
                            @error('receivableEmail')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Website</label>
                                <input type="text" class="form-control custom-input" placeholder="Website" name="receivableWebsite">
                            </div>
                            @error('receivableWebsite')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <!-- PAYABLE SECTION -->
                    <div class="row card-body toggle-section" id="payableSection2" style="display: none;">
                        <h4 class="mb-3 project-details-card-header-title">
                            <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Payable Information
                        </h4>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label>Payable Name</label>
                                <input type="text" class="form-control custom-input" placeholder="Payable Name" name="payableName">
                            </div>
                            @error('payableName')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        </div>
                        <div class="col-lg-7">
                            <div class="form-group">
                                <label>Payable Address</label>
                                <input type="text" class="form-control custom-input" placeholder="Payable Address" name="payableAddress">
                            </div>
                            @error('payableAddress')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" class="form-control custom-input" placeholder="Phone Number" name="payablePhone">
                            </div>
                            @error('payablePhone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control custom-input" placeholder="Email Address" name="payableEmail">
                            </div>
                            @error('payableEmail')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Website</label>
                                <input type="text" class="form-control custom-input" placeholder="Website" name="payableWebsite">
                            </div>
                            @error('payableWebsite')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        </div>
                    </div>
                </div>

        <!--end col-->
            </div>
        <!--end row-->
        </div>
        <div class="modal-footer">
            <div class="gap-2 justify-content-center pt-0 pb-0">
                <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class="bx bx-x bx-flashing"></i> Cancel</a>
                <button type="submit" class="submit-button-1"><i class="bx bx-upload bx-flashing"></i> Submit</button>
            </div>
        </div>
        </form>

        </div>
    </div>
</div>
@push('scripts')
<script>

    $('#accountType2').on('change', function () {
        const selectedText = $('#accountType2 option:selected').text();
        console.log(selectedText);

        // Hide all sections by default
        $('#receivableSection2').hide();
        $('#payableSection2').hide();

        if (selectedText === 'Accounts Receivable') {
            $('#receivableSection2').slideDown();
            console.log('Clicked');
        } else if (selectedText === 'Accounts Payable') {
            $('#payableSection2').slideDown();
        }
    });
</script>
@endpush
