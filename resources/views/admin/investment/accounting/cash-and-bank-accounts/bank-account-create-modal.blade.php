@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
    .select2-container--bootstrap {
        z-index: 9999 !important;
    }
</style>
@endpush
<!--Bank Account Modal-->
<div id="addRowModal-bank-account" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog large-modal" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Create Bank Accounts</h4>
             <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close">

             </button>
          </div>
          <form action="{{ route('bank-accounts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="card-body">
                    <div class="row">
                        <input type="hidden" name="account_type" value="Bank Account">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="cash_or_bank_account_name">Bank Account Name<span class="text-danger">*</span></label>
                                <input type="text" name="cash_or_bank_account_name" class="form-control custom-input"
                                       id="cash_or_bank_account_name" placeholder="Bank Account Name"
                                       value="{{ old('cash_or_bank_account_name') }}" required>
                                @error('cash_or_bank_account_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="bank_name">Bank Name<span class="text-danger">*</span></label>
                                <input type="text" name="bank_name" class="form-control custom-input"
                                       id="bank_name" placeholder="Bank Name"
                                       value="{{ old('bank_name') }}" required>
                                @error('bank_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="account_holder_name">Account Holder Name<span class="text-danger">*</span></label>
                                <input type="text" name="account_holder_name" class="form-control custom-input"
                                       id="account_holder_name" placeholder="Account Holder Name"
                                       value="{{ old('account_holder_name') }}" required>
                                @error('account_holder_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="account_number">Account Number<span class="text-danger">*</span></label>
                                <input type="text" name="account_number" class="form-control custom-input"
                                       id="account_number" placeholder="Account Number"
                                       value="{{ old('account_number') }}" required>
                                @error('account_number') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="bank_account_type">Bank Account Type<span class="text-danger">*</span></label>
                                <select name="bank_account_type" class="form-select form-control custom-input select2" id="bank_account_type" required>
                                    <option value="" disabled selected>Select Bank Account Type</option>
                                    @foreach ($bank_account_types as $bank_account_type)
                                    <option value="{{ $bank_account_type->account_type }}">{{ $bank_account_type->account_type }}</option>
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
                                       value="{{ old('branch_name') }}" required>
                                @error('branch_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="phone">Contact Number<span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control custom-input"
                                       id="phone" placeholder="Contact Number"
                                       value="{{ old('phone') }}" required>
                                @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" name="email" class="form-control custom-input"
                                       id="email" placeholder="Email Address"
                                       value="{{ old('email') }}">
                                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="opening_date">Opening Date</label>
                                <input type="text" name="opening_date" class="form-control custom-input datepicker"
                                       id="opening_date" value="{{ old('opening_date') }}" placeholder="Opening Date">
                                @error('opening_date') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="opening_balance">Opening Balance<span class="text-danger">*</span></label>
                                <input type="number" name="opening_balance" min="0" class="form-control custom-input"
                                       id="opening_balance" placeholder="Opening Balance"
                                       value="{{ old('opening_balance') }}" required>
                                @error('opening_balance') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="bank_logo">Bank Logo</label>
                                <input type="file" name="bank_logo" class="form-control custom-input" >
                                @error('bank_logo') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <div class="modal-button-box">
                    <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Submit</button>
                </div>
            </div>
        </form>

       </div>
       <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
 </div>
 <!--Bank Account Modal-->
