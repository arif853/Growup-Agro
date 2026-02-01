@extends('layouts.admin')
@section('title','Order Details')
@push('styles')
    <style>
    .stepper {
        position: relative;
        padding-left: 45px;
    }
    .stepper-item {
        position: relative;
        padding-bottom: 20px;
    }
    .stepper-item:last-child {
        padding-bottom: 0;
    }
    .stepper-item.completed .stepper-icon {
        background-color: #0ab39c;
        color: white;
    }
    .stepper-item.active{
        padding-bottom: 0px;
        border-radius: 5px;
    }
    .stepper-item.active .stepper-icon {
        background-color: #405189;
        color: white;
    }
    .stepper-icon {
        position: absolute;
        left: -45px;
        top: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f3f6f9;
        color: #878a99;
    }
    .stepper-content {
        padding-left: 15px;
    }
    .stepper-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: -29px;
        top: 32px;
        height: calc(100% - 32px);
        width: 2px;
        background-color: #f3f6f9;
    }
    .stepper-item.completed:not(:last-child)::after {
        background-color: #0ab39c;
    }
</style>
@endpush
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-xl-9">
                <div class="card">
                    <div class="card-header bg-light">
                        <div class="d-flex align-items-center">
                            <h5 class="card-title flex-grow-1 mb-0">Order #83200</h5>
                            <div class="flex-shrink-0">
                                <a href="#" class="btn btn-success btn-sm"><i class="ri-download-2-fill align-middle me-1"></i> Invoice</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width:50%;">Product Details</th>
                                        <th style="width:20%;">Price</th>
                                        <th style="width:10%;">Qty</th>
                                        <th style="width:20%;" class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <img src="{{ asset('admin') }}/assets/img/products/img-8.png" alt="" class="avatar-md rounded">
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1"><a href="#" class="text-reset">Sweatshirt for Men (Pink)</a></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>3000.00</td>
                                        <td>05</td>
                                        
                                        <td class="text-end fw-bold">15000.00</td>
                                    </tr>
                                    
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <img src="{{ asset('admin') }}/assets/img/products/img-3.png" alt="" class="avatar-md rounded">
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1"><a href="#" class="text-reset">350 ml Glass Container</a></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>1000.00</td>
                                        <td>02</td>
                                        
                                        <td class="text-end fw-bold">2000.00</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td colspan="2"></td>
                                        <td colspan="3" class="p-0">
                                            <div class="p-3 bg-light rounded">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Sub Total:</span>
                                                    <span class="fw-bold">17000.00</span>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Shipping Charge:</span>
                                                    <span class="fw-bold">100.00</span>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between mt-3 pt-2 border-top">
                                                    <h6 class="mb-0">Total</h6>
                                                    <h6 class="mb-0">17100.00</h6>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <div class="d-sm-flex align-items-center">
                            <h5 class="card-title flex-grow-1 mb-0">Order Status</h5>
                            <div class="flex-shrink-0 mt-2 mt-sm-0">
                                <a href="javascript:void(0);" class="btn btn-outline-primary btn-sm"><i class="ri-map-pin-line align-middle me-1"></i> Change Address</a>
                                <a href="javascript:void(0);" class="btn btn-outline-danger btn-sm ms-2"><i class="mdi mdi-archive-remove-outline align-middle me-1"></i> Cancel Order</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="stepper">
                            <div class="stepper-item completed">
                                <div class="stepper-icon">
                                    <i class='bx bx-shopping-bag'></i>
                                </div>
                                <div class="stepper-content">
                                    <h6 class="mb-1">Order Placed</h6>
                                    <p class="text-muted mb-2">Wed, 15 Dec 2021 - 05:34PM</p>
                                    <p class="text-muted">Seller has processed your order. Thu, 16 Dec 2021 - 5:48AM</p>
                                </div>
                            </div>
                            <div class="stepper-item completed">
                                <div class="stepper-icon">
                                    <i class='bx bx-gift' ></i>
                                </div>
                                <div class="stepper-content">
                                    <h6 class="mb-1">Packed</h6>
                                    <p class="text-muted mb-2">Thu, 16 Dec 2021</p>
                                    <p class="text-muted">Your Item has been picked up by courier partner. Fri, 17 Dec 2021 - 9:45AM</p>
                                </div>
                            </div>
                            <div class="stepper-item active">
                                <div class="stepper-icon">
                                    <i class='bx bxs-truck'></i>
                                </div>
                                <div class="stepper-content">
                                    <h6 class="mb-1">Shipping</h6>
                                    <p class="text-muted mb-1">Thu, 16 Dec 2021</p>
                                    <p class="text-muted mb-1">SteadFast Courier - MFDS1400457854</p>
                                    <p class="text-muted">Your item has been shipped. Sat, 18 Dec 2021 - 4.54PM</p>
                                </div>
                            </div>
                            <div class="stepper-item">
                                <div class="stepper-icon">
                                    <i class='bx bx-cycling' ></i>
                                </div>
                                <div class="stepper-content">
                                    <h6 class="mb-1">Out For Delivery</h6>
                                </div>
                            </div>
                            <div class="stepper-item">
                                <div class="stepper-icon">
                                    <i class='bx bx-package' ></i>
                                </div>
                                <div class="stepper-content">
                                    <h6 class="mb-1">Delivered</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3">
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <div class="d-flex">
                            <h5 class="card-title flex-grow-1 mb-0"><i class="mdi mdi-truck-fast-outline align-middle me-1 text-muted"></i> Logistics</h5>
                            <div class="flex-shrink-0">
                                <a href="#" class="btn btn-info btn-sm"><i class="ri-download-2-fill align-middle me-1"></i> Track Order</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <lord-icon src="https://cdn.lordicon.com/uetqnvvg.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:80px;height:80px"></lord-icon>
                        <h5 class="mt-3 mb-1">SteadFast Courier</h5>
                        <p class="text-muted mb-1">ID: MFDS1400457854</p>
                        <p class="text-muted">Payment Mode: COD</p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <div class="d-flex">
                            <h5 class="card-title flex-grow-1 mb-0">Customer Details</h5>
                            <div class="flex-shrink-0">
                                <a href="#" class="btn btn-warning btn-sm"><i class="ri-download-2-fill align-middle me-1"></i> View Profile</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <img src="{{ asset('admin') }}/assets/img/avatar-3.jpg" alt="" class="avatar-md rounded">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Masud Ahmed</h6>
                                <p class="text-muted mb-0">#C2154</p>
                            </div>
                        </div>
                        <div class="mb-1"><i class="ri-mail-line me-2 align-middle text-muted"></i>masudzone@gmail.com</div>
                        <div><i class="ri-phone-line me-2 align-middle text-muted"></i>+8801500000000</div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0"><i class="ri-map-pin-line align-middle me-1 text-muted"></i> Billing Address</h5>
                    </div>
                    <div class="card-body">
                        <address class="mb-0">
                            <strong>Masud Ahmed</strong><br>
                            +8801500000000<br>
                            522/B, North Shahjahanpur<br>
                            Dhaka-1217
                        </address>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0"><i class="ri-map-pin-line align-middle me-1 text-muted"></i> Shipping Address</h5>
                    </div>
                    <div class="card-body">
                        <address class="mb-0">
                            <strong>Masud Ahmed</strong><br>
                            +8801500000000<br>
                            522/B, North Shahjahanpur<br>
                            Dhaka-1217
                        </address>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
@endpush