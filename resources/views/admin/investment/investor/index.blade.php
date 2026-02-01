@extends('layouts.admin')
@section('title','Investors')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form method="GET" action="{{ route('investor.index') }}">
                        <div class="card-body">
                            <div class="row table-search-box">
                                <div class="col-sm-1 d-flex align-items-center">
                                    <h4 class="project-details-card-header-title d-flex align-content-center"><i class="bx bx-filter-alt bx-tada"></i>Filter</h4>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="search-name">Investor Name</label>
                                        <input type="text" id="search-name" name="name" placeholder="Name or Investor ID" class="form-control custom-input" />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="search-phone">Phone Number</label>
                                        <input type="text" id="search-phone" name="phone" placeholder="Mobile no." class="form-control custom-input" />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="search-email">Email</label>
                                        <input type="text" id="search-email" name="email" placeholder="Email" class="form-control custom-input" />
                                    </div>
                                </div>
                                <div class="col-sm-1 ">
                                    <div class="form-group">
                                        <div class="fs-12" id="reset">Reset</div>
                                        <a href="{{ route('investor.index') }}" name="reset" id="reset" class="relode-button" title="Reset Filter"><i class='bx bx-revision bx-tada'></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Investors</h4>
                            @can('Create Investors')
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#add-investor">
                                <i class="bx bx-message-square-add bx-tada"></i>Create New Investor
                            </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="investor-datatable" class="display table table-striped table-hover" role="grid">
                                            <thead>
                                                <tr role="row">
                                                    <th>Sl</th>
                                                    <th class="text-center w-30">Investor Name</th>
                                                    <th class="text-center w-30">Wallet Info</th>
                                                    <th class="text-center">Withdrawal</th>
                                                    <th class="text-center w-10">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                        {{-- Include your modals here --}}
                                        {{-- @include('admin.investment.investor.withdrawal-account-info')
                                        @include('admin.investment.investor.wallet-recharge-modal')
                                        @include('admin.investment.investor.wallet-history-modal') --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('admin.investment.investor.edit-modal')
@include('admin.investment.investor.create-modal')
@endsection
@push('scripts')
<script>
    $(document).ready(function () {

        var table = $('#investor-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('investor.data') }}",
                data: function (d) {
                    // This part remains the same. It sends the data to the controller.
                    d.name = $('#search-name').val();
                    d.phone = $('#search-phone').val();
                    d.email = $('#search-email').val();
                }
            },
            columns: [
                { data: 'id', name: 'id', orderable: false, searchable: false },
                {data: 'investor_name', name: 'name'},
                {data: 'wallet_info', name: 'wallet_info', orderable: false, searchable: false},
                {data: 'withdrawal', name: 'withdrawal', orderable: false, searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            // Optional: Disable the default DataTables search box if you're only using custom filters
            searching: false
        });

        let searchTimeout;
        const debounce_duration = 500; // 500 milliseconds (half a second)

        // We select all search inputs by their ID and attach the keyup event
        $('#search-name, #search-phone, #search-email').on('keyup', function () {
            // Clear the previous timeout to reset the timer
            clearTimeout(searchTimeout);

            // Set a new timeout
            searchTimeout = setTimeout(function () {
                // After the user stops typing for debounce_duration, redraw the table
                table.draw();
            }, debounce_duration);
        });

        $('#investor-datatable').on('change','.toggle-status', function () {
            const checkbox = $(this);
            const investorId = checkbox.data('id');
            const isChecked = checkbox.is(':checked');
            const statusText = isChecked ? 'Inactive' : 'Active';

            Swal.fire({
                title: `Are you sure?`,
                text: `You are about to change the status to ${statusText}.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/investment/dashboard/investor/${investorId}/toggle-status`,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            Swal.fire('Updated!', 'Status has been updated.', 'success');
                        },
                        error: function () {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                            checkbox.prop('checked', !isChecked);
                        }
                    });
                } else {
                    checkbox.prop('checked', !isChecked);
                }
            });
        });

            // Populate form


        // Edit button click
        $('#investor-datatable').on('click', '.edit-investor-btn', function () {
            const investorId = $(this).data('id');
            console.log('Loading investor with ID:', investorId);

            // It's better to use a named route for the URL
            // Example: route('investors.edit', investorId)
            // I'll use your existing URL structure for now.
            const url = '/investment/dashboard/investor/' + investorId + '/edit';

            $.ajax({
                url: url,
                type: 'GET',
                success: function (response) {
                    // Make sure you have a function named populateEditForm
                    // and a modal with the ID #edit-investor
                    populateEditForm(response.investor);
                    $('#edit-investor').modal('show');
                },
                error: function (xhr) {
                    console.error('Error loading investor:', xhr.responseText);
                    alert('Error loading investor data. Check the console for details.');
                }
            });
        });

        // Withdrawal account method switching - Robust version
        $(document).on('change', '[id^="methodBank-"], [id^="methodBkash-"], [id^="methodRocket-"], [id^="methodNagad-"]', function() {
            const radioId = $(this).attr('id');
            const parts = radioId.split('-');
            const investorId = parts[1];
            const method = $(this).val();

            // Hide all sections for this investor
            $(`[id$="-section-${investorId}"]`).hide();

            // Show the selected section
            $(`#${method}-section-${investorId}`).show();
        });

        // Initialize method sections when modal is shown
        $(document).on('shown.bs.modal', '.modal[id^="add-withdrawal-account-info-"]', function() {
            const modalId = $(this).attr('id');
            const investorId = modalId.replace('add-withdrawal-account-info-', '');
            const selectedMethod = $(this).find('input[name="money_method"]:checked').val();

            $(`[id$="-section-${investorId}"]`).hide();
            $(`#${selectedMethod}-section-${investorId}`).show();
        });
    });
    function populateEditForm(investor) {
        $('#editInvestorForm').attr('action', '/investment/dashboard/investor/' + investor.id);
        $('#edit_name').val(investor.name);
        $('#edit_phone').val(investor.phone);
        $('#edit_email').val(investor.email);
        $('#edit_nid').val(investor.nid);
        $('#edit_address').val(investor.address);
        $('#edit_status').val(investor.status);

        // Image
        if (investor.image) {
            const imageUrl = '/storage/' + investor.image;
            $('#edit_imagePreview').attr('src', imageUrl);
            $('#edit_current_image').val(investor.image);
        }

        // Nominee
        if (investor.nomineeinfo) {
            $('#edit_nomineeToggle').prop('checked', true).trigger('change');
            $('#edit_nominee_name').val(investor.nomineeinfo.name);
            $('#edit_relation').val(investor.nomineeinfo.relation_id).trigger('change');
            $('#edit_nominee_contact').val(investor.nomineeinfo.contact);
            $('#edit_nominee_nid').val(investor.nomineeinfo.nid);
            $('#edit_nominee_address').val(investor.nomineeinfo.address);
        } else {
            $('#edit_nomineeToggle').prop('checked', false).trigger('change');
        }

        // Set district and store upazila to set after AJAX load
        $('#edit_district').val(investor.district_id).trigger('change');
        currentUpazilaId = investor.upazila_id;
    }
</script>
@endpush
