@extends('layouts.admin')
@section('title','Offer')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
            <div class="col-md-4">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada' ></i>Create Offer</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Select Product</label>
                                        <select class="form-select">
                                            <option value="" selected>--Select--</option>
                                            <option value="">Product 1</option>
                                            <option value="">Product 2</option>
                                            <option value="">Product 3</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label >Offer Name</label>
                                        <input type="text" class="form-control custom-input"  placeholder="Offer Name">
                                    </div>
                                </div>
                                <div class="col-sm-6 pe-0">
                                    <div class="form-group">
                                        <label >Offer Percentage</label>
                                        <input type="number" min="0" class="form-control custom-input"  placeholder="Offer Percentage">
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Offer Type</label>
                                        <select class="form-select">
                                            <option value="" selected>--Select--</option>
                                            <option value="">Eid Offer</option>
                                            <option value="">Summer Offer</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-select">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                    <div class="col-sm-12">
                                        <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="limitedOfferCheckbox">
                                            <label class="form-check-label" for="limitedOfferCheckbox">
                                                Is This Offer Limited?
                                            </label>
                                        </div>
                                    </div>

                                    <div id="offerDates" class="row d-none mb-3 pe-0">
                                        <div class="col-sm-6 pe-0">
                                            <div class="form-group">
                                                <label>Start Date</label>
                                                <input type="text" class="form-control custom-input datepicker" placeholder="Offer Start Date">
                                            </div>
                                        </div>
                                        <div class="col-sm-6 pe-0">
                                            <div class="form-group">
                                                <label>End Date</label>
                                                <input type="text" class="form-control custom-input datepicker" placeholder="Offer End Date">
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>Cancel</a>
                                <a href="#" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Submit</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
          <div class="col-md-8">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada' ></i>Offer Lists</h4>
                   </div>
                </div>
                <div class="card-body">
                   <div class="table-responsive">
                      <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                         <div class="row">
                            <div class="col-sm-12">
                               <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                  <thead class="">
                                     <tr role="row">
                                        <th>Sl</th>
                                        <th>Offer Name</th>
                                        <th>Product</th>
                                        <th>Duration</th>
                                        <th class="text-center">Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                        <tr role="row" class="odd">
                                            <td class="sorting_1">01</td>
                                            <td class="expense-title-1">
                                                <div class="expense-title-1">20% Summer Sale Dhamaka Offer</div>
                                                <div class=" mb-0 badge badge-info">Summer Offer</div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img class="border border-1 border-black rounded me-2" src="{{ asset('frontend') }}\assets\images\gallery.jpg" width="60px" height="42px">
                                                    <a href="#" class="text-start">
                                                        <p class="expense-title-1 mb-0">Organic Tomato</p>
                                                    </a>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="">
                                                    <div class="expense-title-1">21-05-2025 to 01-06-2025</div>
                                                    <div class="badge bg-warning mt-1 text-center text-dark">12 Days</div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="button r" id="button-1">
                                                    <input type="checkbox" class="checkbox">
                                                    <div class="knobs"></div>
                                                    <div class="layer"></div>
                                                </div>
                                                <div class="mt-2 form-button-action align-items-center">
                                                    <button class="btn btn-primary btn-link btn-md " data-bs-toggle="modal" data-bs-title="Edit">
                                                    <i class="bx bxs-edit bx-tada"></i> </button>
                                                    <button class="btn btn-danger btn-link btn-md " data-bs-toggle="tooltip" data-bs-title="Delete">
                                                    <i class="bx bx-trash-alt"></i> </button>
                                                </div>
                                            </td>
                                        </tr>
                                  </tbody>
                               </table>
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
@endsection
@push('scripts')
<script>
$(document).ready(function () {
    $('#limitedOfferCheckbox').on('change', function () {
    if ($(this).is(':checked')) {
        $('#offerDates').removeClass('d-none');
    } else {
        $('#offerDates').addClass('d-none');
    }
    });
});
</script>
@endpush
