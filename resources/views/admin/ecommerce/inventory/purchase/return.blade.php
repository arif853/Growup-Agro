@extends('layouts.admin')
@section('title','Purchase Return List')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Purchase Return</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#return-purchase"><i class='bx bx-message-square-add bx-tada'></i> Return Purchase</a>
                   </div>
                   @include('admin.ecommerce.inventory.purchase.return-purchase-modal')
                   <div class="row table-search-box pt-3 pb-2">
                        <div class="col-sm-5">
                            <div class="form-group">
                                <select class="form-select form-control custom-input " id="defaultSelect" placeholder="Brand">
                                    <option>All Product</option>
                                    <option>Option2</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input datepicker" placeholder="From Date">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input datepicker" placeholder="To Date">
                            </div>
                        </div>

                        <div class="col-sm-1">
                                <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                   <div class="table-responsive">
                      <table class="display table table-striped table-hover basic-datatables">
                         <thead>
                            <tr>
                               <th>Sl</th>
                               <th>Purchase Date</th>
                               <th>Product</th>
                               <th class="text-center">Amount</th>
                               <th class="text-center">QTY</th>
                               <th class="text-center">Action</th>
                            </tr>
                         </thead>
                         <tbody>
                            <tr>
                               <td>01</td>
                               <td>
                                    <div class="item-list">
                                        <div class="info-user">
                                            <span><i class='bx bx-calendar' ></i>01 May 2025</span>
                                        </div>
                                    </div>
                               </td>
                               <td>
                                    <div class="d-flex align-items-center">
                                        <img class="border border-1 border-black rounded me-2" src="{{ asset('frontend') }}\assets\images\gallery.jpg" width="60px" height="42px">
                                        <a href="#" class="text-start">
                                            <p class="expense-title-1 mb-0">Organic Tomato</p>
                                        </a>
                                    </div>
                                </td>

                               <td class="text-center">
                                    <button type="button" class="btn p-2 bg-white fs-10 text-black-1 custom-border-success-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                        <p class="project-semi-title-3 ">978,000 <span class="fs-10 text-black-1">BDT</span></p>
                                    </button>
                               </td>
                               <td class="text-center">
                                    10
                               </td>
                               <td class="text-center">
                                    <div class="mt-2 form-button-action align-items-center">
                                        <button class="btn btn-info btn-link btn-md " title="Details">
                                        <i class="bx bxs-show bx-tada"></i> </button>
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
@endsection
