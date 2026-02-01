@extends('layouts.admin')
@section('title','Ads')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
            <div class="col-md-4">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada' ></i>Create Ads</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label >Ads Title</label>
                                        <input type="text" class="form-control custom-input"  placeholder="Ads Title">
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
                                    <input class="form-check-input" type="checkbox" id="limitedAdsCheckbox">
                                        <label class="form-check-label" for="limitedAdsCheckbox">
                                            Is This Ads Limited?
                                        </label>
                                    </div>
                                </div>

                                <div id="adsDates" class="row d-none mb-3 pe-0">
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
                                <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="image">Ads Image</label>
                                            <input type="file" class="form-control custom-input" id="image">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <img class="border border-1 border-black rounded" src="{{ asset('frontend') }}\assets\images\gallery.jpg" width="120px" height="85px">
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
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada' ></i>Ads Lists</h4>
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
                                        <th>Ads Title</th>
                                        <th>Ads Image</th>
                                        <th>Duration</th>
                                        <th class="text-center">Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                        <tr role="row" class="odd">
                                            <td class="sorting_1">01</td>
                                            <td class="expense-title-1">
                                                <div class="expense-title-1">20% Summer Sale Dhamaka Offer</div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <img class="border border-1 border-black rounded" src="{{ asset('frontend') }}\assets\images\gallery.jpg" width="120px" height="85px">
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
    $('#limitedAdsCheckbox').on('change', function () {
    if ($(this).is(':checked')) {
        $('#adsDates').removeClass('d-none');
    } else {
        $('#adsDates').addClass('d-none');
    }
    });
});
</script>
@endpush
