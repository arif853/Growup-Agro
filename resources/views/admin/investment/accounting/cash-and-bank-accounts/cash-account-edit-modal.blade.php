<!--Cash Accounts Modal-->
<div id="editRowModal-cash-account-{{ $cash_and_bank_account->id }}" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Edit Cash Account</h4>
             <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close">

             </button>
          </div>
          <form action="{{ route('cash-accounts.update', $cash_and_bank_account->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="card-body">
                    <div class="row">
                        <input type="hidden" name="account_type" value="Cash Account">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="cash_or_bank_account_name">Cash Account Name<span class="text-danger">*</span></label>
                                <input type="text" name="cash_or_bank_account_name" value="{{ $cash_and_bank_account->cash_or_bank_account_name }}" class="form-control custom-input" id="cash_or_bank_account_name" placeholder="Cash Account Name" required>
                                @error('cash_or_bank_account_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="account_holder_name">Account Holder Name<span class="text-danger">*</span></label>
                                <input type="text" name="account_holder_name" value="{{ $cash_and_bank_account->account_holder_name }}" class="form-control custom-input" id="account_holder_name" placeholder="Account Holder Name" required>
                                @error('account_holder_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="opening_date">Opening Date</label>
                                <input type="text" value="{{ $cash_and_bank_account->opening_date }}" name="opening_date" class="form-control custom-input datepicker" id="opening_date" placeholder="Opening Date">
                                @error('opening_date') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="opening_balance">Opening Balance<span class="text-danger">*</span></label>
                                <input type="number" min="0" value="{{ $cash_and_bank_account->opening_balance }}" name="opening_balance" class="form-control custom-input" id="opening_balance" placeholder="Opening Balance" required>
                                @error('opening_balance') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <div class="modal-button-box">
                    <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Update</button>
                </div>
            </div>
        </form>

       </div>
       <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
 </div>
 <!--Cash Accounts Modal-->
