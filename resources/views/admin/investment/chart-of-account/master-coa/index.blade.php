@extends('layouts.admin')
@section('title','Chart Of Account')
@section('content')
<style>
    .toggle-section {
        background:#f9f9fb;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        padding: 20px 0;
        margin: 15px 10px;
    }

</style>
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-6">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                      <div class="table-title">
                         <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada' ></i> Master Chart of Accounts</h4>
                      </div>
                      @can('Create MasterChartOfAccount')
                      <div class="multi-button-area ms-md-auto">
                         <a href="#" class="purchase-button" data-bs-toggle="modal" data-bs-target="#createAccountModal">
                         <i class='bx bx-message-square-add bx-tada' ></i> Create COA</a>
                      </div>
                      @endcan
                   </div>
                </div>
                <!--Salary Payment MODAL-->
                <div class="card-body">
                    <div class="row my-4">
                        {{-- <div class="col-lg-6">
                            <h4 class="mb-4">Chart of Accounts Tree</h4>
                            @foreach ($coaTreeByGroup as $group)
                                <div class="accordion" id="coaTree">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingGroup{{ $group['group_id'] }}">
                                            <button class="accordion-button collapsed " type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseGroup{{ $group['group_id'] }}"
                                                aria-expanded="false"
                                                aria-controls="collapseGroup{{ $group['group_id'] }}">
                                                <i class="bi bi-folder-fill me-2 text-primary"></i>
                                                {{ str_pad($group['group_id'], 2, '0', STR_PAD_LEFT) }} - {{ $group['group_name']->account_type }}
                                            </button>
                                        </h2>
                                        <div id="collapseGroup{{ $group['group_id'] }}" class="accordion-collapse collapse"
                                            aria-labelledby="headingGroup{{ $group['group_id'] }}"
                                            data-bs-parent="#coaTree">
                                            <div class="accordion-body ps-4">
                                                @foreach ($group['accounts'] as $account)
                                                <div class="accordion" id="accordionGroup{{ $group['group_id'] }}">
                                                    @include('admin.chartofaccount.coa-node', ['account' => $account])
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div> --}}
                        <div class="col-lg-12">
                            <h4 class="mb-4">Chart of Accounts Tree</h4>
                            <div id="coaTreeView"></div>
                        </div>
                    </div>
                </div>
             </div>
          </div>
          <div class="col-lg-6">
            <div class="card shadow-sm rounded-4 border-0 d-none" id="coaViewSection">
                <div class="card-header bg-info text-white rounded-top-4">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i> Chart of Account Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3" id="coaDetails">
                        <div class="col-sm-6">
                            <h6 class="fw-bold text-muted">Ledger Name:</h6>
                            <p id="viewAccountName" class="mb-1 text-dark"></p>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="fw-bold text-muted">Ledger Code:</h6>
                            <p id="viewAccountCode" class="mb-1 text-dark"></p>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="fw-bold text-muted">Account Group:</h6>
                            <p id="viewAccountGroup" class="mb-1 text-dark"></p>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="fw-bold text-muted">Account Type:</h6>
                            <p id="viewAccountType" class="mb-1 text-dark"></p>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="fw-bold text-muted">Parent Ledger:</h6>
                            <p id="viewParentLedger" class="mb-1 text-dark"></p>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="fw-bold text-muted">Transaction Head:</h6>
                            <span id="viewIsTransactionHead" class="badge bg-primary"></span>
                        </div>
                    </div>

                    <!-- Party Info -->
                    <div class="row border-top pt-3" id="coaPartyInfo">
                        <div class="col-12">
                            <h6 class="fw-bold text-muted">Party Info</h6>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-1"><strong>Type:</strong> <span id="viewPartyType" class="badge bg-success text-capitalize"></span></p>
                            <p class="mb-1"><strong>Name:</strong> <span id="viewPartyName"></span></p>
                            <p class="mb-1"><strong>Phone:</strong> <span id="viewPartyPhone"></span></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-1"><strong>Email:</strong> <span id="viewPartyEmail"></span></p>
                            <p class="mb-1"><strong>Website:</strong> <span id="viewPartyWebsite"></span></p>
                            <p class="mb-1"><strong>Address:</strong> <span id="viewPartyAddress"></span></p>
                        </div>
                    </div>

                    <!-- Placeholder for Branches and Projects -->
                    <div class="row border-top pt-3 mt-3">
                        {{-- <div class="col-12">
                            <h6 class="fw-bold text-muted">Branches</h6>
                            <div id="viewBranches" class="text-muted">-- Coming soon --</div>
                        </div> --}}
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-muted">Projects</h6>
                            <ul id="viewProjects" class="text-muted">

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       </div>
    </div>
 </div>
@can('Update MasterChartOfAccount')
@include('admin.investment.chart-of-account.master-coa.edit-coa')
@endcan

 <!--Chart of Account MODAL-->
<div class="modal fade bs-example-modal-center" id="createAccountModal" tabindex="-1" aria-labelledby="exampleModalgridLabel"
    style="display: none;" aria-modal="true" role="dialog">
    <div class="modal-dialog large-modal modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Create New Chart of Account</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{route('investment.coa.master-coa.store')}}" method="post" id="coaForm">
        @csrf
        @method('POST')
            <div class="modal-body">
                <div class="row">
                <div class="col-lg-9">
                    <div class="form-group">
                        <label for="accountName">Ledger Head Name <span class="text-danger">*</span> </label>
                        <input type="text" class="form-control custom-input" id="accountName"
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
                        <input type="text" class="form-control custom-input" id="ledgerCode" name="ledgerCode"
                        placeholder="Ledger Head Code">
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
                        <select class="form-select form-control custom-input" id="ledgerType" name="ledgerType" required>
                            <option value="">Select Ledger Type</option>
                            @foreach ($accountTypes as $type)
                                @if ($type->status == true)
                                    <option value="{{ $type->id }}">{{ $type->account_type }}</option>
                                @endif
                            @endforeach
                        </select>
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
                        <select class="form-select form-control custom-input select2" name="parentLedger" id="parentLedger">
                            <option value="">Select Parent Ledger</option>
                            {{-- Options will be populated based on selected ledger type --}}
                        </select>
                    </div>
                    @error('parentLedger')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="col-lg-6">
                    <div class="form-group p-2 custom-bg-success-100 d-flex align-items-center justify-content-space-between">
                        <div class="d-block align-items-center ms-3">
                            <label for="email2">Is Transaction Head?</label>
                            <div class="form-check form-switch me-2">
                                <input class="form-check-input me-2" type="checkbox" name="is_transaction_head" role="switch">
                            </div>
                        </div>
                    </div>
                    @error('is_transaction_head')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                {{-- <div class="col-lg-5">
                    <div class="form-group">
                        <label for="email2">Select Project</label>
                        <select class="form-select form-control custom-input" id="defaultSelect" placeholder="Expense Category">
                            <option>Project - 1</option>
                            <option>Project - 2</option>
                        </select>
                    </div>
                </div> --}}
                <div class="col-lg-6">
                    <div class="form-group">
                    <label for="accountType">Account Type <span class="text-danger">*</span></label>
                    <select class="form-select form-control custom-input" id="accountType" name="accountType" required>
                        <option>Select Account Type</option>
                        <option value="1" data-account-type="Cash in Hand">Cash in Hand</option>
                        <option value="2" data-account-type="Cash at Bank">Cash at Bank</option>
                        <option value="3" data-account-type="Fixed Asset">Fixed Asset</option>
                        <option value="4" data-account-type="Accounts Receivable">Accounts Receivable</option>
                        <option value="5" data-account-type="Accounts Payable">Accounts Payable</option>
                    </select>
                    </div>
                    @error('accountType')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="col-lg-12">
                    <!-- RECEIVABLE SECTION -->
                    <div class="row  toggle-section" id="receivableSection" style="display: none;">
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
                    <div class="row card-body toggle-section" id="payableSection" style="display: none;">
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

{{-- Context menu on right click --}}
<div id="contextMenu" class="dropdown-menu shadow" style="display:none; position:absolute; z-index:9999;">
    <a class="dropdown-item" href="#" id="viewNode"><i class="bi bi-eye me-2"></i> View Details</a>
    <a class="dropdown-item" href="#" id="editNode"><i class="bi bi-pencil-square me-2"></i> Edit</a>
    <a class="dropdown-item text-danger" href="#" id="deleteNode"><i class="bi bi-trash me-2"></i> Delete</a>
</div>

@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jstree@3.3.12/dist/themes/default/style.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .vakata-context, .vakata-context ul {
        padding: 5px;
        background: #fff;
        border: 1px solid #ececec;
        box-shadow: 3px 2px 5px #99999975;
        border-radius: 5px;
    }
</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jstree@3.3.12/dist/jstree.min.js"></script>

<script>
    $(document).ready(function () {

        $('#coaTreeView').jstree({
            'core': {
                'data': {
                    'url': '/dashboard/investment/chart-of-account/tree',
                    'dataType': 'json'
                },
                'themes': {
                    'responsive': true,
                    'variant': 'large',
                    'dots': true,
                    'icons': true
                },
                'check_callback': true
            },
            'plugins': ['contextmenu', 'types'],
            'contextmenu': {
                items: function ($node) {
                    return {
                        view: {
                            label: "View",
                            icon: "bi bi-eye text-info",
                            action: function () {
                                viewNodes($node);
                            }
                        },
                        edit: {
                            label: "Edit",
                            icon: "bi bi-pencil-square text-warning",
                            action: function () {
                                editNode($node);
                            }
                        },
                        delete: {
                            label: "Delete",
                            icon: "bi bi-trash text-danger",
                            action: function () {
                                deleteNode($node);
                            }
                        }
                    };
                }
            }
        }).on('ready.jstree', function () {
            $('#coaTreeView').jstree('open_all');
        }).on('hover_node.jstree', function (e, data) {
            const node = data.node;
            const title = node.data?.type_label + " | " + node.data?.code + " - " + node.data?.name;
            $(`#${node.id}_anchor`).attr('title', title);
        });


        $('#ledgerType').on('change', function () {
            var typeId = $(this).val();

            $('#parentLedger').html('<option value="">Loading...</option>');

            if (typeId) {
                $.ajax({
                    url: '/dashboard/investment/chart-of-account/get-coas-by-type/' + typeId,
                    type: 'GET',
                    success: function (data) {

                        $('#parentLedger').empty().append('<option value="">Select Parent Ledger</option>');
                        $.each(data, function (key, coa) {
                            $('#parentLedger').append(`<option value="${coa.id}">${coa.account_code} - ${coa.account_name}</option>`);
                        });

                        $('#parentLedger').select2('destroy').select2({
                            theme: 'bootstrap',
                            width: '100%',
                            dropdownParent: $('#createAccountModal') // Again, your modal ID
                        });
                    },
                    error: function () {
                        $('#parentLedger').html('<option value="">Error loading data</option>');
                    }
                });
            } else {
                $('#parentLedger').html('<option value="">Select Parent Ledger</option>');
            }
        });

        $('#accountType').on('change', function () {
            const selectedText = $('#accountType option:selected').text();

            // Hide all sections by default
            $('#receivableSection').hide();
            $('#payableSection').hide();

            if (selectedText === 'Accounts Receivable') {
                $('#receivableSection').slideDown();
            } else if (selectedText === 'Accounts Payable') {
                $('#payableSection').slideDown();
            }
        });

        function populateCoaDetails(data) {
            console.log(data);

            const accountTypeMap = {
                1: "Cash in Hand",
                2: "Cash at Bank",
                3: "Fixed Asset",
                4: "Accounts Receivable",
                5: "Accounts Payable"
            };

            $('#viewAccountName').text(data.account_name ?? '-');
            $('#viewAccountCode').text(data.account_code ?? '-');
            $('#viewAccountGroup').text(data.account_group ?? '-');
            $('#viewAccountType').text(accountTypeMap[data.account_type] ?? '-');
            $('#viewParentLedger').text(data.parent ? data.parent.account_name : '-');
            $('#viewIsTransactionHead').text(data.is_transaction_head ? 'Yes' : 'No');

            $('#viewProjects').empty();
            if(data.projects){
                $.each(data.projects, function (key, project) {
                    $('#viewProjects').append(`<li style="list-style:none;">${key+1}. ${project.project_name}</li>`);
                });
            }else{
                $('#viewProjects').append(`<li style="list-style:none;>--</li>`);
            }

            if (data.party) {
                $('#viewPartyName').text(data.party.name ?? '-');
                $('#viewPartyPhone').text(data.party.phone ?? '-');
                $('#viewPartyEmail').text(data.party.email ?? '-');
                $('#viewPartyAddress').text(data.party.address ?? '-');
                $('#viewPartyWebsite').text(data.party.website ?? '-');
                $('#viewPartyType').text(data.party.type ?? '-');
            } else {
                $('#viewPartyName, #viewPartyPhone, #viewPartyEmail, #viewPartyAddress, #viewPartyWebsite, #viewPartyType').text('--');
            }
        }

        // Actions
        function viewNodes(node) {
            const id = node.id;
            if (!id) return;

            // Show the view section
            $("#coaViewSection").removeClass("d-none");
            $("#coaViewSection").find('#coaDetails p').text('--');
            $("#coaViewSection").find('#coaPartyInfo span').text('--');

            // Make AJAX request to fetch COA data
            $.ajax({
                url: `/dashboard/investment/chart-of-account/show/${id}`,
                method: "GET",
                success: function(response) {
                    populateCoaDetails(response); // Populate function as defined earlier
                },
                error: function(err) {
                    console.error("Failed to fetch COA data", err);
                    alert("Failed to load chart of account details.");
                }
            });
        };

         // Handle form submission with AJAX
        $('#coaForm').on('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            var form = $(this);
            var url = form.attr('action');
            var formData = form.serialize();

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Display success message using $.notify
                        $.notify({
                            message: "<strong>" + response.message + "</strong>", // Use message from AJAX response
                            icon: 'fas fa-check-circle', // Or your preferred icon
                        }, {
                            type: "success",
                            allow_dismiss: true,
                            delay: 3000,
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            z_index: 2000 // Optional: ensure it's on top of other elements like modals
                        });
                        // Refresh the jsTree
                        $('#coaTreeView').jstree(true).refresh();
                        // Optionally, reset the form
                        form[0].reset();
                        // If you are using a modal, you might want to close it
                        // For example, if your modal has id 'addCoaModal'
                        $('#createAccountModal').modal('hide');

                    } else {
                        // Handle business logic error (e.g., validation failure returned as JSON)
                        $.notify({
                            message: "<strong>Error: " + (response.message || 'An error occurred.') + "</strong>",
                            icon: 'fas fa-exclamation-triangle', // Or your preferred error icon
                        }, {
                            type: "danger", // Or 'warning'
                            allow_dismiss: true,
                            delay: 5000,
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            z_index: 2000
                        });
                        console.error('Error:', response.message || 'An error occurred.');
                    }
                },
                error: function(xhr, status, error) {
                    // Handle AJAX transport errors (e.g., network issue, server 500 error)
                    $.notify({
                        message: "<strong>AJAX Error: " + (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Could not connect to the server.") + "</strong>",
                        icon: 'fas fa-times-circle',
                    }, {
                        type: "danger",
                        allow_dismiss: true,
                        delay: 5000,
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        z_index: 2000
                    });
                    console.error("AJAX Error: ", status, error);
                    console.error("Response Text: ", xhr.responseText);
                }
            });
        });

        function editNode(node){
            const id = node.id;
            const name = node.text;
            // const id = $("#contextMenu").data("node-id");
            if (!id) return;
            // Show modal
            $('#editAccountModal').modal('show');
            $('#coaEditForm')[0].reset();
            // AJAX call to fetch data
            $.ajax({
                url: '/dashboard/investment/chart-of-account/' + id + '/edit',
                type: 'GET',
                success: function(response) {
                    // Populate fields
                    $('#coaEditForm').attr('action', '/dashboard/investment/chart-of-account/update/' + id); // Set form action
                    $('#accountName2').val(response.account_name??'');
                    $('#ledgerCode2').val(response.account_code);

                    $('#coaEditForm').find('#ledgerType2').val(response.account_group);
                    setTimeout(function () {
                        $('#coaEditForm').find('#parentLedger2').val(response.parent_id);
                    }, 300);

                    $('input[name="is_transaction_head"]').prop('checked', response.is_transaction_head === 1);
                    $('#accountType2').val(response.account_type); // Optional, if you're using this

                    // Handle receivable fields
                    if (response.account_type == 4) {
                        $('#receivableSection2').show();
                        $('#receivableSection2').find('input[name="receivableName"]').val(response.party.name);
                        $('#receivableSection2').find('input[name="receivableAddress"]').val(response.party.address);
                        $('#receivableSection2').find('input[name="receivablePhone"]').val(response.party.phone);
                        $('#receivableSection2').find('input[name="receivableEmail"]').val(response.party.email);
                        $('#receivableSection2').find('input[name="receivableWebsite"]').val(response.party.website);
                    } else {
                        $('#receivableSection2').hide();
                    }

                    // Handle payable fields
                    if (response.account_type == 5) {
                        $('#payableSection2').show();
                        $('#payableSection2').find('input[name="payableName"]').val(response.party.name);
                        $('#payableSection2').find('input[name="payableAddress"]').val(response.party.address);
                        $('#payableSection2').find('input[name="payablePhone"]').val(response.party.phone);
                        $('#payableSection2').find('input[name="payableEmail"]').val(response.party.email);
                        $('#payableSection2').find('input[name="payableWebsite"]').val(response.party.website);
                    } else {
                        $('#payableSection2').hide();
                    }
                },
                error: function(xhr) {
                    console.error(xhr);
                    alert('Something went wrong while fetching COA data!');
                }
            });
        };

        $('#coaEditForm').on('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            var form = $(this);
            var url = form.attr('action');
            var formData = form.serialize();

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Display success message using $.notify
                        $.notify({
                            message: "<strong>" + response.message + "</strong>", // Use message from AJAX response
                            icon: 'fas fa-check-circle', // Or your preferred icon
                        }, {
                            type: "success",
                            allow_dismiss: true,
                            delay: 3000,
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            z_index: 2000 // Optional: ensure it's on top of other elements like modals
                        });
                        // Refresh the jsTree
                        $('#coaTreeView').jstree(true).refresh();
                        // Optionally, reset the form
                        form[0].reset();
                        // If you are using a modal, you might want to close it
                        // For example, if your modal has id 'addCoaModal'
                        $('#editAccountModal').modal('hide');

                    } else {
                        // Handle business logic error (e.g., validation failure returned as JSON)
                        $.notify({
                            message: "<strong>Error: " + (response.message || 'An error occurred.') + "</strong>",
                            icon: 'fas fa-exclamation-triangle', // Or your preferred error icon
                        }, {
                            type: "danger", // Or 'warning'
                            allow_dismiss: true,
                            delay: 5000,
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            z_index: 2000
                        });
                        console.error('Error:', response.message || 'An error occurred.');
                    }
                },
                error: function(xhr, status, error) {
                    // Handle AJAX transport errors (e.g., network issue, server 500 error)
                    $.notify({
                        message: "<strong>AJAX Error: " + (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Could not connect to the server.") + "</strong>",
                        icon: 'fas fa-times-circle',
                    }, {
                        type: "danger",
                        allow_dismiss: true,
                        delay: 5000,
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        z_index: 2000
                    });
                    console.error("AJAX Error: ", status, error);
                    console.error("Response Text: ", xhr.responseText);
                }
            });
        });

        function deleteNode(node) {

            const id = node.id;
            if (!id) return;

            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to delete this Chart of Account.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/dashboard/investment/chart-of-account/destroy/${id}`,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message || 'Chart of Account deleted successfully.',
                                timer: 2000,
                                showConfirmButton: false
                            });

                            setTimeout(() => {
                                $('#coaTreeView').jstree(true).refresh();
                            }, 2000);
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: xhr.responseJSON?.message || 'Failed to delete the Chart of Account.'
                            });
                        }
                    });
                }
            });
        };

    });
</script>

@endpush
