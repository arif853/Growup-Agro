@extends('layouts.farmer')
@section('title','Farmer Dashboard')
@section('content')
<div class="container">
   <div class="page-inner ms-lg-0">
      <!-- Welcome Wrap -->
      <div class="card mb-0">
         <div class="card-body d-flex align-items-center justify-content-between flex-wrap p-3">
            <div class="d-flex align-items-center">
               <span class="avatar avatar-xl flex-shrink-0">
               <img src="{{ asset('admin') }}/assets/img/profile.jpg" class="rounded-circle" alt="img">
               </span>
               <div class="ms-3">
                  <h3 class="mb-2 project-details-card-header-title">Welcome Back,  <a href="javascript:void(0);" class="edit-icon"><i class="ti ti-edit fs-14"></i></a></h3>
                  <p class="mb-0 expense-title-1">You have <span class="text-primary text-decoration-underline">21</span> Running Projects & <span class="text-primary text-decoration-underline">14</span> Pending Projects</p>
               </div>
            </div>
         </div>
      </div>
      <!-- /Welcome Wrap -->
      <div class="row mt-4">
          <!--Pending-->
        <div class="col-xl-6">
    <div class="card flex-fill">
        <div class="card-header p-0 m-0">
            <ul class="nav nav-tabs tab-style-1 nav-justified d-sm-flex d-block p-0 m-0" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link fw-medium active" data-bs-toggle="tab" data-bs-target="#openings" href="#openings" aria-selected="true" role="tab" tabindex="0">Running Projects</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link fw-medium" data-bs-toggle="tab" data-bs-target="#applicants" href="#applicants" aria-selected="false" role="tab" tabindex="0">Pending Projects</a>
                </li>
            </ul>
        </div>
        <div class="card-body pt-1 px-0">
            <div class="tab-content">
                <!-- Running Projects -->
                <div class="tab-pane fade active show" id="openings" role="tabpanel">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="display table table-striped table-hover" id="running-projects-table">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th class="w-40">Project Name</th>
                                        <th class="text-center w-50">Options</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>01</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                        alt="image" class="img-fluid img-thumbnail p-0"
                                                        width="75">
                                                <div class="d-grid ms-1">
                                                    <a href="#"><p class="expense-title-1 mb-0">New project</p></a>
                                                    <p class="pt-1 fs-12 m-0"><b>Category:</b> <span class="text-dark">()</span></p>
                                                    <p class="fs-12 m-0"><b>Project ID:</b> <span class="text-dark">()</span></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="border custom-bg-primary-1 rounded p-0 ps-2 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <p class="project-semi-title-3 text-white">Project Description</p>
                                                    <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                                        <i class="bx bxs-detail bx-flashing text-primary fs-25"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Video</p>
                                                        <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-video">
                                                            <i class="bx bxs-videos bx-tada text-purple fs-23"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="border custom-bg-warning-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Farmer ROI</p>
                                                        <button type="button" class="btn p-0 px-1 bg-white">
                                                            <i class="bx bx-trending-up text-warning-1 fs-23"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>01</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                        alt="image" class="img-fluid img-thumbnail p-0"
                                                        width="75">
                                                <div class="d-grid ms-1">
                                                    <a href="#"><p class="expense-title-1 mb-0">New project</p></a>
                                                    <p class="pt-1 fs-12 m-0"><b>Category:</b> <span class="text-dark">()</span></p>
                                                    <p class="fs-12 m-0"><b>Project ID:</b> <span class="text-dark">()</span></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="border custom-bg-primary-1 rounded p-0 ps-2 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <p class="project-semi-title-3 text-white">Project Description</p>
                                                    <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                                        <i class="bx bxs-detail bx-flashing text-primary fs-25"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Video</p>
                                                        <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-video">
                                                            <i class="bx bxs-videos bx-tada text-purple fs-23"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="border custom-bg-warning-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Farmer ROI</p>
                                                        <button type="button" class="btn p-0 px-1 bg-white">
                                                            <i class="bx bx-trending-up text-warning-1 fs-23"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>01</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                        alt="image" class="img-fluid img-thumbnail p-0"
                                                        width="75">
                                                <div class="d-grid ms-1">
                                                    <a href="#"><p class="expense-title-1 mb-0">New project</p></a>
                                                    <p class="pt-1 fs-12 m-0"><b>Category:</b> <span class="text-dark">()</span></p>
                                                    <p class="fs-12 m-0"><b>Project ID:</b> <span class="text-dark">()</span></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="border custom-bg-primary-1 rounded p-0 ps-2 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <p class="project-semi-title-3 text-white">Project Description</p>
                                                    <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                                        <i class="bx bxs-detail bx-flashing text-primary fs-25"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Video</p>
                                                        <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-video">
                                                            <i class="bx bxs-videos bx-tada text-purple fs-23"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="border custom-bg-warning-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Farmer ROI</p>
                                                        <button type="button" class="btn p-0 px-1 bg-white">
                                                            <i class="bx bx-trending-up text-warning-1 fs-23"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pending Projects -->
                <div class="tab-pane fade" id="applicants" role="tabpanel">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="display table table-striped table-hover" id="pending-projects-table">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th class="w-40">Project Name</th>
                                        <th class="text-center w-50">Options</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>03</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                        alt="image" class="img-fluid img-thumbnail p-0"
                                                        width="75">
                                                <div class="d-grid ms-1">
                                                    <a href="#"><p class="expense-title-1 mb-0">New project</p></a>
                                                    <p class="pt-1 fs-12 m-0"><b>Category:</b> <span class="text-dark">()</span></p>
                                                    <p class="fs-12 m-0"><b>Project ID:</b> <span class="text-dark">()</span></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="border custom-bg-primary-1 rounded p-0 ps-2 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <p class="project-semi-title-3 text-white">Project Description</p>
                                                    <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                                                        <i class="bx bxs-detail bx-flashing text-primary fs-25"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Video</p>
                                                        <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-video">
                                                            <i class="bx bxs-videos bx-tada text-purple fs-23"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="border custom-bg-warning-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Farmer ROI</p>
                                                        <button type="button" class="btn p-0 px-1 bg-white">
                                                            <i class="bx bx-trending-up text-warning-1 fs-23"></i>
                                                        </button>
                                                    </div>
                                                </div>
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

         <!--Pending-->
         <!--Client Info-->
         <div class="col-xl-3">
            <div class="card flex-fill h-100 mb-0">
               <div class="card-header pb-2 pt-2">
                  <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                     <h5 class="project-details-card-header-title">GrowUP Projects</h5>
                     <div class="dropdown">
                        <a href="javascript:void(0);" class="btn btn-white border btn-sm d-inline-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="ti ti-calendar me-1"></i>2024
                        </a>
                        <ul class="dropdown-menu  dropdown-menu-end p-3">
                           <li>
                              <a href="javascript:void(0);" class="dropdown-item rounded-1">2024</a>
                           </li>
                           <li>
                              <a href="javascript:void(0);" class="dropdown-item rounded-1">2023</a>
                           </li>
                           <li>
                              <a href="javascript:void(0);" class="dropdown-item rounded-1">2022</a>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
               <div class="card-body">
                  <div id="project-donut"></div>
                  <div>
                     <div class="mb-3 d-flex align-items-center justify-content-between">
                        <p class="expense-title-1 mb-0">
                           <i class="bx bxs-square-rounded fs-10 text-dark me-2"></i>Total Project
                        </p>
                        <span class="expense-title-1 mb-0">50</span>
                     </div>
                     <div class="mb-3 d-flex align-items-center justify-content-between">
                        <p class="expense-title-1 mb-0">
                           <i class="bx bxs-square-rounded fs-10 text-dark me-2"></i>Running Project
                        </p>
                        <span class="expense-title-1 mb-0">37</span>
                     </div>
                     <div class="mb-3 d-flex align-items-center justify-content-between">
                        <p class="expense-title-1 mb-0">
                           <i class="bx bxs-square-rounded fs-10 text-dark me-2"></i>Completed Project
                        </p>
                        <span class="expense-title-1 mb-0">17</span>
                     </div>
                     <div class="mb-0 d-flex align-items-center justify-content-between">
                        <p class="expense-title-1 mb-0">
                           <i class="bx bxs-square-rounded fs-10 text-dark me-2"></i>Pending Project
                        </p>
                        <span class="expense-title-1 mb-0">6</span>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!--Client Info-->
         <!--Login Info-->
         <div class="col-xl-3">
            <div class="card flex-fill h-100 mb-0">
               <div class="card-header pb-2 pt-2">
                  <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                     <h5 class="project-details-card-header-title">Login Activities</h5>
                     <div class="dropdown">
                        <a href="javascript:void(0);" class="btn btn-white border btn-sm d-inline-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="ti ti-calendar me-1"></i>Today
                        </a>
                        <ul class="dropdown-menu  dropdown-menu-end p-3">
                           <li>
                              <a href="javascript:void(0);" class="dropdown-item rounded-1">Today</a>
                           </li>
                           <li>
                              <a href="javascript:void(0);" class="dropdown-item rounded-1">This Weak</a>
                           </li>
                           <li>
                              <a href="javascript:void(0);" class="dropdown-item rounded-1">This Month</a>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
               <div class="card-body schedule-timeline">
                  <div class="d-flex align-items-start">
                     <div class="align-items-center active-time">
                        <span>09:25 AM</span>
                     </div>
                     <span class="point-devider-1"><i class='bx bxs-square-rounded text-primary fs-13' ></i></span>
                     <div class="flex-fill ps-3 timeline-flow">
                        <div class="mt-3">
                           <p class="fw-semibold mb-0">192.168.68.205</p>
                           <span>12 March 2025</span>
                        </div>
                     </div>
                  </div>
                  <div class="d-flex align-items-start">
                     <div class="align-items-center active-time">
                        <span>09:20 AM</span>
                     </div>
                     <span class="point-devider-1"><i class='bx bxs-square-rounded text-warning fs-13' ></i></span>
                     <div class="flex-fill ps-3 timeline-flow">
                        <div class="mt-3">
                           <p class="fw-semibold mb-0">192.168.68.205</p>
                           <span>12 March 2025</span>
                        </div>
                     </div>
                  </div>
                  <div class="d-flex align-items-start">
                     <div class="align-items-center active-time">
                        <span>09:18 AM</span>
                     </div>
                     <span class="point-devider-1"><i class='bx bxs-square-rounded text-success fs-13' ></i></span>
                     <div class="flex-fill ps-3 timeline-flow">
                        <div class="mt-3">
                           <p class="fw-semibold mb-0">192.168.68.205</p>
                           <span>12 March 2025</span>
                        </div>
                     </div>
                  </div>
                  <div class="d-flex align-items-start">
                     <div class="align-items-center active-time">
                        <span>09:10 AM</span>
                     </div>
                     <span class="point-devider-1"><i class='bx bxs-square-rounded text-danger fs-13' ></i></span>
                     <div class="flex-fill ps-3 timeline-flow">
                        <div class="mt-3">
                           <p class="fw-semibold mb-0">192.168.68.205</p>
                           <span>12 March 2025</span>
                        </div>
                     </div>
                  </div>
                  <div class="d-flex align-items-start">
                     <div class="align-items-center active-time">
                        <span>09:10 AM</span>
                     </div>
                     <span class="point-devider-1"><i class='bx bxs-square-rounded text-danger fs-13' ></i></span>
                     <div class="flex-fill ps-3 timeline-flow">
                        <div class="mt-3">
                           <p class="fw-semibold mb-0">192.168.68.205</p>
                           <span>12 March 2025</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!--Login Info-->
      </div>

   </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        if ($('#project-donut').length > 0) {
            var options = {
                series: [25, 30, 10, 35], // Percentages for each section
                chart: {
                    type: 'donut',
                    height: 185,
                },
                labels: ['Running', 'Total', 'Complete', ' Pending'], // Labels for the data
                colors: ['#FFC107', '#0C4B5E', '#AB47BC', '#FD3995'], // Colors from the image
                plotOptions: {
                    pie: {
                        donut: {
                            size: '60%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total ',
                                    formatter: function (w) {
                                        return '40%';
                                    }
                                }
                            }
                        }
                    }
                },
                stroke: {
                    lineCap: 'round',
                    show: true,
                    width: 0, // Space between donut sections
                    colors: ['#fff']
                },
                legend: {
                    show: false,
                },
                dataLabels: {
                    enabled: false
                }
            };

            var chart = new ApexCharts(document.querySelector("#project-donut"), options);
            chart.render();
        }
    });
</script>
@endpush
