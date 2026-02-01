@extends('layouts.admin')
@section('title','Coupon')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada' ></i>Coupon List</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#create-coupon"><i class='bx bx-message-square-add bx-tada'></i>Create Coupon</a>
                   </div>
                </div>
                @include('admin.ecommerce.promotion.coupon.create-modal')
                <div class="card-body">
                   <div class="table-responsive">
                      <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                         <div class="row">
                            <div class="col-sm-12">
                               <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                  <thead class="">
                                     <tr role="row">
                                        <th>Sl</th>
                                        <th>Title</th>
                                        <th>Code</th>
                                        <th>Discount</th>
                                        <th>QTY</th>
                                        <th>Expire Date</th>
                                        <th class="text-center">Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                        <tr role="row" class="odd">
                                            <td class="sorting_1">01</td>
                                            <td>
                                                <p class="expense-title-1">Summer Stock Clear</p>
                                            </td>
                                            <td>
                                                <p class="expense-title-1">SUMMER40</p>
                                            </td>
                                            <td>
                                                <div class="border custom-bg-success-1 rounded custom-border-success-1 p-0 ps-2 m-0 mb-2">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div class="text-start">
                                                            <p class="project-semi-title-3 text-white">Percentage</p>
                                                        </div>
                                                        <button type="button" class="d-flex align-items-center  btn p-2 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                                            <p class="project-semi-title-3 ">40 <span class="fs-10 text-black-1">%</span></p>
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                            </td>
                                            <td>50</td>
                                            <td>
                                                <span><i class='bx bx-calendar' ></i>01 June 2025</span>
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
