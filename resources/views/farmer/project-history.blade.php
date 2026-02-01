@extends('layouts.farmer')
@section('title','Farmer Dashboard')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                            <div class="table-title">
                                <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada'></i>
                                    Projects</h4>
                            </div>
                        </div>
                    </div>
                    <!--Assign Farmer Modal-->
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="add-row"
                                            class="display table table-striped table-hover basic-datatables" role="grid"
                                            aria-describedby="add-row_info">
                                            <thead class="">
                                                <tr role="row">
                                                    <th class="">Sl</th>
                                                    <th class="w-25">Project Name</th>
                                                    <th class="w-15">Date</th>
                                                    <th class="text-center w-30">Option's</th>
                                                    <th class="text-center w-20">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0</td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="/storage/uploads/growup/project/images/682edabaa859f.jpg"
                                                                alt="image" class="img-fluid img-thumbnail p-0"
                                                                width="75">
                                                            <div class="d-grid ms-1">
                                                                <a href="#" class="">
                                                                    <p class="expense-title-1 mb-0">Goat -2</p>
                                                                </a>
                                                                <p
                                                                    class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                                    <b>Category:</b> <span class="text-dark">Goat</span>
                                                                </p>
                                                                <p class="fs-12 m-0 p-0 fw-300 client-details-title-2">
                                                                    <b>Project ID:</b> <span
                                                                        class="text-dark">123</span></p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="text-start">
                                                            <div class="border custom-bg-purple-1 rounded p-0 ps-2 w-100">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <p class="project-semi-title-3 text-white">Start Date</p>
                                                                    <button type="button" class="btn p-0 ps-1 pe-2 bg-white" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-video">
                                                                        25 jun 2023
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="border custom-bg-warning-1 rounded p-0 mt-2 ps-2 w-100">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <p class="project-semi-title-3 text-white">End Date
                                                                    </p>
                                                                    <button type="button" class="btn p-0 px-1 bg-white">
                                                                        25 jun 2025
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div
                                                            class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
                                                            <div
                                                                class="d-flex align-items-center justify-content-between">
                                                                <div class="text-start">
                                                                    <p class="project-semi-title-3 text-white">Project
                                                                        Description</p>
                                                                </div>
                                                                <button type="button"
                                                                    class="d-flex align-items-center  btn p-0 ps-1 pe-2 bg-white fs-10 text-black-1"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#exampleModalgrid-project-description">
                                                                    <span class="me-2 project-semi-title-3 fs-25"><i
                                                                            class='bx bxs-edit-alt bx-flashing text-primary'></i></span>View
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center justify-content-between">
                                                            <div
                                                                class="border custom-bg-purple-1 rounded custom-border-purple-1 p-0 ps-2 w-48">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between">
                                                                    <div class="text-start">
                                                                        <p class="project-semi-title-3 text-white">Media
                                                                        </p>
                                                                    </div>
                                                                    <button type="button"
                                                                        class="d-flex align-items-center  btn p-0 ps-1 pe-2 bg-white fs-10 text-black-1"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#exampleModalgrid-project-media-">
                                                                        <span class="me-2 project-semi-title-3 fs-23"><i
                                                                                class='bx bxs-videos bx-tada text-purple'></i></span>View
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="border custom-bg-warning-1 rounded custom-border-warning-1 p-0 ps-2 w-48">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between">
                                                                    <div class="text-start">
                                                                        <p class="project-semi-title-3 text-white">
                                                                            Farmer ROI</p>
                                                                    </div>
                                                                    <button type="button"
                                                                        class="d-flex align-items-center  btn p-0 px-1 bg-white fs-10 text-black-1"
                                                                        data-bs-toggle="modal" data-bs-target="#">
                                                                        <span class="me-2 project-semi-title-3 fs-23"><i
                                                                                class='bx bx-trending-up text-warning-1'></i></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <a
                                                            class="btn custom-bg-success-2 px-3 p-1 m-0 mt-2 expense-title-1 w-100 text-white">
                                                            <span class="fs-12 fw-300 me-2">Pending</span></a>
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
        <!--Project Description Modal-->
        <div class="modal fade bs-example-modal-center" id="exampleModalgrid-project-description" tabindex="-1"
            aria-labelledby="exampleModalgridLabel" style="display: none;" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable large-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="project-details-card-header-title"><i
                                class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Project Description</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="javascript:void(0);">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mt-3 custom-border-success-1 rounded">
                                        <div class="card-body p-2 px-3">
                                            <div
                                                class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                                                <a class="align-items-center" data-bs-toggle="collapse"
                                                    href="#project-head" role="button" aria-expanded="true"
                                                    aria-controls="project-head">
                                                    <h5
                                                        class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">
                                                        Project Overview<i
                                                            class="bx bx-badge-check text-success ms-1"></i></h5>
                                                </a>
                                                <div class="d-flex align-items-center justify-content-end">
                                                    <div class="form-check form-check-md form-switch p-0 m-0">
                                                        <input class="form-check-input me-2" type="checkbox"
                                                            role="switch">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="collapse show" id="project-head" style="">
                                            <div class="p-3 pb-2 card-body client-details-inner">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <textarea class="form-control custom-input-s" id="comment"
                                                                rows="5"> </textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3 custom-border-success-1 rounded">
                                        <div class="card-body p-2 px-3">
                                            <div
                                                class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                                                <a class="align-items-center" data-bs-toggle="collapse"
                                                    href="#project-head" role="button" aria-expanded="true"
                                                    aria-controls="project-head">
                                                    <h5
                                                        class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">
                                                        Duration of Investment<i
                                                            class="bx bx-badge-check text-success ms-1"></i></h5>
                                                </a>
                                                <div class="d-flex align-items-center justify-content-end">
                                                    <div class="form-check form-check-md form-switch p-0 m-0">
                                                        <input class="form-check-input me-2" type="checkbox"
                                                            role="switch">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="collapse show" id="project-head" style="">
                                            <div class="p-3 pb-2 card-body client-details-inner">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <div class="d-flex align-items-center w-100">
                                                                <input type="text"
                                                                    class="form-control custom-input w-90">
                                                                <div class="ms-2 w-10 text-end">
                                                                    <button
                                                                        class="btn btn-icon btn-outline-primary rounded-pill">
                                                                        <i class='bx bx-plus'></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-2">
                                                            <div class="d-flex align-items-center w-100">
                                                                <input type="text"
                                                                    class="form-control custom-input w-90">
                                                                <div class="ms-2 w-10 text-end">
                                                                    <button
                                                                        class="btn btn-icon btn-outline-primary rounded-pill">
                                                                        <i class='bx bx-plus'></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mt-3 custom-border-success-1 rounded">
                                        <div class="card-body p-2 px-3">
                                            <div
                                                class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                                                <a class="align-items-center" data-bs-toggle="collapse"
                                                    href="#project-head" role="button" aria-expanded="true"
                                                    aria-controls="project-head">
                                                    <h5
                                                        class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">
                                                        Duration of Investment<i
                                                            class="bx bx-badge-check text-success ms-1"></i></h5>
                                                </a>
                                                <div class="d-flex align-items-center justify-content-end">
                                                    <div class="form-check form-check-md form-switch p-0 m-0">
                                                        <input class="form-check-input me-2" type="checkbox"
                                                            role="switch">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="collapse show" id="project-head" style="">
                                            <div class="p-3 pb-2 card-body client-details-inner">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <div class="d-flex align-items-center w-100">
                                                                <input type="text"
                                                                    class="form-control custom-input w-90">
                                                                <div class="ms-2 w-10 text-end">
                                                                    <button
                                                                        class="btn btn-icon btn-outline-primary rounded-pill">
                                                                        <i class='bx bx-plus'></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-2">
                                                            <div class="d-flex align-items-center w-100">
                                                                <input type="text"
                                                                    class="form-control custom-input w-90">
                                                                <div class="ms-2 w-10 text-end">
                                                                    <button
                                                                        class="btn btn-icon btn-outline-primary rounded-pill">
                                                                        <i class='bx bx-plus'></i>
                                                                    </button>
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
                            <div class="col-lg-12">
                                <div class="mt-4 custom-border-success-1 custom-bg-purple-100 rounded">
                                    <div class="card-body p-3 pt-2">
                                        <a class="align-items-center" data-bs-toggle="collapse" href="#project-head"
                                            role="button" aria-expanded="true" aria-controls="project-head">
                                            <h5
                                                class="pb-1 pt-2 m-0 d-flex align-items-center justify-content-center client-main-title">
                                                Security Information<i class="bx bx-badge-check text-success ms-1"></i>
                                            </h5>
                                        </a>
                                        <div
                                            class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                                            <h6 class="fs-12 fw-400 text-dark">Grow Up provides the following documents
                                                to investors:</h6>
                                            <div class="d-flex align-items-center justify-content-end">
                                                <div class="form-check form-check-md form-switch me-2">
                                                    <label class="form-check-label mt-0">
                                                        <input class="form-check-input me-2" type="checkbox"
                                                            role="switch">
                                                        Enable all Module
                                                    </label>
                                                </div>
                                                <a href="#" class="add-earnings text-primary mb-2"><i
                                                        class="ti ti-plus me-2"></i>Add New</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="collapse show" id="project-head" style="">
                                        <div class="pt-2 pb-2 card-body client-details-inner">
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <div class="d-flex align-items-center ms-3">
                                                        <div class="form-check form-switch me-2">
                                                            <input class="form-check-input me-2" type="checkbox"
                                                                role="switch">
                                                        </div>
                                                        <label class="form-check-label mt-0 me-2 text-dark">
                                                            Contract Deed (300 tk Stamp)
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="d-flex align-items-center ms-3">
                                                        <div class="form-check form-switch me-2">
                                                            <input class="form-check-input me-2" type="checkbox"
                                                                role="switch">
                                                        </div>
                                                        <label class="form-check-label mt-0 me-2 text-dark">
                                                            Security cheque
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="d-flex align-items-center ms-3">
                                                        <div class="form-check form-switch me-2">
                                                            <input class="form-check-input me-2" type="checkbox"
                                                                role="switch">
                                                        </div>
                                                        <label class="form-check-label mt-0 me-2 text-dark">
                                                            Money Receipt
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="d-flex align-items-center ms-3">
                                                        <div class="form-check form-switch me-2">
                                                            <input class="form-check-input me-2" type="checkbox"
                                                                role="switch">
                                                        </div>
                                                        <label class="form-check-label mt-0 me-2 text-dark">
                                                            Copy of Authorized deed
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="d-flex align-items-center ms-3">
                                                        <div class="form-check form-switch me-2">
                                                            <input class="form-check-input me-2" type="checkbox"
                                                                role="switch">
                                                        </div>
                                                        <label class="form-check-label mt-0 me-2 text-dark">
                                                            Is Recommended
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="d-flex align-items-center ms-3">
                                                        <div class="form-check form-switch me-2">
                                                            <input class="form-check-input me-2" type="checkbox"
                                                                role="switch">
                                                        </div>
                                                        <label class="form-check-label mt-0 me-2 text-dark">
                                                            Is Recommended
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--Project Description Modal-->
    </div>
</div>
@endsection

@push('scripts')
<script>
</script>
@endpush
