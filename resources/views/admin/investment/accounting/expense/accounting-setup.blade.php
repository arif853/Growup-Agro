@extends('layouts.admin')
@section('title','Account Setup')
@push('styles')
<link rel="stylesheet" href="{{ asset('admin/assets/css/style-bms.css')}}">

@endpush
@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<style>
    .dt-buttons {
    display: none !important;
}

</style>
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
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-primary-2 bx bx-category-alt"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Total Categories</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 total-categories">0</p>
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
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-danger-2 bx bx-minus-circle"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Expense Categories</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 expense-categories">0</p>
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
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-success-2 bx bx-purchase-tag"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Purchase Categories</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 purchase-categories ">0</p>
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
                              <div class="custom-counter-icon-inner"><i class="fs-30 text-info-2 bx bx-check-double"></i></div>
                           </div>
                           <div class="leave-info">
                              <div class="left-content">
                                 <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Active Categories</p>
                                 <p class="title-lg fw-600 lh-0 m-0 pt-2 active-categories ">0</p>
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
               <h4 class="project-details-card-header-title mb-0"><i class='bx bx-list-ul bx-tada'></i> Expense & Purchase Category</h4>
               <div class="ms-auto d-flex align-items-center table-top-head">

                                          <a class="me-1" data-bs-toggle="tooltip" id ="export_pdf" data-bs-placement="top" title="Export PDF" style="background: rgba(21, 94, 239, 0.1);"><img src="{{ asset('admin/assets/images/PD.png') }}" alt="img"></a>
                        <a class="me-1" data-bs-toggle="tooltip" id ="export_excel" data-bs-placement="top" title="Export Excel"><img src="{{ asset('admin/assets/images/Excel.png') }}" alt="img"></a>
                  <button type="button" class="create-btn-info" data-bs-toggle="modal" data-bs-target="#expenseModal" data-action="create">
                  <i class="bx bx-plus-circle bx-tada me-1"></i> Add New Category
                  </button>
               </div>
            </div>
            <div class="row table-search-box gx-2 gy-2">
               <div class="col-lg col-md-4 col-sm-6">
                  <select class="form-select form-control-sm custom-input"id="coa_type">
                     <option value="">Filter by Assigned COA</option>
                           @foreach ($parent_heads as $parent_headf)
                               <option value="{{ $parent_headf->id }}">{{ $parent_headf->account_type }}</option>

                           @endforeach
                  </select>
               </div>
               <div class="col-lg col-md-4 col-sm-6">
                  <select class="form-select form-control-sm custom-input" id="filtertype">
                     <option value="">Filter by Category Type</option>
                     <option value="expense">Expense</option>
                     <option value="purchase">Purchase</option>
                  </select>
               </div>
               <div class="col-lg col-md-4 col-sm-6"><input type="text" class="form-control form-control-sm custom-input"  id="s_name"placeholder="Search by Category Name..."></div>
            </div>
         </div>
         <div class="card-body">
            <div class="table-responsive">
               <table id="category-table" class="display table table-striped table-hover">
                  <thead>
                     <tr>
                        <th>Sl</th>
                        <th>Category Name</th>
                        <th>Category Type</th>
                        <th>Assigned COA</th>
                        <th>Total Transaction</th>
                        <th>Description</th>
                        <th>Status</th>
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



<div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-sm">
            <div class="modal-header">
                <h4 class="project-details-card-header-title">
                    <i class="bx bx-edit bx-tada bx-flip-horizontal"></i> Edit Expense Category
                </h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editExpenseForm">
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="id" id="edit_id">

                        <!-- Type Radio Buttons -->
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="select-btn-info form-check form-check-inline me-3">
                                <input class="form-check-input mt-0" type="radio" name="type" id="edit_expense_category" value="expense">
                                <label class="form-check-label mb-1" for="edit_expense_category">Expense</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="select-btn-info form-check form-check-inline me-3">
                                <input class="form-check-input mt-0" type="radio" name="type" id="edit_purchase_category" value="purchase">
                                <label class="form-check-label mb-1" for="edit_purchase_category">Purchase</label>
                            </div>
                        </div>

                        <!-- Category Name -->
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="edit_expense_name">Category Name <span class="text-danger">*</span></label>
                                <input type="text" name="expense_name" id="edit_expense_name" class="form-control custom-input" required>
                            </div>
                        </div>

                        <!-- Master Account -->
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="edit_parent_head">Select Master Account</label>
                                <select name="parent_head" id="edit_parent_head" class="form-select custom-input" required>
                                    <option disabled selected>-- Select Head --</option>
                                    @foreach ($parent_heads as $parent_head)
                                        <option value="{{ $parent_head->id }}">{{ $parent_head->account_type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Child Ledger Head -->
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="edit_child_nodes">Associated COA Account (Optional)</label>
                                <select name="child_nodes" id="edit_child_nodes" class="form-select custom-input">
                                    <option value="">-- Select COA Account --</option>
                                </select>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="edit_description">Description</label>
                                <textarea class="form-control custom-input" id="edit_description" name="description" rows="3"></textarea>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="edit_status">Status</label>
                                <select name="status" id="edit_status" class="form-select custom-input" required>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <button type="button" class="cancel-button-1 btn btn-danger" data-bs-dismiss="modal">
                            <i class='bx bx-x'></i> Cancel
                        </button>
                        <button type="submit" class="submit-button-1 btn btn-primary">
                            <i class="bx bx-upload"></i> Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="expenseModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="project-details-card-header-title"><i class="bx bx-category-alt bx-tada"></i> Add New Category</h4>
            <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="expenseForm" method="POST">
               <div class="row">

            <div class="col-lg-4 col-md-4 col-sm-6">
                <div class="select-btn-info form-check form-check-inline me-3">
                    <input class="form-check-input mt-0" type="radio" name="type" id="expense_category" value="expense" checked>
                    <label class="form-check-label mb-1" for="expense_category">Expense</label>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6">
                <div class="select-btn-info form-check form-check-inline me-3">
                    <input class="form-check-input mt-0" type="radio" name="type" id="purchase_category" value="purchase">
                    <label class="form-check-label mb-1" for="purchase_category">Purchase</label>
                </div>
            </div>

                  <div class="col-sm-12">
                     <div class="form-group"><label for="categoryName">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control custom-input" id="expense_name" name="expense_name" required></div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <label for="parentCategory">Select Master Account</label>
                        <select name="parent_head" id="parent_head" class="form-select custom-input">
                           <option disabled selected>-- Select Head --</option>
                           @foreach ($parent_heads as $parent_head)
                               <option value="{{ $parent_head->id }}">{{ $parent_head->account_type }}</option>

                           @endforeach
                        </select>
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <label for="associatedCoaAccount">Associated COA Account (Optional)</label>
                        <select name="child_nodes" id="child_nodes" class="form-select custom-input">
                           <option value="">-- Select COA Account --</option>
                        </select>
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group"><label for="categoryDescription">Description</label>
                        <textarea class="form-control custom-input" id="description" name="description" rows="3"></textarea></div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <label for="categoryStatus">Status</label>
                        <select name="ex_status" id="ex_status" class="form-select custom-input" required>
                           <option value="1">Active</option>
                           <option value="0">Inactive</option>
                        </select>
                     </div>
                  </div>
               </div>
               </div>
         <div class="modal-footer border-0">
            <div class="modal-button-box">
               <button type="button" class="cancel-button-1 btn btn-danger" data-bs-dismiss="modal"><i class='bx bx-x'></i> Cancel</button>
               <button type="submit"  class="submit-button-1 btn btn-primary"><i class='bx bx-upload'></i> Submit</button>
            </div>
         </div>
            </form>

      </div>
   </div>
</div>
@push('scripts')
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script>
    $(document).ready(function () {
          let table = $('#category-table').DataTable({
                            processing: true,
                            serverSide: true, // Change to true if using server-side Laravel DataTables
                            ajax: {
                                url: '{{ route("ep.categories.fetch") }}',
                                data: function (d) {
                                            d.coa_type = $('#coa_type').val();
                                            d.s_name = $('#s_name').val();
                                            d.filtertype = $('#filtertype').val();
                                        },
                                type: 'GET',
                                dataSrc: 'data'
                            },
                            columns: [
                                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                                { data: 'name', name: 'name' },
                                { data: 'type', name: 'type' },
                                { data: 'linked_account', name: 'linked_account' },
                                { data: 'total_expense', name: 'total_expense' },
                                { data: 'description', name: 'description' },
                                { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center' },
                                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' }
                            ],
                            dom: 'Bfrtip',
                            // buttons: ['excel', 'pdf', 'csv', 'print']
                        });
            // Filter on change
            $('#coa_type').on('change keyup', function () {
                table.draw();
            });
            $('#s_name').on('change keyup', function () {
                table.draw();
            });
            $('#filtertype').on('change keyup', function () {
                table.draw();
            });

            updateCounters();
            $('#export_pdf').on('click', function () {
        table.button('.buttons-pdf').trigger();
    });

// Excel
$('#export_excel').on('click', function () {
    table.button('.buttons-excel').trigger();
});
    });

function updateCounters() {
    $.ajax({
        url: '/dashboard/ep-categories/counters', // Your actual route
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            $('.total-categories').text(data.total);
            $('.expense-categories').text(data.expense);
            $('.purchase-categories').text(data.purchase);
            $('.active-categories').text(data.active);
        },
        error: function () {
            console.error('Failed to fetch counter data.');
        }
    });
}



</script>
<script>
$(document).ready(function () {
    $('#parent_head').on('change', function () {
        const groupId = $(this).val();
        const $childNodesSelect = $('#child_nodes');

        // Clear and show loading
        $childNodesSelect.empty().append('<option disabled selected>Loading...</option>');

        $.ajax({
            url: '/get-child-nodes',
            type: 'GET',
            data: { group_id: groupId },
            dataType: 'json',
            success: function (data) {
                $childNodesSelect.empty();

                if (data.child.length > 0) {
                    $childNodesSelect.append('<option disabled selected>-- Select Ledger Head --</option>');
                    data.child.forEach(function (child) {
                        // console.log(child);

                        $childNodesSelect.append(
                            '<option value="' + child.id + '">' + child.account_name + '</option>'
                        );
                    });
                } else {
                    $childNodesSelect.append('<option disabled>No ledger heads found</option>');
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', error);
                $childNodesSelect.empty().append('<option disabled selected>Error loading data</option>');
            }
        });
    });
    $('#edit_parent_head').on('change', function () {
        const parentId = $(this).val();
        const $childNodesSelect = $('#edit_child_nodes');

        // Clear and show loading
        $childNodesSelect.empty().append('<option disabled selected>Loading...</option>');

        $.ajax({
            url: '/get-child-nodes',
            type: 'GET',
            data: { group_id: parentId },
            dataType: 'json',
            success: function (data) {
                $childNodesSelect.empty();

                if (data.child.length > 0) {
                    $childNodesSelect.append('<option disabled selected>-- Select Ledger Head --</option>');
                    data.child.forEach(function (child) {
                        $childNodesSelect.append(
                            '<option value="' + child.id + '">' + child.account_name + '</option>'
                        );
                    });
                } else {
                    $childNodesSelect.append('<option disabled>No ledger heads found</option>');
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', error);
                $childNodesSelect.empty().append('<option disabled selected>Error loading data</option>');
            }
        });
    });
});

$(document).ready(function () {
    $('#purchase_head').on('change', function () {
        const parentId = $(this).val();
        const $purchaseChildNodesSelect = $('#purchase_child_nodes');

        // Clear and show loading
        $purchaseChildNodesSelect.empty().append('<option disabled selected>Loading...</option>');

        $.ajax({
            url: '/get-child-nodes',
            type: 'GET',
            data: { parent_id: parentId },
            dataType: 'json',
            success: function (data) {
                $purchaseChildNodesSelect.empty(); // Clear options again

                if (data.child && data.child.length > 0) {
                    $purchaseChildNodesSelect.append('<option disabled selected>-- Select Ledger Head --</option>');
                    data.child.forEach(function (child) {
                        $purchaseChildNodesSelect.append(
                            '<option value="' + child.id + '">' + child.account_name + '</option>'
                        );
                    });
                } else {
                    $purchaseChildNodesSelect.append('<option disabled>No ledger heads found</option>');
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', error);
                $purchaseChildNodesSelect.empty().append('<option disabled selected>Error loading data</option>');
            }
        });
    });
});

$(document).ready(function () {
    $('#expenseForm').on('submit', function (e) {
        e.preventDefault();
        let selectedType = $('input[name="type"]:checked').val(); // Get selected radio
        let formData = {
            name: $('#expense_name').val(),
            parent_head: $('#parent_head').val(),
            child_nodes: $('#child_nodes').val(),
            status: $('#ex_status').val(),
            description: $('#description').val(),
            type: selectedType
        };
        console.log(formData);
        $.ajax({
            url: '/ep-category-store',
            method: "POST",
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                $('#expenseModal').modal('hide');
                $('#expenseForm')[0].reset();
                $.notify("Category added successfully!", {
                    className: 'success',
                    globalPosition: 'top right'
                });
                // location.reload();
            $('#category-table').DataTable().ajax.reload(null, false);

            },
            error: function (err) {
                $.notify("Something went wrong.", {
                    className: 'error',
                    globalPosition: 'top right'
                });
            }
        });
    });
});


$(document).on('click', '.delete-expense-btn', function (e) {
    e.preventDefault();
    const categoryId = $(this).data('id');
    const row = $(this).closest('tr');

    Swal.fire({
        title: 'Are you sure?',
        text: "This will delete the category permanently!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/ep-category-delete/${categoryId}`, // Adjust route if needed
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
                },
                success: function (response) {
                    Swal.fire('Deleted!', response.message, 'success');
                    row.remove(); // remove the row from the table
                },
                error: function (xhr) {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
});


$(document).on('click', '.edit-expense-btn', function () {
    const categoryId = $(this).data('id');
    $.ajax({
        url: `/ep/categories/${categoryId}`,
        type: 'GET',
        success: function (cat) {
            console.log(cat);
            $('#edit_id').val(cat.id);
            $('#edit_expense_name').val(cat.name);
            $('#edit_description').val(cat.description);
            $('#edit_parent_head').val(cat.parent_head_id).change();
            $('#edit_status').val(cat.status);
                // Set the correct radio button for type
            $(`input[name="type"][value="${cat.type}"]`).prop('checked', true);

          $.ajax({
                url: '/get-child-nodes',
                type: 'Get',
                data: {
                    parent_id: cat.parent_head_id,
                    _token: '{{ csrf_token() }}' // Add CSRF token if you're in a Blade file
                },
                success: function (data) {
                    console.log(data);
                    let $childSelect = $('#edit_child_nodes');
                    $childSelect.empty();
                    data.child.forEach(child => {
                        $childSelect.append(`<option value="${child.id}">${child.account_name}</option>`);
                    });
                    $childSelect.val(cat.child_node_id);
                },
                error: function (xhr) {
                    console.error(xhr);
                    $.notify("Failed to load child nodes!", {
                        className: 'error',
                        globalPosition: 'top right'
                    });
                }
            });


            $('#editExpenseModal').modal('show');
        },
        error: function (xhr) {
            console.error(xhr);
            $.notify("Failed to load category data!", { className: 'error', globalPosition: 'top right' });
        }
    });
});
$('#editExpenseForm').on('submit', function (e) {
    e.preventDefault();

    const id = $('#edit_id').val(); // hidden input
    const formData = {
         type: $('input[name="type"]:checked').val(),
        expense_name: $('#edit_expense_name').val(),
        parent_head: $('#edit_parent_head').val(),
        child_nodes: $('#edit_child_nodes').val(),
        description: $('#edit_description').val(),
        status: $('#edit_status').val(),
        _token: '{{ csrf_token() }}', // Required in Laravel POST/PUT requests
        _method: 'PUT' // Laravel expects this to simulate PUT
    };

    $.ajax({
        url: `/ep/categories/${id}`,
        type: 'POST', // Use POST and spoof PUT with _method
        data: formData,
        success: function (response) {
            $('#editExpenseModal').modal('hide');
            $('#editExpenseForm')[0].reset();

            $.notify("Category updated successfully!", {
                className: 'success',
                globalPosition: 'top right'
            });
            $('#category-table').DataTable().ajax.reload(null, false);
            updateCounters();
            // Reload the entire page after a short delay
            // setTimeout(function () {
            //     location.reload();
            // }, 1000); // Wait 1 second so the user sees the notification
        },
        error: function (xhr) {
            console.error(xhr);
            $.notify("Failed to update category!", {
                className: 'error',
                globalPosition: 'top right'
            });
        }
    });
});
    $(document).on('change', '.toggle-status', function () {
    let id = $(this).data('id');
    let status = $(this).is(':checked') ? 0 : 1;

    $.ajax({
        url: '/dashboard/ep-categories/update-status/' + id,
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
            updateCounters();
                 $('#category-table').DataTable().ajax.reload(null, false);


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

</script>

@endpush
@endsection
