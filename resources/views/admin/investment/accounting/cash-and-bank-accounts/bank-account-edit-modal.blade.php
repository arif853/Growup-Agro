@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
</style>
@endpush
<!--Bank Account Modal-->
<div id="editRowModal-bank-account-{{ $cash_and_bank_account->id }}" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog large-modal" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Edit Bank Accounts</h4>
             <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close">

             </button>
          </div>
          <form action="{{ route('bank-accounts.update', $cash_and_bank_account->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="card-body">
                    <div class="row">
                        <input type="hidden" name="account_type" value="Bank Account">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="cash_or_bank_account_name">Bank Account Name<span class="text-danger">*</span></label>
                                <input type="text" name="cash_or_bank_account_name" value="{{ $cash_and_bank_account->cash_or_bank_account_name }}" class="form-control custom-input"
                                       id="cash_or_bank_account_name" placeholder="Bank Account Name"
                                        required>
                                @error('cash_or_bank_account_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="bank_name">Bank Name<span class="text-danger">*</span></label>
                                <input type="text" name="bank_name" value="{{ $cash_and_bank_account->bank_name }}" class="form-control custom-input"
                                       id="bank_name" placeholder="Bank Name"
                                        required>
                                @error('bank_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="account_holder_name">Account Holder Name<span class="text-danger">*</span></label>
                                <input type="text" name="account_holder_name" value="{{ $cash_and_bank_account->account_holder_name }}" class="form-control custom-input"
                                       id="account_holder_name" placeholder="Account Holder Name"
                                        required>
                                @error('account_holder_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="account_number">Account Number<span class="text-danger">*</span></label>
                                <input type="text" name="account_number" value="{{ $cash_and_bank_account->account_number }}" class="form-control custom-input"
                                       id="account_number" placeholder="Account Number"
                                        required>
                                @error('account_number') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="bank_account_type">Bank Account Type<span class="text-danger">*</span></label>
                                <select name="bank_account_type" class="form-select form-control custom-input select2" id="bank_account_type" required>
                                    @foreach ($bank_account_types as $bank_account_type)
                                    <option value="{{ $bank_account_type->account_type }}" {{ $bank_account_type->account_type == $cash_and_bank_account->bank_account_type ? 'selected' : '' }}>{{ $bank_account_type->account_type }}</option>
                                    @endforeach
                                </select>
                                @error('bank_account_type') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="branch_name">Branch Name<span class="text-danger">*</span></label>
                                <input type="text" name="branch_name" class="form-control custom-input"
                                       id="branch_name" placeholder="Branch Name"
                                       value="{{ $cash_and_bank_account->branch_name }}" required>
                                @error('branch_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="phone">Contact Number<span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control custom-input"
                                       id="phone" placeholder="Contact Number"
                                       value="{{ $cash_and_bank_account->phone }}" required>
                                @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" name="email" class="form-control custom-input"
                                       id="email" placeholder="Email Address"
                                       value="{{ $cash_and_bank_account->email }}">
                                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="opening_date">Opening Date</label>
                                <input type="text" name="opening_date" class="form-control custom-input datepicker"
                                       id="opening_date" value="{{ $cash_and_bank_account->opening_date }}" placeholder="Opening Date">
                                @error('opening_date') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="opening_balance">Opening Balance<span class="text-danger">*</span></label>
                                <input type="number" min="0" name="opening_balance" class="form-control custom-input"
                                       id="opening_balance" placeholder="Opening Balance"
                                       value="{{ $cash_and_bank_account->opening_balance }}" required>
                                @error('opening_balance') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="bank_logo">Bank Logo</label>
                                <input type="file" name="bank_logo" class="form-control custom-input" value="{{ $cash_and_bank_account->bank_logo }}" >
                                <img class="mt-2 border border-1" src="{{ asset('storage/'. $cash_and_bank_account->bank_logo) }}" alt="bank_logo" width="50px" height="50px">
                                @error('bank_logo') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <div class="modal-button-box">
                    <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i>Update</button>
                </div>
            </div>
        </form>

       </div>
       <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
 </div>
 <!--Bank Account Modal-->
