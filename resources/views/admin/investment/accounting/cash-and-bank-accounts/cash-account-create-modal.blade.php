
<div id="addRowModal-cash-account" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
   <div class="modal-dialog large-modal modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="project-details-card-header-title"><i class="bx bx-wallet"></i> Add New Account</h4>
            <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <ul class="nav nav-pills account-type-pills justify-content-center" id="accountTypeTab" role="tablist">
               <li class="nav-item" role="presentation"><button class="select-btn-info fs-12 p-3 px-4 w-100 active" id="cash-tab" data-bs-toggle="tab" data-bs-target="#cashAccountForm" type="button" role="tab" aria-selected="true"><i class='bx bx-wallet-alt icon'></i>Cash Account</button></li>
               <li class="nav-item" role="presentation"><button class="select-btn-info" id="bank-tab" data-bs-toggle="tab" data-bs-target="#bankAccountForm" type="button" role="tab" aria-selected="false"><i class='bx bxs-bank icon'></i>Bank Account</button></li>
               <li class="nav-item" role="presentation"><button class="select-btn-info" id="wallet-tab" data-bs-toggle="tab" data-bs-target="#mobileWalletForm" type="button" role="tab" aria-selected="false"><i class='bx bx-mobile-alt icon'></i>Mobile Wallet</button></li>
            </ul>
            <form id="newAccountForm">
               <div class="tab-content mt-2">
                  <div class="tab-pane fade show active" id="cashAccountForm" role="tabpanel">
                     <div class="row">
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="cashCoaSelect">Select COA</label>
                                <select class="form-select form-control custom-input" id="coa_account" name="coa_account">
                                    <option value="" selected disabled>Select Chart of Account</option>
                                    @foreach($coa_cash_accounts as $coa)
                                    <option value="{{ $coa->id }}">{{ $coa->account_name }}</option>
                                    @endforeach
                                </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="cashAccountName">Cash Account Name</label>
                            <input type="text" class="form-control custom-input" id="cash_account_name" name="cash_account_name" placeholder="e.g., Main Cash Account"></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="cashAccountHolder">Account Holder Name</label>
                            <input type="text" class="form-control custom-input" id="cash_account_holder" name="cash_account_holder" placeholder="e.g., John Doe"></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="cashContactNumber">Contact Number</label>
                            <input type="text" class="form-control custom-input" id="cashContactNumber" name="cash_contact" placeholder="e.g., +8801XXXXXXXXX"></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="cashOpeningDate">Opening Date</label>
                            <input type="date" class="form-control custom-input" id="cash_opening_date" name="cash_opening_date"></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="cashOpeningBalance">Opening Balance</label>
                            <input type="number" min="0" step="0.01" class="form-control custom-input" id="cash_opening_balance" name="cash_opening_balance" placeholder="e.g., 50000.00"></div>
                        </div>
                     </div>
                  </div>
                  <div class="tab-pane fade" id="bankAccountForm" role="tabpanel">
                     <div class="row">
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="bankCoaSelect">Select COA</label>
                                <select class="form-select form-control custom-input" id="coa_account" name="coa_account">
                                    <option value=""selected desabled >Select Chart of Account</option>
                                    @foreach($coa_cash_accounts as $coa)
                                    <option value="{{ $coa->id }}">{{ $coa->account_name }}</option>
                                    @endforeach
                                </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group"><label for="bankAccountName">Bank Account Name</label>
                            <input type="text" class="form-control custom-input" id="bank_account_name" name="bank_account_name" placeholder="e.g., Current Account"></div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="bankName">Bank Name</label>
                              <select class="form-select form-control custom-input select2" id="bank_name" name="bank_name">
                                 @foreach($banks as $bank)
                                    <option value="{{ $bank->name }}">{{ $bank->name }}</option>
                                    @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="branchName">Branch Name</label>
                            <input type="text" class="form-control custom-input" id="bank_branch_name" name="bank_branch_name" placeholder="e.g., Gulshan Branch"></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="bankAccountHolder">Account Holder Name</label>
                            <input type="text" class="form-control custom-input" id="bank_account_holder" name="bank_account_holder" placeholder="e.g., Company Name Ltd."></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="bankAccountNumber">Account Number</label>
                            <input type="text" class="form-control custom-input" id="bank_account_number" name="bank_account_number" placeholder="e.g., 1234567890"></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="bankOpeningDate">Opening Date</label>
                            <input type="date" class="form-control custom-input" id="bank_opening_date" name="bank_opening_date"></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="bankOpeningBalance">Opening Balance</label>
                            <input type="number" min="0" step="0.01" class="form-control custom-input" id="bank_opening_balance" name="bank_opening_balance" placeholder="e.g., 1000000.00"></div>
                        </div>
                     </div>
                  </div>
                  <div class="tab-pane fade" id="mobileWalletForm" role="tabpanel">
                     <div class="row">
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="walletCoaSelect">Select COA</label>
                              <select class="form-select form-control custom-input" id="coa_account" name="coa_account">
                                  <option value=""selected desabled >Select Chart of Account</option>
                                 @foreach($coa_cash_accounts as $coa)
                                    <option value="{{ $coa->id }}">{{ $coa->account_name }}</option>
                                    @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="walletName">Wallet Name</label>
                            <input type="text" class="form-control custom-input" id="wallet_account_name" name="wallet_account_name" placeholder="e.g., My Personal bKash"></div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="walletType">Wallet Type</label>
                              <select class="form-select form-control custom-input" id="wallet_account_type" name="wallet_account_type">
                                 <option value="">Select Wallet Type</option>
                                 <option>bKash</option>
                                 <option>Nagad</option>
                                 <option>Rocket</option>
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="walletNumber">Wallet Number</label>
                            <input type="text" class="form-control custom-input" id="wallet_number" name="wallet_number" placeholder="e.g., 01XXXXXXXXX"></div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group"><label for="walletOpeningDate">Opening Date</label>
                            <input type="date" class="form-control custom-input" id="other_opening_date" name="other_opening_date"></div>
                        </div>

                     </div>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer border-0">
            <button type="button" id="submitNewAccount" class="btn btn-primary">Submit</button>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
         </div>
      </div>
   </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
{{-- JS Section --}}
<script>

  // Submit visible form only
$('#submitNewAccount').on('click', function (e) {
    e.preventDefault();

    const $modal = $('#addRowModal-cash-account');
    const $activeTabPane = $modal.find('.tab-pane.active');
    const $allForms = $('#newAccountForm');

    // Get account_type based on active pane ID
    let accountType = '';
    const paneId = $activeTabPane.attr('id');
    if (paneId === 'cashAccountForm') accountType = 'cash';
    else if (paneId === 'bankAccountForm') accountType = 'bank';
    else if (paneId === 'mobileWalletForm') accountType = 'wallet';

    // Serialize the visible fields only
    let formData = $activeTabPane.find('input, select, textarea').serializeArray();
    formData.push({ name: 'account_type', value: accountType });

    $.ajax({
        url: "{{ route('cash-accounts.store') }}",
        method: "POST",
        data: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function (response) {
            $modal.modal('hide');
            $allForms[0].reset();
            $.notify("Account created successfully!", "success");
            updateCounters();
            $('#accounts-table').DataTable().ajax.reload(null, false);

            // location.reload();
        },
        error: function (xhr) {
            let errors = xhr.responseJSON?.errors;
            $activeTabPane.find('.text-danger').remove();
            if (errors) {
                $.each(errors, function (key, value) {
                    $activeTabPane.find(`[name="${key}"]`).after(`<span class="text-danger">${value[0]}</span>`);
                });
            } else {
                $.notify("Something went wrong.", "warn");
            }
        }
    });
});

</script>




