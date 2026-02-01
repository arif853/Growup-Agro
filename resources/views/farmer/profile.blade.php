@extends('layouts.farmer')
@section('title','Profile')
@section('content')

<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-lg-12">

                <!-- Header with background image -->
                <div class="position-relative rounded-4"
                    style="height: 250px; background: url('{{ asset('frontend') }}/assets/images/width-bg-1.jpg') center center / cover no-repeat;">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
                    <div class="position-absolute bottom-0 end-0 p-3 pb-4 z-2">
                        <a href="#" class="btn btn-light text-success fw-semibold px-3 py-2 rounded-pill shadow-sm">
                            <i class="bi bi-pencil-square me-1"></i>Edit Profile
                        </a>
                    </div>
                    <div class="position-absolute bottom-0 start-0 d-flex align-items-center gap-3 p-4 z-2">
                        <img src="/admin/assets/img/profile.jpg"
                            class="rounded-circle border border-4 border-white shadow"
                            style="width: 120px; height: 120px; object-fit: cover;" alt="Profile Picture">
                        <div class="text-white">
                            <h3 class="fw-bold mb-1">John Doe</h3>
                            <span class="badge bg-white text-success fw-semibold px-3 py-2 rounded-pill">Farmer ID:
                                3841</span>
                        </div>
                    </div>
                </div>

                <!-- Profile Info -->
                <div class="card-body px-md-5 py-4">
                    <div class="row">
                        <!-- Left Column - All Detailed Info -->
                        <div class="col-md-8">
                            <h5 class="text-secondary fw-bold mb-4">
                                <i class="bi bi-person-lines-fill me-1 text-success"></i>Farmer Information
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="fw-semibold text-dark">
                                        <i class='bx bx-phone me-1 text-success'></i>Contact Number:
                                    </label>
                                    <p class="text-muted mb-0">+880123456789</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold text-dark">
                                        <i class='bx bx-envelope me-1 text-success'></i>Email:
                                    </label>
                                    <p class="text-muted mb-0">john@example.com</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold text-dark">
                                        <i class='bx bx-home me-1 text-success'></i>Address:
                                    </label>
                                    <p class="text-muted mb-0">123 Village Street</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold text-dark">
                                        <i class='bx bx-map me-1 text-success'></i>District:
                                    </label>
                                    <p class="text-muted mb-0">Dhaka</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold text-dark">
                                        <i class='bx bx-buildings me-1 text-success'></i>Village/Town:
                                    </label>
                                    <p class="text-muted mb-0">Chandpur</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold text-dark">
                                        <i class='bx bx-mail-send me-1 text-success'></i>Post Office:
                                    </label>
                                    <p class="text-muted mb-0">Chandpur PO</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold text-dark">
                                        <i class='bx bx-id-card me-1 text-success'></i>NID No:
                                    </label>
                                    <p class="text-muted mb-0">12132555</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold text-dark">
                                        <i class='bx bx-calendar me-1 text-success'></i>Farmer Since:
                                    </label>
                                    <p class="text-muted mb-0">2015</p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Summary Scrollable -->
                        <div class="col-md-4 border rounded">
                            <h5 class="fw-bold text-secondary mb-3">Project</h5>
                            <div class="" style="max-height: 250px; overflow-y: auto;">
                                <div class="text-center w-100">
                                    <div class="border border-dashed bg-white rounded p-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex text-start align-items-center">
                                                <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                        alt="image" class="img-fluid img-thumbnail p-0"
                                                        width="75">
                                                <div class="d-grid ms-1">
                                                    <a href="#" class="">
                                                        <p class="expense-title-1 mb-0">Goat</p>
                                                    </a>
                                                    <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>Category:</b> <span class="text-dark">(Agro Farm)</span>
                                                    </p>
                                                    <p class="fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>Project ID:</b> <span class="text-dark">(1)</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                                                <div class="text-start">
                                                    <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-100">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="project-semi-title-3 text-white">Start Date</p>
                                                            <button type="button" class="btn p-0 ps-1 pe-2 bg-white"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#exampleModalgrid-project-video">
                                                                25 jun 2023
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="border custom-bg-warning-1 rounded p-0 mt-2 ps-2 w-100">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="project-semi-title-3 text-white">End Date
                                                            </p>
                                                            <button type="button" class="btn p-0 px-1 bg-white">
                                                                25 jun 2025
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div role="progressbar" aria-valuenow="65" aria-valuemin="0"
                                                aria-valuemax="100" style="--value:65"></div>
                                        </div>
                                    </div>
                                    <div class="border border-dashed bg-white rounded p-2 mt-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex text-start align-items-center">
                                                <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                        alt="image" class="img-fluid img-thumbnail p-0"
                                                        width="75">
                                                <div class="d-grid ms-1">
                                                    <a href="#" class="">
                                                        <p class="expense-title-1 mb-0">Goat</p>
                                                    </a>
                                                    <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>Category:</b> <span class="text-dark">(Agro Farm)</span>
                                                    </p>
                                                    <p class="fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>Project ID:</b> <span class="text-dark">(1)</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                                                <div class="text-start">
                                                    <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-100">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="project-semi-title-3 text-white">Start Date</p>
                                                            <button type="button" class="btn p-0 ps-1 pe-2 bg-white"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#exampleModalgrid-project-video">
                                                                25 jun 2023
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="border custom-bg-warning-1 rounded p-0 mt-2 ps-2 w-100">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="project-semi-title-3 text-white">End Date
                                                            </p>
                                                            <button type="button" class="btn p-0 px-1 bg-white">
                                                                25 jun 2025
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div role="progressbar" aria-valuenow="65" aria-valuemin="0"
                                                aria-valuemax="100" style="--value:65"></div>
                                        </div>
                                    </div>
                                    <div class="border border-dashed bg-white rounded p-2 mt-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex text-start align-items-center">
                                                <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                        alt="image" class="img-fluid img-thumbnail p-0"
                                                        width="75">
                                                <div class="d-grid ms-1">
                                                    <a href="#" class="">
                                                        <p class="expense-title-1 mb-0">Goat</p>
                                                    </a>
                                                    <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>Category:</b> <span class="text-dark">(Agro Farm)</span>
                                                    </p>
                                                    <p class="fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>Project ID:</b> <span class="text-dark">(1)</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                                                <div class="text-start">
                                                    <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-100">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="project-semi-title-3 text-white">Start Date</p>
                                                            <button type="button" class="btn p-0 ps-1 pe-2 bg-white"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#exampleModalgrid-project-video">
                                                                25 jun 2023
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="border custom-bg-warning-1 rounded p-0 mt-2 ps-2 w-100">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="project-semi-title-3 text-white">End Date
                                                            </p>
                                                            <button type="button" class="btn p-0 px-1 bg-white">
                                                                25 jun 2025
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div role="progressbar" aria-valuenow="65" aria-valuemin="0"
                                                aria-valuemax="100" style="--value:65"></div>
                                        </div>
                                    </div>
                                    <div class="border border-dashed bg-white rounded p-2 mt-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex text-start align-items-center">
                                                <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                        alt="image" class="img-fluid img-thumbnail p-0"
                                                        width="75">
                                                <div class="d-grid ms-1">
                                                    <a href="#" class="">
                                                        <p class="expense-title-1 mb-0">Goat</p>
                                                    </a>
                                                    <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>Category:</b> <span class="text-dark">(Agro Farm)</span>
                                                    </p>
                                                    <p class="fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>Project ID:</b> <span class="text-dark">(1)</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                                                <div class="text-start">
                                                    <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-100">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="project-semi-title-3 text-white">Start Date</p>
                                                            <button type="button" class="btn p-0 ps-1 pe-2 bg-white"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#exampleModalgrid-project-video">
                                                                25 jun 2023
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="border custom-bg-warning-1 rounded p-0 mt-2 ps-2 w-100">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between">
                                                            <p class="project-semi-title-3 text-white">End Date
                                                            </p>
                                                            <button type="button" class="btn p-0 px-1 bg-white">
                                                                25 jun 2025
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div role="progressbar" aria-valuenow="65" aria-valuemin="0"
                                                aria-valuemax="100" style="--value:65"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Projects Section -->
                    <hr class="my-5">
                    <ul class="nav nav-tabs border-0 mb-4" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="projects-tab" data-bs-toggle="tab"
                                data-bs-target="#projects" type="button" role="tab">Assigned Projects</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="profileTabsContent">
                        <div class="tab-pane fade show active" id="projects" role="tabpanel">
                            <table id="add-row" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th class="w-20">Project Name</th>
                                        <th class="text-center">Total Investment</th>
                                        <th class="text-center">Option's</th>
                                        <th class="text-center">Action</th>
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
                                                    <a href="#">
                                                        <p class="expense-title-1 mb-0">New project</p>
                                                    </a>
                                                    <p class="pt-1 fs-12 m-0"><b>Category:</b> <span
                                                            class="text-dark">()</span></p>
                                                    <p class="fs-12 m-0"><b>Project ID:</b> <span
                                                            class="text-dark">()</span></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="border border-dashed bg-white rounded p-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                                                        <div class="text-start">
                                                            <p class="project-semi-title-3">Investment Goal</p>
                                                            <p class="project-semi-title-3 mt-2">978,000 <span
                                                                    class="fs-10">BDT</span></p>
                                                            <a class="btn custom-bg-success-2 px-3 p-1 mt-2 text-white"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#exampleModalScrollable3">
                                                                <span class="fs-12 fw-300 me-2">Collected:</span>970,000
                                                                <span class="fs-10">BDT</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div role="progressbar" aria-valuenow="65" aria-valuemin="0"
                                                        aria-valuemax="100" style="--value:65"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="border custom-bg-primary-1 rounded p-0 ps-2 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <p class="project-semi-title-3 text-white">Project Description</p>
                                                    <button type="button" class="btn p-0 ps-1 pe-2 bg-white"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#exampleModalgrid-project-description">
                                                        <i class="bx bxs-detail bx-flashing text-primary fs-25"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-48">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3 text-white">Video</p>
                                                        <button type="button" class="btn p-0 ps-1 pe-2 bg-white"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#exampleModalgrid-project-video">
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
                                        <td><span class="badge bg-info">Ongoing</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div><!-- End card-body -->
            </div>
        </div>
    </div>
</div>

<!-- Project Description Modal -->
<div class="modal fade bs-example-modal-center" id="exampleModalgrid-project-description" tabindex="-1"
    aria-labelledby="exampleModalgridLabel" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="staticBackdropLabel3">Project Description</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit...</p>
            </div>
        </div>
    </div>
</div>

@endsection
