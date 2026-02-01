<div id="editExpenseModal" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog large-modal modal-dialog-centered modal-dialog-scrollable" role="document">
        <form id="editExpenseForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Edit Regular Expense</h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <style>
                    .select2-container--bootstrap {
                        z-index: 9999 !important;
                    }
                </style>
                <div class="modal-body">
                    <div class="card-body">
                        <input type="hidden" name="id">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="expense_type">Expense Type<span class="text-danger">*</span></label>
                                    <select name="expense_type" class="form-select form-control custom-input" id="expense_type" required>
                                        <option value="" >--Select--</option>
                                        @foreach ($chart_of_accounts as $chart_of_account)
                                            <option value="{{ $chart_of_account->id }}">
                                                {{ $chart_of_account->account_name.' ('.$chart_of_account->account_code.')' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('expense_type') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="account">Cash/Bank Account<span class="text-danger">*</span></label>
                                    <select name="account" class="form-select form-control custom-input select2" id="account" required>
                                        <option value="" disabled selected>--Select--</option>
                                        @foreach ($cash_and_bank_accounts as $cash_and_bank_account)
                                            <option value="{{ $cash_and_bank_account->id }}">
                                                {{ $cash_and_bank_account->cash_or_bank_account_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('account') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Transaction Date<span class="text-danger">*</span></label>
                                    <input name="transaction_date" type="text" class="form-control custom-input datepicker" id="transaction_date" placeholder="Transaction Date" required>
                                    @error('transaction_date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="expense_amount">Expense Amount <span class="text-danger">*</span></label>
                                    <input name="expense_amount" type="text" class="form-control custom-input" id="expense_amount" placeholder="Expense Amount" required>
                                    @error('expense_amount') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="expense_for">Expense For <span class="text-danger">*</span></label>
                                    <input name="expense_for" type="text" class="form-control custom-input" id="expense_for" placeholder="Expense For" required>
                                    @error('expense_for') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="expense_by">Expense By <span class="text-danger">*</span></label>
                                    <Select class="form-select form-control custom-input select2" id="expense_by" name="expense_by">
                                        <option value="">--Select Expense by--</option>
                                        
                                    </Select>
                                    @error('expense_by') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control custom-input" id="description"></textarea>
                                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="document">Documents Upload</label>
                                    <input type="file" name="document" class="form-control custom-input" id="document" placeholder="Documents Upload">

                                    @error('document') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="files">
                                        <ul>
                                           <li>
                                              <div class="files-thumb"><i class='bx bxs-file-doc bx-tada' ></i></div>
                                           </li>
                                           <li class="files-container">

                                           </li>
                                        </ul>
                                     </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        {{-- <a href="#" class="cancel-button-1"><i class='bx bx-x bx-flashing' ></i> Cancel</a> --}}
                        <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing' ></i> Update</button>
                    </div>
                </div>
            </div>
        </form>
       <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
 </div>
