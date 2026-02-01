@extends('layouts.admin')
@section('title','Expense')
@section('content')
@push('styles')
<link rel="stylesheet" href="{{ asset('admin/assets/css/style-bms.css')}}">
@endpush
<div class="container">
   <div class="panel-header">
      <div class="top-counter-box">
         <div class="top-counter">
            <ul>
               <li>
                  <div class="top-counter-inner row">
                     <div class="col-md-3 col-6 pe-2 custom-counter">
                        <div class="custom-counter-inner counter-bg-1 d-flex align-items-center gap-2 p-2">
                           <svg class="h--50 bottom-svg" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#6c757d"></path>
                           </svg>
                           <div class="custom-counter-icon">
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-primary-1 bx bx-calendar-minus"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0 ">Last 7 Days</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 counter-weekly-expense">0</p>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3 col-6 pe-2 custom-counter">
                        <div class="custom-counter-inner counter-bg-3 d-flex align-items-center gap-2 p-2">
                           <svg class="h--50 bottom-svg" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#6c757d"></path>
                           </svg>
                           <div class="custom-counter-icon">
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-primary-1 bx bx-calendar-star"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0 counter-monthly-label">This Month (-)</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 counter-monthly-expense">0</p>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3 col-6 pe-2 custom-counter">
                        <div class="custom-counter-inner counter-bg-1 d-flex align-items-center gap-2 p-2">
                           <svg class="h--50 bottom-svg" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#6c757d"></path>
                           </svg>
                           <div class="custom-counter-icon">
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-primary-1 bx bx-calendar"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0 counter-yearly-label">This Year (-)</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 counter-yearly-expense">0</p>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3 col-6 custom-counter">
                        <div class="custom-counter-inner counter-bg-3 d-flex align-items-center gap-2 p-2">
                           <svg class="h--50 bottom-svg" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#6c757d"></path>
                           </svg>
                           <div class="custom-counter-icon">
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-primary-1 bx bx-dollar-circle"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Total Expense</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 counter-total-expense">0</p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </li>
            </ul>
         </div>
      </div>
   </div>
   <div class="page-inner pt-0">
      <div class="card card-round shadow-sm">
         <div class="card-header project-details-card-header p-3">
            <div class="d-flex align-items-center pb-2">
               <h4 class="project-details-card-header-title mb-0"><i class='bx bx-receipt bx-tada'></i> Manage Expenses</h4>
               <div class="ms-auto d-flex align-items-center table-top-head">
                  {{-- <a class="me-1" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Pdf" data-bs-original-title="Pdf" style="background: rgba(21, 94, 239, 0.1);"><img src="{{ asset('admin/assets/img/PD.png') }}" alt="img"></a>
                  <a class="me-1" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Excel" data-bs-original-title="Excel"><img src="{{ asset('admin/assets/img/Excel.png') }}" alt="img"></a>
                  <a class="me-2" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Excel" data-bs-original-title="Excel"><img src="{{ asset('admin/assets/img/doc.png') }}" alt="img"></a> --}}
                  <button type="button" class="create-btn-info" data-bs-toggle="modal" data-bs-target="#addRowModal-regular-expense" >
                  <i class="bx bx-plus-circle bx-tada me-1"></i> Add New Expense
                  </button>
               </div>
            </div>
            <div class="row table-search-box gx-2 gy-2">
               <div class="col-lg col-md-4 col-sm-6">
                    <select class="form-select form-control-sm custom-input" id="expense_type" name="filterExpenseCategory">
                    <option value="" selected>--Select--</option>
                        @foreach ($expense_categories as $expense_category)
                            <option value="{{ $expense_category->id }}">
                                {{ $expense_category->name}}
                            </option>
                        @endforeach
                    </select>
               </div>
               <div class="col-lg col-md-4 col-sm-6">
                    <select class="form-select form-control-sm custom-input" id="filterExpenseType" name="filterExpenseType">
                        <option value="">Filter by Type</option>
                        <option value="single">Single</option>
                        <option value="recurring">Recurring</option>
                    </select>
               </div>
               <div class="col-lg col-md-4 col-sm-6">
                  <input type="text" class="form-control form-control-sm custom-input" id="datepicker" name="datepicker" placeholder="Select Date Range">
               </div>
               <div class="col-lg col-md-4 col-sm-6">
                   <select class="form-select form-control-sm custom-input" id="expense_by" name="filterExpenseBy">

                    </select>
               </div>
            </div>
         </div>
         <div class="card-body">
            <div class="table-responsive">
               <table id="expense-table" class="display table table-striped table-hover" style="width:100%;">
                  <thead>
                     <tr>
                        <th>Sl</th>
                        <th>Expense Title</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Paid From</th>
                        <th>Date</th>
                        <th>Recorded By</th>
                        <th>Type</th>
                        <th class="text-center">Action</th>
                     </tr>
                  </thead>
                  <tbody>

                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="modal fade" id="expenseVoucherModal" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Expense Voucher</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body" >
            <div id="voucherContent">
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="printVoucher()"><i class="bx bx-printer"></i> Print</button>
         </div>
      </div>
   </div>
</div>

@include('admin.investment.accounting.expense.regular-create-modal')

@include('admin.investment.accounting.expense.regular-edit-modal')
@endsection

@push('styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endpush

@push('scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        updateCounters();
        // Initialize Month Picker
        $('#monthpicker').datetimepicker({
            format: 'MM/YYYY',
            viewMode: 'months'
        });

        // Initialize Date Range Picker
        $('#datepicker').daterangepicker({
            autoUpdateInput: false,
            locale: {
                format: 'MM/DD/YYYY',
                cancelLabel: 'Clear'
            }
        });
        $('#datepicker').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
        });

        $('#datepicker').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });

        // Initialize DataTable
     var table = $('#expense-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("expenses.data") }}',
            data: function (d) {
                d.expense_type = $('#expense_type').val();
                d.expense_by = $('#expense_by').val();
                d.monthpicker = $('#monthpicker').val();
                d.daterange = $('#datepicker').val();
                d.filterExpenseType = $('#filterExpenseType').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Sl
            { data: 'expense_for', name: 'expense_for' },         // Expense For
            { data: 'category', name: 'category' },               // Category
            { data: 'expense_amount', name: 'expense_amount' },   // Amount
            { data: 'account_info', name: 'account_info' },       // Paid From
            { data: 'transaction_date', name: 'transaction_date' }, // Date
            { data: 'recorded_by', name: 'recorded_by' },         // Recorded By
            { data: 'type', name: 'type' },                       // Type
            { data: 'actions', name: 'actions', orderable: false, searchable: false } // Action
        ]
    });


        // Filter on change
        $('#expense_type, #expense_by').on('change keyup', function () {
            table.draw();
            updateCounters();
        });
         $('#filterExpenseType').on('change keyup', function () {
            table.draw();
            updateCounters();
        });
        // For daterangepicker
        $('#datepicker').on('apply.daterangepicker', function(ev, picker) {
            table.draw();
            updateCounters();
        });




        // Reset button
        $('.relode-button').on('click', function () {
            $('#expense_type').val('');
            $('#expense_by').val('');
            $('#monthpicker').val('');
            $('#datepicker').val('');
            table.draw();
        });

        // $(document).on('click', '.edit-expense-btn', function (e) {
        //     e.preventDefault();
        //     var expenseId = $(this).data('id');

        //     $.ajax({
        //         url: '/dashboard/accounting/expenses/' + expenseId + '/edit',
        //         type: 'GET',
        //         success: function (response) {

        //             // Populate modal fields
        //             $('#editExpenseModal input[name="id"]').val(response.id);
        //             $('#editExpenseModal select[name="expense_type"]').val(response.chart_of_accounts_id).trigger('change');
        //             $('#editExpenseModal select[name="account"]').val(response.cash_and_bank_accounts_id).trigger('change');
        //             $('#editExpenseModal input[name="transaction_date"]').val(response.transaction_date);
        //             $('#editExpenseModal input[name="expense_amount"]').val(response.expense_amount);
        //             $('#editExpenseModal input[name="expense_for"]').val(response.expense_for);
        //             if(response.expense_by){
        //                 $('#editExpenseModal select[name="expense_by"]').val(response.expense_by.id).trigger('change');
        //             }
        //             $('#editExpenseModal textarea[name="description"]').text(response.description);

        //             let filesContainer = $('#editExpenseModal .files .files-container');
        //             filesContainer.empty(); // Clear previous files

        //             response.expense_documents.forEach(file => {
        //                 let extension = file.document_path.split('.').pop().toLowerCase();
        //                 let isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension);

        //                 let fileElement = isImage
        //                     ? `<img src="/storage/${file.document_path}" alt="Image" class="img-thumbnail" style="max-width: 100px;">`
        //                     : `<a href="/storage/${file.document_path}" target="_blank"><img src="/admin/assets/images/files/pdf.png" alt="PDF" style="max-width: 50px;"></a>`;

        //                 filesContainer.append(fileElement);
        //             });

        //             // More fields if needed...
        //             $('#editExpenseModal select[name="expense_type"]').attr('disabled', true);
        //             $('#editExpenseModal select[name="account"]').attr('disabled', true);

        //             $('#editExpenseModal').modal('show');

        //             $('.select2').select2({
        //                 theme: "bootstrap",
        //                 width: "100%",
        //                 dropdownParent: $('#editExpenseModal')
        //             });
        //         },
        //         error: function (xhr) {
        //             alert('Failed to load expense data');
        //         }
        //     });
        // });

    });
// function updateCounters() {
//     $.ajax({
//         url: '/dashboard/expenses/counters', // Your controller route
//         type: 'GET',
//         dataType: 'json',
//         success: function (data) {
//             // Set counter text values
//             $('.counter-weekly-expense').text(data.weeklyExpense);
//             $('.counter-monthly-expense').text(data.monthlyExpense);
//             $('.counter-monthly-label').text(`This Month (${data.this_month})`);

//             $('.counter-yearly-expense').text(data.yearlyExpense);
//             $('.counter-yearly-label').text(`This Year (${data.this_year})`);

//             $('.counter-total-expense').text(data.totalExpense);
//         },
//         error: function () {
//             console.error('Failed to fetch counter data.');
//         }
//     });
// }
function updateCounters() {
    const expenseType = $('#expense_type').val();
    const expenseBy = $('#expense_by').val();
    const filterExpenseType = $('#filterExpenseType').val();

    // If you also want to send the date range
    let dateRange = $('#datepicker').val(); // This will be like: "2025-06-01 - 2025-06-30"

    $.ajax({
        url: '/dashboard/expenses/counters',
        type: 'GET',
        data: {
            expense_type: expenseType,
            expense_by: expenseBy,
            filter_expense_type: filterExpenseType,
            date_range: dateRange
        },
        dataType: 'json',
        success: function (data) {
            $('.counter-weekly-expense').text(data.weeklyExpense);
            $('.counter-monthly-expense').text(data.monthlyExpense);
            $('.counter-monthly-label').text(`This Month (${data.this_month})`);

            $('.counter-yearly-expense').text(data.yearlyExpense);
            $('.counter-yearly-label').text(`This Year (${data.this_year})`);

            $('.counter-total-expense').text(data.totalExpense);
        },
        error: function () {
            console.error('Failed to fetch counter data.');
        }
    });
}



    $('#editExpenseForm').on('submit', function (e) {
        e.preventDefault();
        var id = $('input[name="id"]').val();
        var formData = new FormData(this);
        console.log(formData);

        $.ajax({
            url: '/dashboard/accounting/expenses/update/' + id,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#editExpenseModal').modal('hide');
                location.reload();
                // table.reload(); // Reload DataTable
            },
            error: function (xhr) {
                alert('Failed to update expense');
            }
        });
    });
    $('.select2').select2({
        theme: "bootstrap",
        dropdownParent: $('#addRowModal-regular-expense'),
        dropdownAutoWidth: true,
        width: '100%'
    });

    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-expense-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const expense_id = this.getAttribute('data-expense-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this action!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, find the form and submit it
                        document.getElementById('delete-expense-form-' + expense_id).submit();
                    }
                });
            });
        });
    });

    $(document).on('click', '.print-btn', function () {
    const expenseId = $(this).data('id');

    $.ajax({
        url: `/expenses/${expenseId}/voucher`, // Update route accordingly
        method: 'GET',
        success: function (response) {
            console.log(response)
            // Inject returned HTML into modal content
            $('#voucherContent').html(response.html);

            // Show the modal
            $('#expenseVoucherModal').modal('show');
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Failed to load voucher. Please try again.');
        }
    });
});


</script>
<script>

   function printVoucher() {
       const voucherContent = document.getElementById('voucherContent').innerHTML;
       const originalContent = document.body.innerHTML;
       document.body.innerHTML = voucherContent;
       window.print();
       document.body.innerHTML = originalContent;
       // Re-initialize tooltips and other plugins if necessary
       $('[data-bs-toggle="tooltip"]').tooltip();
   }
</script>
<script>
function printVoucher() {
    const voucherContent = document.getElementById('voucherContent').innerHTML;

    const printWindow = window.open('', '', 'width=800,height=900');
    printWindow.document.write(`
        <html>
        <head>
            <title>Print Voucher</title>
            <style>
                @page {
                    size: A5;
                    margin: 0;
                }
                body {
                    margin: 0;
                    font-family: 'Roboto', sans-serif;
                }
                .a5-voucher {
                    width: 148mm;
                    height: 205mm;
                    padding: 20px;
                    box-sizing: border-box;
                    display: flex;
                    flex-direction: column;
                }
            </style>
        </head>
        <body>
            ${voucherContent}
        </body>
        </html>
    `);
    printWindow.document.close();

    printWindow.focus();
    printWindow.print();

    // Optional: auto-close the print window
    printWindow.onafterprint = function () {
        printWindow.close();
    };
}

</script>
@endpush
