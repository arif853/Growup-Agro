@extends('layouts.admin')
@section('title','Canceled Order')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Canceled Order</h4>
                   </div>
                   <div class="row table-search-box pt-3 pb-2">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <select class="form-select form-control custom-input " id="defaultSelect">
                                    <option>All Customer</option>
                                    <option>Option2</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" id="sku" name="sku" placeholder="Customer Phone">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" id="sku" name="sku" placeholder="Order ID">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" id="sku" name="sku" placeholder="SKU">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                            <select class="form-select form-control custom-input " id="defaultSelect">
                                <option>Order Status</option>
                                <option>Option2</option>
                            </select>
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
                               <th>Order</th>
                               <th>Customer</th>
                               <th>Product</th>
                               <th class="text-center">Payable</th>
                               <th class="text-center">Due</th>
                               <th class="text-center">Status</th>
                               <th>Action</th>
                            </tr>
                         </thead>
                         <tbody>
                            <tr>
                               <td>01</td>
                               <td>
                                    <div class="item-list">
                                        <div class="info-user">
                                            <a href="#" class="text-start">
                                                <span class="expense-title-1"><i class='bx bx-receipt '></i> 30012</span>
                                            </a>
                                            <br/>
                                            <span><i class='bx bx-calendar' ></i>01 May 2025</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center overflow-hidden w-100">
                                        <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/profiles/avatar-24.jpg" class="rounded border avatar avatar-md me-2" alt="img">
                                        <div class="w-100">
                                        <a href="#" class="text-start">
                                            <p class="expense-title-1 mb-0">Md. Riyazul Islam</p>
                                        </a>
                                        <div class="d-flex align-items-center justify-content-between">
                                        <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">(3841)</span></p>
                                        <p class="project-semi-title-3 mt-2 mb-0"><i class="bx bxs-map me-1"></i>Dhaka-1217</p>
                                        </div>

                                        </div>
                                    </div>

                                    <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <a href="#" class="w-50 project-semi-title-3"><i class="bx bx-phone me-1"></i>+8801844674502</a>
                                        <a href="#" class="w-50 project-semi-title-3"><i class="bx bx-envelope me-1"></i>ceo@qbit-tech.com</a>
                                        </div>
                                    </div>
                                </td>
                               <td>
                                    <div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="text-start">
                                                <p class="project-semi-title-3 text-white">Fresh Guava</p>
                                            </div>
                                            <button type="button" class="d-flex align-items-center  btn p-2 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                                <p class="project-semi-title-3 ">30 <span class="fs-10 text-black-1">QTY</span></p>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="text-start">
                                                <p class="project-semi-title-3 text-white">Fresh Guava</p>
                                            </div>
                                            <button type="button" class="d-flex align-items-center  btn p-2 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                                <p class="project-semi-title-3 ">30 <span class="fs-10 text-black-1">QTY</span></p>
                                            </button>
                                        </div>
                                    </div>

                               </td>
                               <td class="text-center">
                                    <button type="button" class="btn p-2 bg-white fs-10 text-black-1 custom-border-success-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                        <p class="project-semi-title-3 ">978,000 <span class="fs-10 text-black-1">BDT</span></p>
                                    </button>
                               </td>
                               <td class="text-center">
                                    <button type="button" class="btn p-2 bg-white fs-10 text-black-1 custom-border-success-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                        <p class="project-semi-title-3 ">0.00 <span class="fs-10 text-black-1">BDT</span></p>
                                    </button>
                               </td>
                               <td>
                                    <div class="text-center">
                                        <div class="form-group">
                                            <select class="form-select">
                                                <option value="">Pending</option>
                                                <option value="">Confirmed</option>
                                                <option value="">Shipped</option>
                                                <option value="">Delivered</option>
                                                <option value="">Cancled</option>
                                                <option value="">Returned</option>
                                            </select>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-button-action">

                                        <button type="button" class="btn btn-link btn-secondary btn-lg" title="Details">
                                            <i class='bx bxs-show'></i>
                                        </button>
                                        <button type="button" class="btn btn-link btn-info btn-lg" title="Track">
                                            <i class='bx bx-map-alt' ></i>
                                        </button>
                                        <button type="button" class="btn btn-link btn-secondary btn-lg" title="Invoice">
                                            <i class='bx bx-receipt'></i>
                                        </button>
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
    </div>`
</div>
@endsection
