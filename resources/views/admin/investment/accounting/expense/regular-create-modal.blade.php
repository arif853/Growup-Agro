@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
</style>
@endpush
<div id="addRowModal-regular-expense" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
   <div class="modal-dialog large-modal modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="project-details-card-header-title"><i class="bx bx-receipt bx-tada"></i> Add New Expense</h4>
            <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="card-body">
               <form id="expenseFormModal" action="YOUR_EXPENSE_STORE_ROUTE_HERE" method="POST" enctype="multipart/form-data">
                  <input type="hidden" name="expense_id" id="modalExpenseId" value="">
                  <div class="row">
                     <div class="col-sm-6">
                        <div class="form-group">
                           <label for="modalRegExpenseCategory">Expense Category</label>
                           <select name="expense_type" class="form-select form-control custom-input select2" id="expense_type" placeholder="Expense Type" required>
                                        <option value="" disabled selected>--Select--</option>
                                        @foreach ($expense_categories as $expense_category)
                                            <option value="{{ $expense_category->id }}">
                                                {{ $expense_category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                        </div>
                     </div>
                     <div class="col-sm-6">
                        <div class="form-group">
                           <label for="modalRegCashBankAccount">Cash/Bank Account</label>
                           <select name="account" class="form-select form-control custom-input" id="account" required>
                                <option value="" disabled selected>--Select--</option>
                                @foreach ($cash_and_bank_accounts as $cash_and_bank_account)
                                    <option value="{{ $cash_and_bank_account->id }}">
                                        {{ $cash_and_bank_account->cash_or_bank_account_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="form-group">
                           <label for="modalRegTransactionDate">Transaction Date</label>
                           <input class="form-control custom-input datepicker" id="transaction_date" name="transaction_date">
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="form-group">
                           <label for="modalRegExpenseAmount">Expense Amount</label>
                           <input type="number" min="0" step="0.01" class="form-control custom-input" id="expense_amount" name="expense_amount" placeholder="e.g., 1200.00">
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="form-group">
                           <label for="modalRegExpenseBy">Expense By</label>
                           <Select class="form-control custom-input" id="expense_by" name="expense_by">
                                <option value="">--Select Expense by--</option>

                            </Select>
                        </div>
                     </div>
                     <div class="col-md-12">
                        <div class="">
                           <label class="form-label">Expense Type</label>
                            <div class="d-flex access-item nav">
                                        <div class="d-flex align-items-center">
                                            <div class="radio-btn d-flex align-items-center me-3 form-group">
                                                <input type="radio" class="status-radio me-2" id="modalRadioSingleExpense" name="modalExpenseType" value="single" checked data-bs-toggle="collapse" data-bs-target="#modalSingleExpenseFields" aria-controls="modalSingleExpenseFields">
                                                <label for="modalRadioSingleExpense" class="mb-0">Single Expense</label>
                                            </div>
                                            <div class="radio-btn d-flex align-items-center form-group">
                                                <input type="radio" class="status-radio me-2" id="modalRadioRecurringExpense" name="modalExpenseType" value="recurring" data-bs-toggle="collapse" data-bs-target="#modalRecurringExpenseFields" aria-controls="modalRecurringExpenseFields">
                                                <label for="modalRadioRecurringExpense" class="mb-0">Recurring Expense</label>
                                            </div>
                                        </div>
                                    </div>
                           <div class="tab-content ">
                                <div class="collapse" id="recurringFields">
                                    <div class="row">
                                        <!-- Recurring Frequency -->
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="modalRecurringFrequency">Recurring Frequency *</label>
                                                <select class="form-select form-control custom-input" id="modalRecurringFrequency" name="recurringFrequency">
                                                    <option value="">Select Frequency</option>
                                                    <option value="daily">Daily</option>
                                                    <option value="weekly">Weekly</option>
                                                    <option value="monthly">Monthly</option>
                                                    <option value="quarterly">Quarterly</option>
                                                    <option value="annually">Annually</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Total Cycles -->
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="modalTotalCycles">Total Cycles</label>
                                                <input type="number" min="0" class="form-control custom-input" id="total_cycles" name="totalCycles" placeholder="(set 0 for infinite cycles)">
                                            </div>
                                        </div>

                                        <!-- Start From -->
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="modalRecurringStartDate">Recurring Start From</label>
                                                <input type="date" class="form-control custom-input" id="startdate" name="recurringStartDate">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                        <div class="collapse show" id="modalSingleExpenseFields">
                                            </div>
                              <div class="collapse show" id="modalSingleExpenseFields">
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-8">
                        <div class="form-group">
                           <label for="modalRegExpensePurpose">Expense For (Purpose)</label>
                           <input type="text" class="form-control custom-input" id="expense_for" name="expense_for" placeholder="e.g., Office Supplies, Internet Bill">
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="form-group">
                           <label for="modalRegDocumentUpload">Document Upload</label>
                           <input type="file" class="form-control custom-input" id="document" name="document[]">
                        </div>
                     </div>
                     <div class="col-sm-12">
                        <div class="form-group">
                           <label for="modalRegDescription">Description</label>
                           <textarea class="form-control custom-input" id="description" name="description" rows="3"></textarea>
                        </div>
                     </div>
                  </div>
               </form>
            </div>
         </div>
         <div class="modal-footer border-0">
            <div class="modal-button-box">
               <button type="button" class="cancel-button-1 btn btn-danger" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing' ></i> Cancel</button>
               <button type="button" id="submitExpenseModal" class="submit-button-1 btn btn-primary"><i class='bx bx-upload bx-flashing' ></i> Submit</button>
            </div>
         </div>
      </div>
   </div>
</div>


@push('scripts')
{{-- document preview --}}
<script>
    function previewFiles() {
        var fileInput = $('#document')[0];
        var fileNamePreview = $('#fileNamePreview');
        fileNamePreview.empty();
        if (fileInput.files.length === 0) {
            fileNamePreview.append('<li>No files selected</li>');
        } else {
            $.each(fileInput.files, function(index, file) {
                fileNamePreview.append('<li>' + file.name + '</li>');
            });
        }
    }
</script>
{{-- document preview --}}

<script>
    $(document).ready(function() {
        // Initialize select2 when modal is shown
         $('#addRowModal-regular-expense').on('shown.bs.modal', function () {
             const modal = $(this);
             modal.find('#account, #expense_by, #expense_type').select2({
                 dropdownParent: modal,
             });
         });
    });
</script>
<script>
    $(document).ready(function () {
        function toggleRecurringFields() {
            const type = $('input[name="modalExpenseType"]:checked').val();

            if (type === 'recurring') {
                $('#recurringFields').collapse('show');
            } else {
                $('#recurringFields').collapse('hide');

                // Optionally clear values when switching back to single
                $('#modalRecurringFrequency').val('');
                $('#total_cycles').val('');
                $('#startdate').val('');
            }
        }

        // Run on page load
        toggleRecurringFields();

        // Run on radio change
        $('input[name="modalExpenseType"]').on('change', toggleRecurringFields);
    });
</script>
<script>
$(document).ready(function () {
    $('#submitExpenseModal').on('click', function (e) {
        e.preventDefault(); // prevent default form submission

            const form = $('#expenseFormModal')[0]; // ✅ Correct: get form by ID
            const formData = new FormData(form);
            const expenseType = $('input[name="modalExpenseType"]:checked').val(); // "single" or "recurring"
            formData.append('expense_category', expenseType); // send it with the request

        $.ajax({
            url: '{{ route('expenses.store') }}',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,

            success: function (response) {
                // Handle success (show alert, close modal, reset form, reload table)
                // toastr.success('Expense saved successfully.');
                $('#expenseFormModal')[0].reset();
                $('.select2').val(null).trigger('change'); // if using Select2
                $('#addRowModal-regular-expense').modal('hide');
                // Optionally: reload DataTable
                $('#expense-table').DataTable().ajax.reload();
                $.notify("Expense saved successfully.", "success");
            },
            error: function (xhr) {
                // Handle validation or server error
                let errors = xhr.responseJSON.errors;
                if (errors) {
                    $.each(errors, function (key, value) {
                        // toastr.error(value[0]);
                    });
                } else {
                    // toastr.error('Something went wrong. Please try again.');
                }
            }
        });
    });
});
</script>

@endpush
