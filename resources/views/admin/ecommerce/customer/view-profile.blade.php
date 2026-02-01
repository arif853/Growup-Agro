@extends('layouts.admin')
@section('title', 'Customer Profile')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden m-4">
                    <!-- Header with background image -->
                    <div class="position-relative"
                        style="height: 250px; background: url('{{ asset('frontend') }}/assets/images/width-bg-1.jpg') center center / cover no-repeat;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

                        <div class="position-absolute bottom-0 start-0 d-flex align-items-center gap-3 p-4 z-2">
                            <div class="position-relative">
                                <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/profiles/avatar-24.jpg"
                                    class="rounded-circle border border-4 border-white shadow"
                                    style="width: 120px; height: 120px; object-fit: cover;" alt="Profile Picture">
                                <span class="position-absolute bottom-0 end-0 bg-success rounded-circle p-1 border border-2 border-white">
                                    <i class="bx bx-check text-white fs-12"></i>
                                </span>
                            </div>
                            <div class="text-white position-relative d-inline-block">
                                <h3 class="fw-bold mb-1">Amit Roy
                                    <span>
                                        <a href="#" class="text-white" data-bs-toggle="tooltip" title="Edit Profile">
                                            <i class='bx bx-edit fs-18'></i>
                                        </a>
                                    </span>
                                </h3>
                                <p class="mb-2">Joined: January 15, 2023</p>
                                <span class="badge bg-white text-success fw-semibold px-3 py-2 rounded-pill">
                                    Customer ID: #CST-3841
                                </span>
                            </div>
                        </div>
                        <div class="position-absolute top-0 end-0 p-3 z-2">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle" type="button" id="profileActions" data-bs-toggle="dropdown">
                                    <i class="bx bx-cog"></i> Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="#"><i class="bx bx-edit me-2"></i>Edit Profile</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="bx bx-envelope me-2"></i>Send Message</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="bx bx-trash me-2"></i>Deactivate Account</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="card-body px-md-5 py-4">
                <div class="row g-4 d-flex align-items-stretch">
                    <!-- Customer Details -->
                    <div class="col-md-4 d-flex flex-column">
                        <!-- Personal Information -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0 fw-bold fs-14">
                                        <i class="bx bx-truck me-2"></i>Personal Information
                                    </h6>
                                    <button class="btn btn-primary btn-link btn-md " title="Edit"><i class="bx bxs-edit bx-tada"></i> </button>
                                </div>
                            </div>
                            <div class="card-body small">
                                <div class="mb-3 d-flex justify-content-between align-items-center">
                                    <label class="fw-semibold text-dark small fs-12 mb-0">
                                        <i class="bx bx-envelope me-1 text-muted"></i>Email:
                                    </label>
                                    <p class="text-muted small mb-0">amit.roy@example.com</p>
                                </div>

                                <div class="mb-3 d-flex justify-content-between align-items-center">
                                    <label class="fw-semibold text-dark small fs-12 mb-0">
                                        <i class="bx bx-phone me-1 text-muted"></i>Phone:
                                    </label>
                                    <p class="text-muted small mb-0">+880 1712 345678</p>
                                </div>

                                <div class="mb-3 d-flex justify-content-between align-items-center">
                                    <label class="fw-semibold text-dark small fs-12 mb-0">
                                        <i class="bx bx-calendar me-1 text-muted"></i>Date of Birth:
                                    </label>
                                    <p class="text-muted small mb-0">June 15, 1990</p>
                                </div>

                                <div class="mb-3 d-flex justify-content-between align-items-center">
                                    <label class="fw-semibold text-dark small fs-12 mb-0">
                                        <i class="bx bx-user-pin me-1 text-muted"></i>Gender:
                                    </label>
                                    <p class="text-muted small mb-0">Male</p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <label class="fw-semibold text-dark small fs-12 mb-0">
                                        <i class="bx bx-shield-alt me-1 text-muted"></i>Account Status:
                                    </label>
                                    <span class="badge bg-success">Active</span>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Address -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0 fw-bold fs-14">
                                        <i class="bx bx-credit-card me-2"></i>Billing Address
                                    </h6>
                                    <button class="btn btn-primary btn-link btn-md " title="Edit"><i class="bx bxs-edit bx-tada"></i> </button>
                                </div>

                            </div>
                            <div class="card-body small d-flex justify-content-between">
                                <div>
                                    <div class="mb-3">
                                        <label class="fw-semibold text-dark small fs-12 mb-1">Full Name:</label>
                                        <p class="text-muted small mb-0">Amit Roy</p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-semibold text-dark small fs-12 mb-1">Address:</label>
                                        <p class="text-muted small mb-0">123/A, Road No. 5</p>
                                        <p class="text-muted small mb-0">Mirpur DOHS</p>
                                        <p class="text-muted small mb-0">Dhaka 1216, Bangladesh</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-semibold text-dark small fs-12 mb-1">Postal Code:</label>
                                        <p class="text-muted small mb-0">1216</p>
                                    </div>
                                </div>
                                <div>
                                    <div class="mb-3">
                                        <label class="fw-semibold text-dark small fs-12 mb-1">Division:</label>
                                        <p class="text-muted small mb-0">Dhaka</p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-semibold text-dark small fs-12 mb-1">District:</label>
                                        <p class="text-muted small mb-0">Dhaka</p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-semibold text-dark small fs-12 mb-1">Upazila:</label>
                                        <p class="text-muted small mb-0">Mirpur</p>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0 fw-bold fs-14">
                                        <i class="bx bx-truck me-2"></i>Shipping Address
                                    </h6>
                                    <button class="btn btn-primary btn-link btn-md " title="Edit"><i class="bx bxs-edit bx-tada"></i> </button>
                                </div>
                            </div>
                            <div class="card-body small">
                                <div class="mb-3">
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" id="sameAsBilling" checked>
                                        <label class="form-check-label small" for="sameAsBilling">Same as billing address</label>
                                    </div>
                                </div>

                                <div id="shippingAddressDetails" class="d-none d-flex justify-content-between">
                                    <div>
                                        <div class="mb-3">
                                            <label class="fw-semibold text-dark small fs-12 mb-1">Full Name:</label>
                                            <p class="text-muted small mb-0">Amit Roy</p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="fw-semibold text-dark small fs-12 mb-1">Address:</label>
                                            <p class="text-muted small mb-0">456/B, Road No. 8</p>
                                            <p class="text-muted small mb-0">Banani</p>
                                            <p class="text-muted small mb-0">Dhaka 1213, Bangladesh</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-semibold text-dark small fs-12 mb-1">Postal Code:</label>
                                            <p class="text-muted small mb-0">1216</p>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="mb-3">
                                            <label class="fw-semibold text-dark small fs-12 mb-1">Division:</label>
                                            <p class="text-muted small mb-0">Dhaka</p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="fw-semibold text-dark small fs-12 mb-1">District:</label>
                                            <p class="text-muted small mb-0">Dhaka</p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="fw-semibold text-dark small fs-12 mb-1">Upazila:</label>
                                            <p class="text-muted small mb-0">Banani</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order History -->
                    <div class="col-md-8 d-flex flex-column">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-bold fs-14">
                                    <i class="bx bx-shopping-bag me-2"></i>Order History
                                </h6>
                            </div>
                            <div class="card-body">
                                <!-- Tabs -->
                                <ul class="nav nav-tabs border-0 mb-3" id="orderTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active small px-3" id="all-orders-tab" data-bs-toggle="tab"
                                            data-bs-target="#all-orders" type="button" role="tab">
                                            <i class="bx bx-list-ul me-1"></i>All Orders (5)
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link small px-3" id="pending-tab" data-bs-toggle="tab"
                                            data-bs-target="#pending" type="button" role="tab">
                                            <i class="bx bx-time me-1"></i>Pending (2)
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link small px-3" id="processing-tab" data-bs-toggle="tab"
                                            data-bs-target="#processing" type="button" role="tab">
                                            <i class="bx bx-refresh me-1"></i>Processing (1)
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link small px-3" id="delivered-tab" data-bs-toggle="tab"
                                            data-bs-target="#delivered" type="button" role="tab">
                                            <i class="bx bx-check-circle me-1"></i>Delivered (2)
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link small px-3" id="cancelled-tab" data-bs-toggle="tab"
                                            data-bs-target="#cancelled" type="button" role="tab">
                                            <i class="bx bx-x-circle me-1"></i>Cancelled (0)
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="orderTabsContent">
                                    <!-- All Orders Tab -->
                                    <div class="tab-pane fade show active" id="all-orders" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover align-middle small">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Order ID</th>
                                                        <th>Date</th>
                                                        <th>Items</th>
                                                        <th>Total</th>
                                                        <th>Payment</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>#ORD-85425</td>
                                                        <td>May 15, 2023</td>
                                                        <td>
                                                            <a href="#" class="d-flex align-items-center">
                                                                <img src="{{ asset('admin/assets/img/products/img-7.png') }}" class="rounded me-2" width="30" height="30">
                                                                <span>Fruits Package (x2)</span>
                                                            </a>
                                                        </td>
                                                        <td>৳1,200.00</td>
                                                        <td><span class="badge bg-success">Paid</span></td>
                                                        <td><span class="badge bg-info">Pending</span></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-show"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>#ORD-82145</td>
                                                        <td>May 10, 2023</td>
                                                        <td>
                                                            <a href="#" class="d-flex align-items-center">
                                                                <img src="{{ asset('admin/assets/img/products/img-6.png') }}" class="rounded me-2" width="30" height="30">
                                                                <span>Vegetables (x5)</span>
                                                            </a>
                                                        </td>
                                                        <td>৳850.00</td>
                                                        <td><span class="badge bg-success">Paid</span></td>
                                                        <td><span class="badge bg-success">Delivered</span></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-show"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>#ORD-79832</td>
                                                        <td>May 5, 2023</td>
                                                        <td>
                                                            <a href="#" class="d-flex align-items-center">
                                                                <img src="{{ asset('admin/assets/img/products/img-5.png') }}" class="rounded me-2" width="30" height="30">
                                                                <span>Groceries (x8)</span>
                                                            </a>
                                                        </td>
                                                        <td>৳2,450.00</td>
                                                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                                                        <td><span class="badge bg-secondary">Processing</span></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-show"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <nav aria-label="Page navigation">
                                            <ul class="pagination pagination-sm justify-content-end">
                                                <li class="page-item disabled">
                                                    <a class="page-link" href="#" tabindex="-1">Previous</a>
                                                </li>
                                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                <li class="page-item">
                                                    <a class="page-link" href="#">Next</a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>

                                    <!-- Pending Orders Tab -->
                                    <div class="tab-pane fade" id="pending" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover align-middle small">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Order ID</th>
                                                        <th>Date</th>
                                                        <th>Items</th>
                                                        <th>Total</th>
                                                        <th>Payment</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>#ORD-85425</td>
                                                        <td>May 15, 2023</td>
                                                        <td>
                                                            <a href="#" class="d-flex align-items-center">
                                                                <img src="{{ asset('admin/assets/img/products/img-7.png') }}" class="rounded me-2" width="30" height="30">
                                                                <span>Fruits Package (x2)</span>
                                                            </a>
                                                        </td>
                                                        <td>৳1,200.00</td>
                                                        <td><span class="badge bg-success">Paid</span></td>
                                                        <td><span class="badge bg-info">Pending</span></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-show"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>#ORD-80123</td>
                                                        <td>May 12, 2023</td>
                                                        <td>
                                                            <a href="#" class="d-flex align-items-center">
                                                                <img src="{{ asset('admin/assets/img/products/img-7.png') }}" class="rounded me-2" width="30" height="30">
                                                                <span>Dairy Products (x3)</span>
                                                            </a>
                                                        </td>
                                                        <td>৳750.00</td>
                                                        <td><span class="badge bg-success">Paid</span></td>
                                                        <td><span class="badge bg-info">Pending</span></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-show"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Processing Orders Tab -->
                                    <div class="tab-pane fade" id="processing" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover align-middle small">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Order ID</th>
                                                        <th>Date</th>
                                                        <th>Items</th>
                                                        <th>Total</th>
                                                        <th>Payment</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>#ORD-79832</td>
                                                        <td>May 5, 2023</td>
                                                        <td>
                                                            <a href="#" class="d-flex align-items-center">
                                                                <img src="{{ asset('admin/assets/img/products/img-7.png') }}" class="rounded me-2" width="30" height="30">
                                                                <span>Groceries (x8)</span>
                                                            </a>
                                                        </td>
                                                        <td>৳2,450.00</td>
                                                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                                                        <td><span class="badge bg-secondary">Processing</span></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-show"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Delivered Orders Tab -->
                                    <div class="tab-pane fade" id="delivered" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover align-middle small">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Order ID</th>
                                                        <th>Date</th>
                                                        <th>Items</th>
                                                        <th>Total</th>
                                                        <th>Payment</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>#ORD-82145</td>
                                                        <td>May 10, 2023</td>
                                                        <td>
                                                            <a href="#" class="d-flex align-items-center">
                                                                <img src="{{ asset('admin/assets/img/products/img-7.png') }}" class="rounded me-2" width="30" height="30">
                                                                <span>Vegetables (x5)</span>
                                                            </a>
                                                        </td>
                                                        <td>৳850.00</td>
                                                        <td><span class="badge bg-success">Paid</span></td>
                                                        <td><span class="badge bg-success">Delivered</span></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-show"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>#ORD-77654</td>
                                                        <td>April 28, 2023</td>
                                                        <td>
                                                            <a href="#" class="d-flex align-items-center">
                                                                <img src="{{ asset('admin/assets/img/products/img-7.png') }}" class="rounded me-2" width="30" height="30">
                                                                <span>Beverages (x4)</span>
                                                            </a>
                                                        </td>
                                                        <td>৳1,100.00</td>
                                                        <td><span class="badge bg-success">Paid</span></td>
                                                        <td><span class="badge bg-success">Delivered</span></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-show"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Cancelled Orders Tab -->
                                    <div class="tab-pane fade" id="cancelled" role="tabpanel">
                                        <div class="alert alert-info mb-0">
                                            <i class="bx bx-info-circle me-2"></i> No cancelled orders found.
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
</div>

@push('scripts')
<script>
    // Toggle shipping address visibility
    document.getElementById('sameAsBilling').addEventListener('change', function() {
        const shippingDetails = document.getElementById('shippingAddressDetails');
        if (this.checked) {
            shippingDetails.classList.add('d-none');
        } else {
            shippingDetails.classList.remove('d-none');
        }
    });

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
@endsection
