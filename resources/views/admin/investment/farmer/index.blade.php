@extends('layouts.admin')
@section('title','Farmers')
@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }

</style>
@endpush
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">
            <div class="card">
               <div class="card-body">
                  <div class="row table-search-box">
                     <div class="col-sm-8 d-flex align-items-center">
                        <h4 class="project-details-card-header-title d-flex"><i class="bx bx-filter-alt bx-tada"></i>Filter</h4>
                     </div>
                     <div class="col-sm-3">
                        <div class="form-group">
                           <input type="text" name="" id="" placeholder="Farmer ID / Mobile no. / Name" class="form-control custom-input" />
                        </div>
                     </div>
                     <div class="col-sm-1">
                        <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                     </div>
                  </div>
               </div>
            </div>
            <div class="card card-round">
               <div class="card-header project-details-card-header">
                  <div class="d-flex align-items-center">
                     <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Farmers</h4>
                     @can('Create Farmers')
                     <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#add-farmer"><i class="bx bx-message-square-add bx-tada"></i>Add New</a>
                     @endcan
                  </div>
                  @include('admin.investment.farmer.add-modal')
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                        <div class="row">
                           <div class="col-sm-12">
                              <table id="farmerTable"
                                 class="display table table-striped table-hover basic-datatables" role="grid"
                                 aria-describedby="add-row_info">
                                 <thead class="">
                                    <tr role="row">
                                       <th>Sl</th>
                                       <th class="text-center">Farmer Name</th>
                                       <th class="text-center">Contact info</th>
                                       {{-- <th class="text-center">Project Info</th> --}}
                                       <th class="text-center">Status</th>
                                       <th>Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>

                                 </tbody>
                              </table>
                                @include('admin.investment.farmer.edit-modal')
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

<div id="edit_farmer_modal" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title">
                    <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Edit Farmer
                </h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <form id="edit_addFarmerForm">
                        <input type="hidden" name="edit_farmer_id" id="edit_farmer_id">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="edit_category_name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="edit_name" id="edit_name"
                                        placeholder="Farmer name">
                                    <span class="text-danger error-message" id="edit_error-name"></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="edit_category_name">Contact Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="edit_contact_number" id="edit_contact_number"
                                        placeholder="Contact Number">
                                    <span class="text-danger error-message" id="edit_error-contact_number"></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>District</label>
                                    <select class="form-control custom-input select2" name="edit_district" id="edit_district">
                                        <option value=""selected disabled>---Please Select---</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->name }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" class="form-control custom-input" name="edit_address" id="edit_address"
                                        placeholder="Address">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Gender</label>
                                    <select class="form-control custom-input select2" name="edit_gender" id="edit_gender">
                                        <option value=""selected disabled>---Please Select---</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="others">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control custom-input" name="edit_email" id="edit_email"
                                        placeholder="Email">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>NID Number</label>
                                    <input type="text" class="form-control custom-input" name="edit_nid_number" id="edit_nid_number"
                                        placeholder="Enter NID Number">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control custom-input" name="edit_status" id="edit_status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Image</label>
                                    <input type="file" class="form-control custom-input" name="edit_image" id="edit_image">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer border-0">
                <div class="modal-button-box">
                    <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i> Cancel</a>
                    <a href="javascript:void(0);" class="submit-button-1" id="submitEditFarmer">
                        <i class='bx bx-upload bx-flashing'></i> Update
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

$(document).ready(function () {
    $('#edit_farmer_modal').on('shown.bs.modal', function () {
        const modal = $(this);
        modal.find(
            '#edit_district, #edit_gender'
        ).select2({
            dropdownParent: modal,
        });
    });
});
$(function () {
    $('#farmerTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('farmers.list') }}',
        columns: [
            { data: 'id', name: 'id', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'contact', name: 'contact' },
            // { data: 'projects', name: 'projects', orderable: false, searchable: false, defaultContent: 'N/A' },
            { data: 'status', name: 'status', defaultContent: 'Active' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });
});


    $(document).on('change', '.toggle-status', function () {
    let id = $(this).data('id');
    let status = $(this).is(':checked') ? 0 : 1;
    // console.log(id);
    // console.log(status);


    $.ajax({
        url: '/farmer/update-status/' + id,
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

$(document).on('click', '.delete-farmer', function () {
    const id = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/farmers/delete/' + id,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $('#farmerTable').DataTable().ajax.reload(null, false);
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong.',
                    });
                }
            });
        }
    });
});


$(document).ready(function () {
    $(document).on('click', '.edit-farmer', function (e) {
        e.preventDefault();
        const farmerId = $(this).data('id');

        $.ajax({
            url: `/farmers/${farmerId}/edit`,
            type: 'GET',
            success: function (data) {
                console.log(data);
                $('#edit_name').val(data.name);
                $('#edit_contact_number').val(data.contact_number);
                $('#edit_district').val(data.district);
                $('#edit_address').val(data.address);
                $('#edit_gender').val(data.gender);
                $('#edit_email').val(data.email);
                $('#edit_nid_number').val(data.nid_number);
                $('#edit_status').val(data.status);
                $('#edit_farmer_id').val(data.id); // Make sure this element exists
                $('#edit_farmer_modal').modal('show');
            },
            error: function (xhr) {
                console.error("Error fetching farmer data:", xhr);
                // alert("Failed to load farmer data.");
            }
        });
    });
});


$(document).on('click', '#submitEditFarmer', function (e) {
    e.preventDefault();

    let formData = new FormData($('#edit_addFarmerForm')[0]);
    const farmerId = $('#edit_farmer_id').val();

    $.ajax({
        url: `/farmers/update/${farmerId}`, // Laravel RESTful update URL
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // assuming token is in a meta tag
        },
        success: function (response) {
            $.notify(response.message || "Farmer updated successfully!", "success");
            $('#edit_farmer_modal').modal('hide');
            $('#edit_addFarmerForm')[0].reset();
            $('#farmerTable').DataTable().ajax.reload(null, false); // if you're using a table
        },
        error: function (xhr) {
            $('.error-message').text(''); // clear previous

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, value) {
                    $('#edit_error-' + key).text(value[0]);
                });
            } else {
                $.notify("An unexpected error occurred.", "error");
            }
        }
    });
});

</script>

@endsection

