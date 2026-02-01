@extends('layouts.admin')
@section('title','Investor')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    <!-- Header with background image -->
                    <div class="position-relative"
                        style="height: 250px; background: url('{{ asset('frontend') }}/assets/images/width-bg-1.jpg') center center / cover no-repeat;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

                            <div class="position-absolute bottom-0 end-0 p-3 pb-4 z-2">
                                <div class="p-4 pb-3 rounded-4 shadow-lg" style="background: #F7F7F7; backdrop-filter: blur(6px);">
                                    <div class="d-flex justify-content-between align-items-center mb-5">
                                        <span class="title-lg fs-18">Wallet Balance</span>
                                        <span class="title-lg text-success fs-18">৳{{ number_format($investor->wallet->balance ?? 0, 2) }}</span> <!-- Dynamic -->
                                    </div>
                                </div>
                            </div>

                            <div class="position-absolute bottom-0 start-0 d-flex align-items-center gap-3 p-4 z-2">

                                @if ($investor->image)
                                    <img src="{{ asset('storage/'.$investor->image) }}" class="rounded-circle border border-4 border-white shadow" style="width: 120px; height: 120px; object-fit: cover;" alt="Photo">
                                @else
                                    <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded-circle border border-4 border-white shadow" style="width: 120px; height: 120px; object-fit: cover;" alt="Photo">
                                @endif
                                <div class="text-white position-relative d-inline-block">
                                <h3 class="fw-bold mb-1">{{ $investor->name }}
                                </h3>
                                <span class="badge bg-white text-success fw-semibold px-3 py-2 rounded-pill">
                                    Investor ID: {{$investor->investor_code ?? ''}}
                                </span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-start" id="projectTabs" role="tablist">
                            <button class="select-btn-info me-3 w-15 active" data-bs-toggle="tab" data-bs-target="#overview-pane" type="button">Profile</button>
                            <button class="select-btn-info me-3 w-15" data-bs-toggle="tab" data-bs-target="#tasks-pane" type="button">Invested Project</button>
                            <button class="select-btn-info me-3 w-15" data-bs-toggle="tab" data-bs-target="#milestones-pane" type="button">Deposits</button>
                            <button class="select-btn-info me-3 w-15" data-bs-toggle="tab" data-bs-target="#files-pane" type="button">Withdrawals</button>
                        </div>
                    </div>
                    <div class="card-body bg-light pt-0">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="overview-pane" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-3 pt-3 pe-2 custom-counter">
                                        <div class="custom-counter-inner custom-bg-success-200 d-flex align-items-center gap-2 p-2">
                                             <svg class="h--50 bottom-svg opacity-100" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"></path>
                                            </svg>
                                            <div class="custom-counter-icon">
                                                <div class="custom-counter-icon-inner">
                                                <i class='fs-30 text-success-2 bx bx-calendar-check'></i>
                                                </div>
                                            </div>
                                            <div class="leave-info">
                                                <div class="left-content">
                                                <p class="project-semi-title-3 mb-2">Joining Date</p>
                                                <p class="project-semi-title-3 mb-0">{{$investor->created_at->timezone('Asia/Dhaka')->format('d M, Y')}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 pt-3 pe-2 custom-counter">
                                        <div class="custom-counter-inner custom-bg-success-200 d-flex align-items-center gap-2 p-2">
                                             <svg class="h--50 bottom-svg opacity-100" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"></path>
                                            </svg>
                                            <div class="custom-counter-icon">
                                                <div class="custom-counter-icon-inner">
                                                <i class='fs-30 text-success-2 bx bx-calendar-x' ></i>
                                                </div>
                                            </div>
                                            <div class="leave-info">
                                                <div class="left-content">
                                                    <p class="project-semi-title-3 mb-2">Total Project: <span class="fs-12 text-dark">{{ $projects->count() }}</span></p>
                                                    <p class="project-semi-title-3 mb-0">Completed Project: <span class="fs-12 text-dark">{{ $projects->where('project_end_date', '<', now()->toDateString())->count() }}</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 pt-3 pe-2 custom-counter">
                                        <div class="custom-counter-inner custom-bg-success-200 d-flex align-items-center gap-2 p-2">
                                            <svg class="h--50 bottom-svg opacity-100" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"></path>
                                            </svg>
                                            <div class="custom-counter-icon">
                                                <div class="custom-counter-icon-inner">
                                                <i class='fs-30 text-success-2 bx bx-calendar-check'></i>
                                                </div>
                                            </div>
                                            <div class="leave-info">
                                                <div class="left-content">
                                                    <p class="project-semi-title-3 mb-2">Total Investment</p>
                                                    <p class="project-semi-title-3 mb-0">BDT {{number_format($investor->investments->sum('amount'),2)}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 pt-3 ps-2 custom-counter">
                                        <div class="custom-counter-inner custom-bg-success-200 d-flex align-items-center gap-2 p-2">
                                            <svg class="h--50 bottom-svg opacity-100" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"></path>
                                            </svg>
                                            <div class="custom-counter-icon">
                                                <div class="custom-counter-icon-inner">
                                                <i class='fs-30 text-success-2 bx bx-user' ></i>
                                                </div>
                                            </div>
                                            <div class="leave-info">
                                                <div class="left-content">
                                                <p class="project-semi-title-3 mb-2">User ID: <span class="fs-14 text-dark"> {{$investor->email}}</span></p>
                                                <p class="project-semi-title-3 mb-0">Password: <span class="fs-14 text-dark"> {{$investor->raw_password}}</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-4">
                                        <div class="card">
                                            <div class="card-body p-0">
                                                <!--Project Info-->
                                                <div class="m-3 custom-border-success-1 custom-bg-success-100 rounded">
                                                    <div class="d-flex align-items-center justify-content-between px-3 pt-3 m-0">
                                                        <h5 class="">Bank Information
                                                            <i class="bx bx-badge-check text-success ms-1"></i>
                                                        </h5>
                                                        <button id="copy-bank-info-btn" class="btn btn-sm btn-outline-primary py-1 px-2
                                                                d-flex align-items-center justify-content-end"
                                                                title="Copy Bank Info"
                                                                data-bank="{{ $investor->bankinginfo->bank_name ?? 'N/A' }}"
                                                                data-branch="{{ $investor->bankinginfo->branch_name ?? 'N/A' }}"
                                                                data-holder="{{ $investor->bankinginfo->bank_account_name ?? 'N/A' }}"
                                                                data-account="{{ $investor->bankinginfo->account_number ?? 'N/A' }}"
                                                                data-routing="{{ $investor->bankinginfo->routing_no ?? 'N/A' }}">
                                                            <i class='bx bxs-copy'></i> Copy
                                                        </button>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="row m-0 pt-3 justify-content-center client-details-inner">
                                                            <div class="card-body small">
                                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                                    <label class="fw-semibold text-dark small fs-12 mb-0 fs-12">
                                                                        <i class="bx bx-building-bank me-1 text-muted fs-12"></i>Bank Name:
                                                                    </label>
                                                                    <p class="text-muted fs-12 mb-0">{{ $investor->bankinginfo->bank_name ?? 'N/A' }}</p>
                                                                </div>

                                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                                    <label class="fw-semibold text-dark small fs-12 mb-0 fs-12">
                                                                        <i class="bx bx-user me-1 text-muted fs-12"></i>Account Holder Name:
                                                                    </label>
                                                                    <p class="text-muted fs-12 mb-0">{{ $investor->bankinginfo->bank_account_name ?? 'N/A' }}</p>
                                                                </div>

                                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                                    <label class="fw-semibold text-dark small fs-12 mb-0 fs-12">
                                                                        <i class="bx bx-map-pin me-1 text-muted fs-12"></i>Branch:
                                                                    </label>
                                                                    <p class="text-muted fs-12 mb-0 ">{{ $investor->bankinginfo->branch_name ?? 'N/A' }}</p>
                                                                </div>

                                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                                    <label class="fw-semibold text-dark small fs-12 mb-0 fs-12">
                                                                        <i class="bx bx-id-card me-1 text-muted fs-12"></i>Account Number:
                                                                    </label>
                                                                    <p class="text-muted fs-12 mb-0">{{ $investor->bankinginfo->account_number ?? 'N/A' }}</p>
                                                                </div>

                                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                                    <label class="fw-semibold text-dark small fs-12 mb-0 fs-12">
                                                                        <i class="bx bx-broadcast me-1 text-muted fs-12"></i>Routing No:
                                                                    </label>
                                                                    <p class="text-muted fs-12 mb-0">{{ $investor->bankinginfo->routing_no ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!--Project Info-->
                                                <!--Reference -->
                                                <div class="custom-border-warning-1 custom-bg-warning-100 rounded m-3 text-center">
                                                    <h5 class="px-3 pt-3 m-0 d-flex align-items-center justify-content-center
                                                        client-main-title">Mobile Banking
                                                        <i class="bx bx-badge-check text-success ms-1"></i>
                                                    </h5>
                                                    <div class="row m-3 justify-content-center client-details-inner">
                                                        <div class="col-md-12 ps-0 pt-1">

                                                            <div class="card-body p-0">
                                                                <!-- Bkash -->
                                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                                    <label class="fw-semibold text-dark small fs-12 mb-0">
                                                                        <i class="bx bx-money me-1 text-muted fs-12"></i>Bkash Number:
                                                                    </label>
                                                                    <p class="text-muted fs-12 mb-0">{{ $investor->bankinginfo->bkash_number ?? 'N/A' }}</p>
                                                                </div>

                                                                <!-- Nagad -->
                                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                                    <label class="fw-semibold text-dark small fs-12 mb-0">
                                                                        <i class="bx bx-wallet me-1 text-muted fs-12"></i>Nagad Number:
                                                                    </label>
                                                                    <p class="text-muted fs-12 mb-0">{{ $investor->bankinginfo->nagad_number ?? 'N/A' }}</p>
                                                                </div>

                                                                <!-- Rocket -->
                                                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                                                    <label class="fw-semibold text-dark small fs-12 mb-0">
                                                                        <i class="bx bx-rocket me-1 text-muted fs-12"></i>Rocket Number:
                                                                    </label>
                                                                    <p class="text-muted fs-12 mb-0">{{ $investor->bankinginfo->rocket_number ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--Reference-->

                                            </div>
                                        </div>
                                    </div>
                                    <!-- Contact Info -->
                                    <div class="col-md-8 d-flex flex-column">
                                        <div class="card shadow-sm border-0 d-flex flex-column">
                                            <div class="card-header">
                                                <h6 class="mb-0 fw-bold project-details-card-header-title fs-16">
                                                    Personal Information
                                                </h6>
                                            </div>
                                            <div class="card-body small">
                                                <div class="row g-2">
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-user me-1 text-muted fs-14"></i>Name:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{ $investor->name ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-phone me-1 text-muted fs-14"></i>Contact Number:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{ $investor->phone ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-envelope me-1 text-muted fs-14"></i>Email:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{ $investor->email ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-home me-1 text-muted fs-14"></i>Address:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{ $investor->address ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-map me-1 text-muted fs-14"></i>District:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{ $investor->district->name ?? 'N/A' }}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-map-pin me-1 text-muted fs-14"></i>Village/Town:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{ $investor->upazila->name ?? 'N/A' }}</p>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="card shadow-sm border-0 d-flex flex-column">
                                            <div class="card-header">
                                                <h6 class="mb-0 fw-bold project-details-card-header-title fs-16 pb-2">
                                                    </i>Nominee Information
                                                </h6>
                                            </div>
                                            <div class="card-body small">
                                                <div class="row g-2">
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-user me-1 text-muted fs-14"></i>Nominee Name:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{$investor->nomineeinfo->name?? 'N/A'}}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-user me-1 text-muted fs-14"></i>Relation:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{$investor->nomineeinfo->relation->name ?? 'N/A'}}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-phone me-1 text-muted fs-14"></i>Contact Number:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{$investor->nomineeinfo->contact?? 'N/A'}}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-map me-1 text-muted fs-14"></i>Address:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{$investor->nomineeinfo->address?? 'N/A'}}</p>
                                                    </div>
                                                    <div class="col-md-6 d-flex justify-content-between">
                                                        <label class="fw-semibold text-dark small fs-14">
                                                            <i class="bx bx-id-card me-1 text-muted fs-14"></i>NID Number:
                                                        </label>
                                                        <p class="text-muted fs-14 mb-0">{{$investor->nomineeinfo->nid?? 'N/A'}}</p>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tasks-pane" role="tabpanel">
                                <div class="card-header project-details-card-header p-2 px-3 bg-white">
                                    <div class="d-flex align-items-center">
                                        <h4 class="project-details-card-header-title mb-0">
                                            <i class='bx bx-purchase-tag-alt bx-tada'></i> Invested Projects list
                                        </h4>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle small">
                                        <thead class="table-success">
                                            <tr>
                                                <th>Project Name</th>
                                                <th>Invest Amount</th>
                                                <th>Project Date</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($projects as $project)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $project->image) }}"
                                                            width="60" class="img-thumbnail me-2">
                                                        <div>
                                                            <p class="mb-0">{{$project->project_name}}</p>
                                                            <small>Category: <b>{{$project?->projectCategory?->project_category_name}}</b></small><br>
                                                            <small>ID: <b>{{$project->project_code}}</b></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>৳ {{ number_format($project->projectInvestment->where('investor_id', $investor->id)->sum('amount'),2) }}</td>
                                                <td>
                                                    Start Date: <span> {{ \Carbon\Carbon::parse($project->project_start_date)->timezone('Asia/Dhaka')->format('d M, Y') }}</span><br>
                                                    Maturity Date: <span> {{ \Carbon\Carbon::parse($project->project_end_date)->timezone('Asia/Dhaka')->format('d M, Y') }} </span>
                                                </td>
                                                <td>
                                                    @if ($project->status)
                                                    <span class="badge bg-success">Running</span>
                                                    @else
                                                    <span class="badge bg-danger">Closed</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('investment.transaction.project-roi-list', ['projectId' => $project->id, 'investorId' => $investor->id]) }}"
                                                        class="btn btn-outline-secondary">
                                                            <i class="bx bx-show"></i>
                                                        </a>

                                                    {{-- <a href="{{route('invoice.pdf', $investment?->invoice_no??0)}}" class="btn btn btn-outline-secondary"><i
                                                            class="bx bx-show"></i>
                                                    </a> --}}
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No Data Found</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="milestones-pane" role="tabpanel">
                                <div class="card-header project-details-card-header p-2 px-3 bg-white">
                                    <div class="d-flex align-items-center">
                                        <h4 class="project-details-card-header-title mb-2">
                                            <i class='bx bx-purchase-tag-alt bx-tada'></i> Wallet Deposits
                                        </h4>
                                        {{-- <div class="ms-auto d-flex align-items-center table-top-head">
                                            <div class="d-flex align-items-center rounded me-3">
                                            <a href="#" id="switchToListView" class="list-view-switch active me-1 btn-primary" data-bs-toggle="tooltip" aria-label="List View" data-bs-original-title="List View"><i class="bx bx-list-ul"></i></a>
                                            <a href="#" id="switchToBoxView" class="list-view-switch btn-light" data-bs-toggle="tooltip" aria-label="Box View" data-bs-original-title="Box View"><i class="bx bx-grid-alt"></i></a>
                                            </div>
                                            <a class="me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Export PDF" style="background: rgba(21, 94, 239, 0.1);"><img src="assets/img/PD.png" alt="img"></a>
                                            <a class="me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Export Excel"><img src="assets/img/Excel.png" alt="img"></a>
                                            <a class="me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Export Word"><img src="assets/img/doc.png" alt="img"></a>
                                            <button type="button" class="create-btn-info" data-bs-toggle="modal" data-bs-target="#addTaskModal" data-action="create">
                                            <i class="bx bx-plus-circle bx-tada me-1"></i> Add Milestone
                                            </button>
                                        </div> --}}
                                    </div>
                                </div>
                                <div class="table-responsive">
                                     <div class="table-responsive">
                                        <table class="table table-bordered table-hover align-middle small">
                                            <thead class="table-primary text-center">
                                                <tr>
                                                    <th>Invoice No</th>
                                                    <th>Amount</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="text-center">
                                                @if ($investor->wallet)
                                                @foreach ($investor->wallet->walletTransactions->where('type', 'deposit')->sortByDesc('created_at') as $transaction)
                                                <tr>
                                                    <td>{{ $transaction->invoice_no }}</td>
                                                    <td>৳{{ $transaction->amount }}</td>
                                                    <td>
                                                        <span>Date: {{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</span><br>
                                                        <span>Time: {{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</span>
                                                    </td>
                                                    <td>
                                                        @if($transaction?->depositRequest?->status == 'pending')
                                                            <span class="badge badge-warning">Pending</span>
                                                        @elseif($transaction?->depositRequest?->status == 'approved')
                                                            <span class="badge badge-success">Approved</span>
                                                        @elseif($transaction?->depositRequest?->status == 'rejected')
                                                            <span class="badge badge-danger">Rejected</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{route('invoice.pdf', $transaction?->invoice_no??0)}}" class="action-btn-info me-2" title="View Invoice"><i class='bx bx-printer' ></i></a>
                                                        <a href="{{route('invoice.pdf', $transaction?->invoice_no??0)}}" download="invoice" class="action-btn-secondary me-2" title="Download Invoice"><i class='bx bx-download' ></i></a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="files-pane" role="tabpanel">
                                <div class="card-header project-details-card-header p-2 px-3 bg-white">
                                    <div class="d-flex align-items-center">
                                        <h4 class="project-details-card-header-title mb-0">
                                            <i class='bx bx-purchase-tag-alt bx-tada'></i> Wallet Withdrawals
                                        </h4>

                                    </div>
                                </div>
                                <div class="table-responsive" >
                                    <table class="table table-bordered table-hover small text-center">
                                        <thead class="table-warning">
                                            <tr>
                                                <th>Invoice No</th>
                                                <th>Amount</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($investor?->wallet)
                                                @foreach ($investor?->wallet?->walletTransactions->where('type', 'withdraw')->sortByDesc('created_at') as $transaction)
                                                <tr>
                                                    <td>{{ $transaction->invoice_no }}</td>
                                                    <td>৳{{ $transaction->amount }}</td>
                                                    <td>
                                                        <span>Date: {{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</span><br>
                                                        <span> Time: {{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</span>
                                                    </td>
                                                    <td>
                                                        @if($transaction?->withdrawRequest?->status == 'pending')
                                                            <span class="badge badge-warning">Pending</span>
                                                        @elseif($transaction?->withdrawRequest?->status == 'approved')
                                                            <span class="badge badge-success">Approved</span>
                                                        @elseif($transaction?->withdrawRequest?->status == 'rejected')
                                                            <span class="badge badge-danger">Rejected</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{route('invoice.pdf', $transaction?->invoice_no??0)}}" class="action-btn-info me-2" title="View Invoice"><i class='bx bx-printer' ></i></a>
                                                        <a href="{{route('invoice.pdf', $transaction?->invoice_no??0)}}" download class="action-btn-secondary" title="Download Invoice"><i class='bx bx-download' ></i></a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @endif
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
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const copyBtn = document.getElementById('copy-bank-info-btn');

    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            // 1. Get the data from the button's data attributes
            const bankName = this.dataset.bank;
            const branchName = this.dataset.branch;
            const holderName = this.dataset.holder;
            const accountNo = this.dataset.account;
            const routingNo = this.dataset.routing;

            // 2. Format the text exactly as you requested
            const textToCopy = `Bank Name: ${bankName}\nBranch: ${branchName}\nHolder Name: ${holderName}\nAccount No: ${accountNo}\nRouting No: ${routingNo}`;

            // 3. Use the modern Clipboard API to copy the text
            navigator.clipboard.writeText(textToCopy).then(() => {
                // --- Provide visual feedback to the user ---
                const originalHtml = this.innerHTML;
                this.innerHTML = `<i class='bx bx-check'></i> Copied!`;
                this.classList.add('btn-success');
                this.classList.remove('btn-outline-primary');

                // Revert the button back after 2 seconds
                setTimeout(() => {
                    this.innerHTML = originalHtml;
                    this.classList.remove('btn-success');
                    this.classList.add('btn-outline-primary');
                }, 5000);

            }).catch(err => {
                // Handle errors (e.g., if the browser doesn't support the API)
                console.error('Failed to copy text: ', err);
                alert('Failed to copy text.');
            });
        });
    }
});
</script>
@endsection
