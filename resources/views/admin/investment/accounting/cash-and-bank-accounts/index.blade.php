@extends('layouts.admin')
@section('title','Cash and Bank Accounts')
@section('content')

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
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-primary-1 bx bx-wallet"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Total Accounts</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 total_accounts">0</p>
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
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-primary-1 bx bx-money"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Total Cash Balance</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 total_cash_balance">0</p>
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
                              <div class="custom-counter-icon-inner"><i class='fs-30 text-primary-1 bx bxs-wallet-alt' ></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Total Bank Balance</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 total_bank_balance">0</p>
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
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-primary-1 bx bx-mobile-alt"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Total MFS Balance</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 total_mfs_balance">0</p>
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
         <div class="card-header d-flex align-items-center justify-content-between flex-wrap p-3">
            <h4 class="project-details-card-header-title mb-0"><i class='bx bx-wallet'></i> Cash & Bank Accounts</h4>
            <div class="d-flex align-items-center">
               <div class="d-flex align-items-center rounded me-3">
                  <a href="#" id="btnListView" class="list-view-switch active me-1" data-bs-toggle="tooltip" title="List View"><i class="bx bx-list-ul"></i></a>
                  <a href="#" id="btnBoxView" class="list-view-switch" data-bs-toggle="tooltip" title="Box View"><i class="bx bx-grid-alt"></i></a>
               </div>
               @can('Create CashAndBank')
                <a href="#" class="create-btn-info" data-bs-toggle="modal" data-bs-target="#addRowModal-cash-account"><i class='bx bx-message-square-add bx-tada me-1' ></i> Create New Account</a>
               @endcan
            </div>
         </div>
         <div class="card-body">
            <div id="listView">
               <div class="table-responsive">
                  <table id="accounts-table" class="display table table-striped table-hover">
                     <thead>
                        <tr>
                           <th>Sl</th>
                           <th>Account Name</th>
                           <th>Account Number</th>
                           <th>Type</th>
                           <th>Account Holder</th>
                           <th>Current Balance</th>
                           <th>Total Trnsaction</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>

                     </tbody>
                  </table>
               </div>
            </div>
            <div id="boxView" style="display: none;">

            </div>
         </div>
      </div>
   </div>
</div>

    @include('admin.investment.accounting.cash-and-bank-accounts.cash-account-create-modal')

<div id="editAccountModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
   <div class="modal-dialog large-modal modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="project-details-card-header-title"><i class="bx bx-edit"></i> Edit Account</h4>
            <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <ul class="nav nav-pills account-type-pills justify-content-center" id="editAccountTypeTab" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="select-btn-info fs-12 p-3 px-4 w-100 active" id="edit-cash-tab" data-bs-toggle="tab" data-bs-target="#editCashAccountForm" type="button" role="tab" aria-selected="true">
                     <i class='bx bx-wallet-alt icon'></i>Cash Account
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="select-btn-info" id="edit-bank-tab" data-bs-toggle="tab" data-bs-target="#editBankAccountForm" type="button" role="tab" aria-selected="false">
                     <i class='bx bxs-bank icon'></i>Bank Account
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="select-btn-info" id="edit-wallet-tab" data-bs-toggle="tab" data-bs-target="#editMobileWalletForm" type="button" role="tab" aria-selected="false">
                     <i class='bx bx-mobile-alt icon'></i>Mobile Wallet
                  </button>
               </li>
            </ul>

            <form id="editAccountForm">
               <div class="tab-content mt-2">
                  <div class="tab-pane fade show active" id="editCashAccountForm" role="tabpanel">
                     <div class="row">
                            <input type="hidden" id="edit_id" class='edit_id' name="edit_id">

                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="edit_coa_account">Select COA</label>
                              <select class="form-select form-control custom-input" id="edit_cash_coa_account" name="coa_account">
                                 <option value="" selected disabled>Select Chart of Account</option>
                                  @foreach($coa_cash_accounts as $coa)
                                    <option value="{{ $coa->id }}">{{ $coa->account_name }}</option>
                                    @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_cash_account_name">Cash Account Name</label>
                              <input type="text" class="form-control custom-input" id="edit_cash_account_name" name="cash_account_name" placeholder="e.g., Main Cash Account">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_cash_account_holder">Account Holder Name</label>
                              <input type="text" class="form-control custom-input" id="edit_cash_account_holder" name="cash_account_holder" placeholder="e.g., John Doe">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_cash_contact">Contact Number</label>
                              <input type="text" class="form-control custom-input" id="edit_cash_contact" name="cash_contact" placeholder="e.g., +8801XXXXXXXXX">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_cash_opening_date">Opening Date</label>
                              <input type="date" class="form-control custom-input" id="edit_cash_opening_date" name="cash_opening_date">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_cash_opening_balance">Opening Balance</label>
                              <input type="number" min="0" step="0.01" class="form-control custom-input" id="cash_opening_balance" name="edit_cash_opening_balance" placeholder="e.g., 50000.00">
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="tab-pane fade" id="editBankAccountForm" role="tabpanel">
                     <div class="row">
                            <input type="hidden" id="edit_id" class='edit_id' name="edit_id">

                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="edit_bank_coa_account">Select COA</label>
                              <select class="form-select form-control custom-input" id="edit_bank_coa_account" name="coa_account">
                                 <option value="" selected disabled>Select Chart of Account</option>
                                  @foreach($coa_cash_accounts as $coa)
                                    <option value="{{ $coa->id }}">{{ $coa->account_name }}</option>
                                    @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_bank_account_name">Bank Account Name</label>
                              <input type="text" class="form-control custom-input" id="edit_bank_account_name" name="edit_bank_account_name" placeholder="e.g., Current Account">
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="edit_bank_name">Bank Name</label>
                              <select class="form-select form-control custom-input" id="edit_bank_name" name="edit_bank_name">
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->name }}">{{ $bank->name }}</option>
                                    @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_bank_branch_name">Branch Name</label>
                              <input type="text" class="form-control custom-input" id="edit_bank_branch_name" name="edit_bank_branch_name" placeholder="e.g., Gulshan Branch">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_bank_account_holder">Account Holder Name</label>
                              <input type="text" class="form-control custom-input" id="edit_bank_account_holder" name="edit_bank_account_holder" placeholder="e.g., Company Name Ltd.">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_bank_account_number">Account Number</label>
                              <input type="text" class="form-control custom-input" id="edit_bank_account_number" name="edit_bank_account_number" placeholder="e.g., 1234567890">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_bank_opening_date">Opening Date</label>
                              <input type="date" class="form-control custom-input" id="edit_bank_opening_date" name="edit_bank_opening_date">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_bank_opening_balance">Opening Balance</label>
                              <input type="number" min="0" step="0.01" class="form-control custom-input" id="edit_bank_opening_balance" name="edit_bank_opening_balance" placeholder="e.g., 1000000.00">
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="tab-pane fade" id="editMobileWalletForm" role="tabpanel">
                     <div class="row">
                            <input type="hidden" id="edit_id" class='edit_id' name="edit_id">

                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="edit_wallet_coa_account">Select COA</label>
                              <select class="form-select form-control custom-input" id="edit_wallet_coa_account" name="coa_account">
                                 <option value="" selected disabled>Select Chart of Account</option>
                                  @foreach($coa_cash_accounts as $coa)
                                    <option value="{{ $coa->id }}">{{ $coa->account_name }}</option>
                                    @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_wallet_account_name">Wallet Name</label>
                              <input type="text" class="form-control custom-input" id="edit_wallet_account_name" name="account_name" placeholder="e.g., My Personal bKash">
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label for="edit_wallet_account_type">Wallet Type</label>
                              <select class="form-select form-control custom-input" id="edit_wallet_account_type" name="wallet_account_type">
                                 <option value="">Select Wallet Type</option>
                                 <option>bKash</option>
                                 <option>Nagad</option>
                                 <option>Rocket</option>
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_wallet_number">Wallet Number</label>
                              <input type="text" class="form-control custom-input" id="edit_wallet_number" name="wallet_number" placeholder="e.g., 01XXXXXXXXX">
                           </div>
                        </div>
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="edit_wallet_opening_date">Opening Date</label>
                              <input type="date" class="form-control custom-input" id="edit_wallet_opening_date" name="wallet_opening_date">
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer border-0">
            <button type="button" id="submitEditAccount" class="btn btn-primary">Update</button>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
         </div>
      </div>
   </div>
</div>


@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('admin/assets/css/style-bms.css')}}">
<style>
    .select2-container {
        z-index: 9999 !important;
    }
</style>
@endpush
@push('scripts')
<script>

    $(document).ready(function () {
        let table = $('#accounts-table').DataTable({
            processing: true,
            serverSide: false, // Change to true if using server-side Laravel DataTables
            ajax: {
                url: '/cash-bank-accounts/fetch',
                type: 'GET',
                dataSrc: 'data'
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'cash_or_bank_account_name', name: 'cash_or_bank_account_name' },
                { data: 'account_number', name: 'account_number' },
                { data: 'account_type', name: 'account_type' },
                { data: 'account_holder_name', name: 'account_holder_name' },
                { data: 'current_balance', name: 'current_balance' },
                { data: 'total_transaction', name: 'total_transaction' },
                { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' }
            ],
            // dom: 'Bfrtip',
            // buttons: ['excel', 'pdf', 'csv', 'print']
        });
        updateCounters();
    });

    function updateCounters() {
        $.ajax({
            url: '/dashboard/cash-banks/counters', // Your actual route
            type: 'GET',
            dataType: 'json',
            success: function (data) {
            $('.total_accounts').text(data.total_accounts);
            $('.total_cash_balance').text(data.balances['Cash Account'] ?? 0);
            $('.total_bank_balance').text(data.balances['Bank Account'] ?? 0);
            $('.total_mfs_balance').text(data.balances['Mobile Wallet'] ?? 0);

            },
            error: function () {
                console.error('Failed to fetch counter data.');
            }
        });
    }

    $(document).on('click', '.delete-account-btn', function (e) {
        e.preventDefault();

        let methodId = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This will permanently delete the payment method.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e3342f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/dashboard/cash-banks/delete/${methodId}`,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.status === 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            $('#accounts-table').DataTable().ajax.reload(null, false);
                                updateCounters();
                                loadBoxViewData();


                            // Remove the row from the table
                        } else {
                            Swal.fire('Error', response.message || 'Failed to delete.', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
                    }
                });
            }
        });
    });

    $(document).ready(function () {
        // Load box view content on page load
        loadBoxViewData();

        // List View click (if you want to hide boxView and mark list active)
        $('#btnListView').click(function (e) {
            e.preventDefault();
            $(this).addClass('active');
            $('#btnBoxView').removeClass('active');
            $('#boxView').hide(); // Hide box view
            $('#listView').show();
            // Add your list view code here (optional)
        });

        // Box View click
        $('#btnBoxView').click(function (e) {
            e.preventDefault();
            $(this).addClass('active');
            $('#btnListView').removeClass('active');
            $('#boxView').show(); // Show box view
            $('#listView').hide(); // Hide box view

            loadBoxViewData();    // Reload data on every click (optional)
        });


    });

    $(document).on('change', '.toggle-status', function () {
        let id = $(this).data('id');
        let status = $(this).is(':checked') ? 0 : 1;

        $.ajax({
            url: '/dashboard/cash-banks/update-status/' + id,
            type: 'POST',
            data: {
                status: status
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                $('#accounts-table').DataTable().ajax.reload(null, false);

            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to update status.',
                });
            }
        });
    });

    function loadBoxViewData() {
        $.ajax({
            url: '/cash-bank-accounts/boxview', // Replace with your actual route
            method: 'GET',
            beforeSend: function () {
                $('#boxView').html('<p class="text-center">Loading...</p>');
            },
            success: function (response) {
                $('#boxView').html(response); // Assuming the server returns full HTML cards
            },
            error: function () {
                $('#boxView').html('<p class="text-danger text-center">Failed to load data.</p>');
            }
        });
    }

    $(document).on('click', '.edit-account-btn', function () {
        const accountId = $(this).data('id');
                    $('.edit_id').val(accountId);

        // AJAX to fetch account data
        $.ajax({
            url: `/dashboard/cash-banks/${accountId}/edit`,
            type: 'GET',
            success: function (data) {
                console.log(data)
                var accountType = data.account_type; // e.g., 'Cash Account', 'Bank Account', 'Mobile Wallet'

                const typeToTabId = {
                    'Cash Account': '#editCashAccountForm',
                    'Bank Account': '#editBankAccountForm',
                    'Mobile Wallet': '#editMobileWalletForm'
                };

                // Reset modal tabs
                $('#editAccountModal .tab-pane').removeClass('show active');
                $('#editAccountModal .select-btn-info').removeClass('active');

                // Show relevant tab
                // console.log(typeToTabId[accountType])    ;
                $(typeToTabId[accountType]).addClass('show active');
                // $(`#editAccountModal button[data-bs-target="${typeToTabId[accountType]}"]`).addClass('active');

                // Clear all fields
                $('#editAccountModal form')[0].reset();



                if (accountType === 'Cash Account') {
                    $('#edit_cash_coa_account').val(data.coa_id);
                    $('#edit_cash_account_name').val(data.cash_or_bank_account_name ?? '');
                    $('#edit_cash_account_holder').val(data.account_holder_name ?? '');
                    $('#edit_cash_contact').val(data.phone ?? '');
                    $('#edit_cash_opening_date').val(data.opening_date ?? '');
                    $('#edit_cash_opening_balance').val(data.opening_balance ?? '');
                }

                if (accountType === 'Bank Account') {
                    $('#edit_bank_coa_account').val(data.coa_id);
                    $('#edit_bank_account_name').val(data.cash_or_bank_account_name ?? '');
                    $("#edit_bank_name option").filter(function() {
                        return $(this).text().trim() === (data.bank_name || '').trim();
                    }).prop('selected', true);

                    $('#edit_bank_branch_name').val(data.branch_name ?? '');
                    $('#edit_bank_account_holder').val(data.account_holder_name ?? '');
                    $('#edit_bank_account_number').val(data.account_number ?? '');
                    $('#edit_bank_opening_date').val(data.opening_date ?? '');
                    $('#edit_bank_opening_balance').val(data.opening_balance ?? '');
                }

                if (accountType === 'Mobile Wallet') {
                    $('#edit_wallet_coa_account').val(data.coa_id);
                    $('#edit_wallet_account_name').val(data.cash_or_bank_account_name ?? '');
                    $('#edit_wallet_account_type').val(data.bank_name ?? '');
                    $('#edit_wallet_number').val(data.account_number ?? '');
                    $('#edit_wallet_opening_date').val(data.opening_date ?? '');
                }


                // Show modal
                $('#editAccountModal').modal('show');
            },
            error: function () {
                Swal.fire('Error', 'Failed to fetch account data.', 'error');
            }
        });
    });

    $(document).on('click', '#submitEditAccount', function (e) {
        e.preventDefault();

        const activeTab = $('#editAccountModal .tab-pane.show.active');
        const $modal = $('#editAccountModal');
        const $activeTabPane = $modal.find('.tab-pane.active');

        // Determine account type from the active tab pane ID
        let accountType = '';
        const paneId = $activeTabPane.attr('id');
        if (paneId === 'editCashAccountForm') accountType = 'cash';
        else if (paneId === 'editBankAccountForm') accountType = 'bank';
        else if (paneId === 'editMobileWalletForm') accountType = 'wallet';

        // Correct: use serializeArray instead of serialize
        const formData = activeTab.find(':input').serializeArray();

        // Add account_type manually
        formData.push({ name: 'account_type', value: accountType });
            // Optional: Include shared fields like COA if outside the tab-pane
            // Or adjust to grab the whole form if appropriate
            // const formData = $('#editAccountForm').serialize();

            const accountId = $('.edit_id').val(); // or save accountId in modal or hidden input
            console.log(accountId, formData);
            $.ajax({
                url: `/dashboard/cash-banks/update/${accountId}`,
                method: 'post', // or 'POST' if you're not updating
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: formData,
                success: function (response) {
                    Swal.fire('Success', 'Account updated successfully!', 'success');
                    $('#editAccountModal').modal('hide');
                    $('#accounts-table').DataTable().ajax.reload(null, false);
                    loadBoxViewData();
                    // reload your DataTable or refresh page if needed
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    Swal.fire('Error', 'Failed to update account.', 'error');
                }
        });
    });



</script>
@endpush
