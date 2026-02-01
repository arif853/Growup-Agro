@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<div class="container">
    <div class="page-inner ms-lg-0">
        <div class="row mt-4">
            <!-- Customer Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-user-circle bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Customer</h5>
                                            <p class="expense-title-2">256</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="{{ asset('admin') }}/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>

            <!-- Category Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-list-ul bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Category</h5>
                                            <p class="expense-title-2">20</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="{{ asset('admin') }}/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>

            <!-- Product Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-package bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Product</h5>
                                            <p class="expense-title-2">40</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="{{ asset('admin') }}/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>

            <!-- Purchase Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-money bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Sales</h5>
                                            <p class="expense-title-2">2900000.00</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="{{ asset('admin') }}/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-money bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Purchase</h5>
                                            <p class="expense-title-2">2900000.00</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="{{ asset('admin') }}/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-money bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Due</h5>
                                            <p class="expense-title-2">90000.00</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="{{ asset('admin') }}/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-money bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Profit</h5>
                                            <p class="expense-title-2">170000.00</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="{{ asset('admin') }}/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-money bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Loss</h5>
                                            <p class="expense-title-2">7800.00</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="{{ asset('admin') }}/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row">
            <!-- Sales Summary Chart -->
            <div class="col-xl-6">
                <div class="card flex-fill h-100 mb-0">
                    <div class="card-header pb-2 pt-2">
                        <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                            <h5 class="project-details-card-header-title fs-16">Sales Summary</h5>
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="btn btn-white border btn-sm d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                    <i class="ti ti-calendar me-1"></i>2025
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                    <li><a href="javascript:void(0);" class="dropdown-item rounded-1">2024</a></li>
                                    <li><a href="javascript:void(0);" class="dropdown-item rounded-1">2023</a></li>
                                    <li><a href="javascript:void(0);" class="dropdown-item rounded-1">2022</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="sales-summary-chart" style="min-height: 300px;"></div>
                        {{-- <div class="row text-center mt-3">
                            <div class="col-4 border-end">
                                <h6 class="text-muted">Total Sales</h6>
                                <h4 class="mb-0">$42,450</h4>
                            </div>
                            <div class="col-4 border-end">
                                <h6 class="text-muted">This Month</h6>
                                <h4 class="mb-0">$8,750</h4>
                            </div>
                            <div class="col-4">
                                <h6 class="text-muted">This Week</h6>
                                <h4 class="mb-0">$2,150</h4>
                            </div>
                        </div> --}}
                        <div class="row g-2 justify-content-center" >
                            <div class="col-md-3 pe-2">
                                <div class="border rounded text-center p-2 pb-1">
                                <p class="expense-title-1 mb-2"><i class="ti ti-point-filled text-primary"></i>Total Sales</p>
                                <h6 class="fw-semibold mb-0">4200000.00</h6>
                                </div>
                            </div>
                            <div class="col-md-3 px-2">
                                <div class="border rounded text-center p-2 pb-1">
                                <p class="expense-title-1 mb-2"><i class="ti ti-point-filled text-primary"></i>This Week</p>
                                <h6 class="fw-semibold mb-0">42000.00</h6>
                                </div>
                            </div>
                            <div class="col-md-3 px-2">
                                <div class="border rounded text-center p-2 pb-1">
                                <p class="expense-title-1 mb-2"><i class="ti ti-point-filled text-primary"></i>This Month</p>
                                <h6 class="fw-semibold mb-0">510000.00</h6>
                                </div>
                            </div>
                            <div class="col-md-3 ps-2">
                                <div class="border rounded text-center p-2 pb-1">
                                <p class="expense-title-1 mb-2"><i class="ti ti-point-filled text-primary"></i>This Year</p>
                                <h6 class="fw-semibold mb-0">7000000.00</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Orders Chart -->
            <div class="col-xl-6">
                <div class="card flex-fill h-100 mb-0">
                    <div class="card-header pb-2 pt-2">
                        <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                            <h5 class="project-details-card-header-title fs-16">Order History</h5>
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="btn btn-white border btn-sm d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                    <i class="ti ti-calendar me-1"></i>2025
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                    <li><a href="javascript:void(0);" class="dropdown-item rounded-1">2024</a></li>
                                    <li><a href="javascript:void(0);" class="dropdown-item rounded-1">2023</a></li>
                                    <li><a href="javascript:void(0);" class="dropdown-item rounded-1">2022</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-xxl-7 col-sm-6">
                                <div class="pe-3 border-end">
                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                        <p class="expense-title-1 mb-0">
                                            <i class="bx bxs-square-rounded fs-10 me-1" style="color: #373d3f;"></i> Total Order
                                        </p>
                                        <span class="text-dark fw-semibold">250</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                        <p class="expense-title-1 mb-0">
                                            <i class="bx bxs-square-rounded fs-10 me-1" style="color: #0c4b5e;"></i> Pending Order
                                        </p>
                                        <span class="text-dark fw-semibold">30</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                        <p class="expense-title-1 mb-0">
                                            <i class="bx bxs-square-rounded fs-10 me-1" style="color: #0d6efd;"></i> Confirmed Order
                                        </p>
                                        <span class="text-dark fw-semibold">50</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                        <p class="expense-title-1 mb-0">
                                            <i class="bx bxs-square-rounded fs-10 me-1" style="color: #fd7e14;"></i> Shipped Order
                                        </p>
                                        <span class="text-dark fw-semibold">40</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                        <p class="expense-title-1 mb-0">
                                            <i class="bx bxs-square-rounded fs-10 me-1" style="color: #03c95a;"></i> Delivered Order
                                        </p>
                                        <span class="text-dark fw-semibold">100</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                        <p class="expense-title-1 mb-0">
                                            <i class="bx bxs-square-rounded fs-10 me-1" style="color: #dc3545;"></i> Canceled Order
                                        </p>
                                        <span class="text-dark fw-semibold">15</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                        <p class="expense-title-1 mb-0">
                                            <i class="bx bxs-square-rounded fs-10 me-1" style="color: #6c757d;"></i> Returned Order
                                        </p>
                                        <span class="text-dark fw-semibold">15</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-5 col-sm-6">
                                <div id="donut-chart-order" style="min-height: 200px;"></div>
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
<!-- Include ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Orders Donut Chart
    if (document.getElementById('donut-chart-order')) {
        var options = {
            series: [30, 50, 40, 100, 15, 15],
            chart: {
                type: 'donut',
                height: 300,
                width: '100%'
            },
            labels: ['Pending', 'Confirmed', 'Shipped', 'Delivered', 'Canceled', 'Returned'],
            colors: ['#0C4B5E', '#0d6efd', '#fd7e14', '#03c95a', '#dc3545', '#6c757d'],
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 200
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }],
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total Orders',
                                color: '#373d3f',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => {
                                        return a + b
                                    }, 0)
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: {
                enabled: false
            },
            legend: {
                show: false
            },
            stroke: {
                width: 1,
                colors: ['#fff']
            }
        };

        var chart = new ApexCharts(document.getElementById("donut-chart-order"), options);
        chart.render();
    }

    // Sales Summary Line Chart
    if (document.getElementById('sales-summary-chart')) {
        var salesOptions = {
            series: [{
                name: "Sales",
                data: [3000, 4200, 5100, 6200, 7500, 8100, 9500, 10500, 11500, 12500, 14500, 16000]
            }],
            chart: {
                height: 300,
                type: 'line',
                zoom: {
                    enabled: false
                },
                toolbar: {
                    show: false
                },
                dropShadow: {
                    enabled: true,
                    color: '#000',
                    top: 18,
                    left: 7,
                    blur: 10,
                    opacity: 0.2
                }
            },
            colors: ['#03c95a'],
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: 3,
            },
            grid: {
                show: true,
                borderColor: '#f1f1f1',
                strokeDashArray: 0,
            },
            markers: {
                size: 5,
                colors: ['#03c95a'],
                strokeColors: '#fff',
                strokeWidth: 2,
                hover: {
                    size: 7,
                }
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                axisBorder: {
                    show: true,
                    color: '#f1f1f1',
                },
                axisTicks: {
                    show: true,
                    color: '#f1f1f1',
                }
            },
            yaxis: {
                labels: {
                    formatter: function(value) {
                        return '$' + value;
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return "$" + val
                    }
                }
            }
        };

        var salesChart = new ApexCharts(document.getElementById("sales-summary-chart"), salesOptions);
        salesChart.render();
    }
});
</script>
@endpush
