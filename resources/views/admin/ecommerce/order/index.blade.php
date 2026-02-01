@extends('layouts.admin')
@section('title','Order List')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Order List</h4>
                   </div>
                   {{-- <div class="row table-search-box pt-3 pb-2">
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
                    </div> --}}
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
                               <th class="text-center">Paid</th>
                               <th class="text-center">Status</th>
                               <th>Action</th>
                            </tr>
                         </thead>
                         <tbody>
                            @foreach ($orders as $order)
                            <tr>
                               <td>{{ $loop->iteration }}</td>
                               <td>
                                    <div class="item-list">
                                        <div class="info-user">
                                            <a href="#" class="text-start">
                                                <span class="expense-title-1"><i class='bx bx-receipt '></i> {{ $order->invoice_no ?? '' }}</span>
                                            </a>
                                            <br/>
                                            <span><i class='bx bx-calendar' ></i>{{ $order->order_completed_at ? \Carbon\Carbon::parse($order->order_completed_at)->format('d F Y, h.iA') : '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($order->customer)
                                    <div class="d-flex align-items-center overflow-hidden w-100">
                                        @if($order?->customer?->image)
                                            <img src="{{ asset('storage/'. $order->customer->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
                                        @else
                                            <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
                                        @endif
                                        <div class="w-100">
                                            <a href="#" class="text-start">
                                                <p class="expense-title-1 mb-0">{{ $order->customer->name ?? '' }}</p>
                                            </a>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{ $order->customer->customer_code ?? '' }})</span></p>
                                                <p class="project-semi-title-3 mt-2 mb-0"><i class="bx bxs-map me-1"></i>{{ $order->customer->address ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <a href="tel:{{ $order->customer->phone ?? '' }}" class="w-50 project-semi-title-3"><i class="bx bx-phone me-1"></i>{{ $order->customer->phone ?? '' }}</a>
                                        <a href="mailto:{{ $order->customer->email ?? '' }}" class="w-50 project-semi-title-3"><i class="bx bx-envelope me-1"></i>{{ $order->customer->email ?? '' }}</a>
                                        </div>
                                    </div>
                                    @elseif($order->investor)
                                    <div class="d-flex align-items-center overflow-hidden w-100">
                                        @if($order?->investor?->image)
                                            <img src="{{ asset('storage/'. $order->investor->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
                                        @else
                                            <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
                                        @endif
                                        <div class="w-100">
                                            <a href="#" class="text-start">
                                                <p class="expense-title-1 mb-0">{{ $order->investor->name ?? '' }}</p>
                                            </a>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{ $order->investor->investor_code ?? '' }})</span></p>
                                                <p class="project-semi-title-3 mt-2 mb-0"><i class="bx bxs-map me-1"></i>{{ $order->investor->address ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <a href="tel:{{ $order->investor->phone ?? '' }}" class="w-50 project-semi-title-3"><i class="bx bx-phone me-1"></i>{{ $order->investor->phone ?? '' }}</a>
                                        <a href="mailto:{{ $order->investor->email ?? '' }}" class="w-50 project-semi-title-3"><i class="bx bx-envelope me-1"></i>{{ $order->investor->email ?? '' }}</a>
                                        </div>
                                    </div>
                                    @endif


                                </td>
                               <td>
                                    <div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="text-start">
                                                <p class="project-semi-title-3 text-white">{{ $order->product->product_name ?? '' }}</p>
                                            </div>
                                            <button type="button" class="d-flex align-items-center  btn p-2 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                                <p class="project-semi-title-3 ">1 <span class="fs-10 text-black-1">QTY</span></p>
                                            </button>
                                        </div>
                                    </div>

                               </td>
                               <td class="text-center">
                                    <button type="button" class="btn p-2 bg-white fs-10 text-black-1 custom-border-success-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                        <p class="project-semi-title-3 ">{{ $order->total_payable ?? '' }} <span class="fs-10 text-black-1">BDT</span></p>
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
                                                {{-- <option value="">Pending</option> --}}
                                                <option value="">Confirmed</option>
                                                {{-- <option value="">Shipped</option> --}}
                                                {{-- <option value="">Delivered</option> --}}
                                                {{-- <option value="">Cancled</option> --}}
                                                {{-- <option value="">Returned</option> --}}
                                            </select>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-button-action">
                                        {{-- {{ route('ecommerce.order.order-details') }} --}}
                                        <a href="#" class="btn btn-link btn-secondary btn-lg" title="Details">
                                            <i class='bx bxs-show'></i>
                                        </a>
                                        <button type="button" class="btn btn-link btn-info btn-lg" title="Track">
                                            <i class='bx bx-map-alt' ></i>
                                        </button>
                                        <button type="button" class="btn btn-link btn-secondary btn-lg" title="Invoice">
                                            <i class='bx bx-receipt'></i>
                                        </button>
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
