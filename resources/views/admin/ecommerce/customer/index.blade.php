@extends('layouts.admin')
@section('title','Customer')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Customer List</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#create-customer"><i class="bx bx-message-square-add bx-tada"></i>Create Customer</a>
                   </div>
                   @include('admin.ecommerce.customer.create-modal')
                   {{-- <div class="row table-search-box pt-3 pb-2">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" placeholder="Customer Name">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" placeholder="Customer Phone">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" placeholder="Customer Email">
                            </div>
                        </div>
                        <div class="col-sm-1">
                                <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                        </div>
                    </div> --}}
                </div>
                <div class="card-body">
                   <div class="table-responsive">
                      <table class="display table table-striped table-hover basic-datatables">
                         <thead>
                            <tr>
                               <th>Sl</th>
                               <th>Customer</th>
                               <th>Total Orders</th>
                               <th>Action</th>
                            </tr>
                         </thead>
                         <tbody>
                            @foreach ($customers as $customer)
                            <tr>
                               <td>{{ $loop->iteration }}</td>
                               <td>
                                    <div class="d-flex align-items-center overflow-hidden w-100">
                                        @if ($customer->image)
                                            <img src="{{ asset('storage/'. $customer->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
                                        @else
                                            <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
                                        @endif
                                        <div class="w-100">
                                        <a href="#" class="text-start">
                                            <p class="expense-title-1 mb-0">{{ $customer->name ?? '' }}</p>
                                        </a>
                                        <div class="d-flex align-items-center justify-content-between">
                                        <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{ $customer->customer_code ?? '' }})</span></p>
                                        <p class="project-semi-title-3 mt-2 mb-0"><i class="bx bxs-map me-1"></i>{{ $customer->address ?? '' }}</p>
                                        </div>

                                        </div>
                                    </div>

                                    <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <a href="tel:{{ $customer->phone ?? '' }}" class="w-50 project-semi-title-3"><i class="bx bx-phone me-1"></i>{{ $customer->phone ?? '' }}</a>
                                        <a href="mailto:{{ $customer->email ?? '' }}" class="w-50 project-semi-title-3"><i class="bx bx-envelope me-1"></i>{{ $customer->email ?? '' }}</a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="border custom-bg-info-2 rounded custom-border-info-2 p-0 ps-2 w-48">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text-start">
                                                    <p class="project-semi-title-3 text-white">Pending</p>
                                                </div>
                                                <button type="button" class="d-flex align-items-center  btn p-0 px-1 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#addRowModal-Wallet-recharge">
                                                    <span class="me-2 project-semi-title-3">0</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 w-48">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text-start">
                                                    <p class="project-semi-title-3 text-white">Confirmed</p>
                                                </div>
                                                <button type="button" class="d-flex align-items-center  btn p-0 px-1 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="addRowModal-Wallet-history">
                                                <span class="me-2 project-semi-title-3">{{ $customer->productOrders->where('order_status', 2)->count() }}</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="border custom-bg-success-2 rounded custom-border-success-2 p-0 ps-2 w-48">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text-start">
                                                    <p class="project-semi-title-3 text-white">Delivered</p>
                                                </div>
                                                <button type="button" class="d-flex align-items-center  btn p-0 px-1 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#addRowModal-Wallet-recharge">
                                                    <span class="me-2 project-semi-title-3">0</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="border custom-bg-warning-1 rounded custom-border-warning-1 p-0 ps-2 w-48">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="text-start">
                                                    <p class="project-semi-title-3 text-white">Canceled</p>
                                                </div>
                                                <button type="button" class="d-flex align-items-center  btn p-0 px-1 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="addRowModal-Wallet-history">
                                                <span class="me-2 project-semi-title-3">0</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="button r" id="button-1">
                                        <input type="checkbox" class="checkbox">
                                        <div class="knobs"></div>
                                        <div class="layer"></div>
                                    </div>
                                    <div class="mt-2 form-button-action align-items-center">
                                        {{-- {{ route('ecommerce.customer.view-profile') }} --}}
                                        <a href="#" class="btn btn-info btn-link btn-md " data-bs-title="Details">
                                        <i class="bx bxs-show bx-tada"></i> </a>
                                        <button class="btn btn-primary btn-link btn-md " data-bs-title="Edit">
                                        <i class="bx bxs-edit bx-tada"></i> </button>
                                        <button class="btn btn-danger btn-link btn-md " data-bs-toggle="tooltip" data-bs-title="Delete">
                                        <i class="bx bx-trash-alt"></i> </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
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
