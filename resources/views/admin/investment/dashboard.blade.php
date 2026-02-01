@extends('layouts.admin')
@section('title','Investment Dashboard')
@section('content')
<div class="container">
   <div class="page-inner ms-lg-0">
      <!-- Welcome Wrap -->
      <div class="card mb-0">
         <div class="card-body d-flex align-items-center justify-content-between flex-wrap p-3">
            <div class="d-flex align-items-center">
               <span class="avatar avatar-xl flex-shrink-0">
               @if(Auth::user()->image)
                    <img src="{{ asset('storage/'.Auth::user()->image) }}" alt="pp" class="rounded-circle">
                @else
                    <img src="{{ asset('admin/assets/img/user.jpg') }}" alt="pp" class="rounded-circle">
                @endif
               </span>
               <div class="ms-3">
                  <h3 class="mb-2 project-details-card-header-title">Welcome Back, {{Auth::user()->name}} <a href="javascript:void(0);" class="edit-icon"><i class="ti ti-edit fs-14"></i></a></h3>
                  <p class="mb-0 expense-title-1">You have <span class="text-primary text-decoration-underline">{{ $pendingWithdraws ?? 0 }}</span> Wallet Withdraw Request & <span class="text-primary text-decoration-underline">{{ $pendingDeposits?? 0 }}</span> Wallet Deposit Request</p>
               </div>
            </div>
            <div class="d-flex align-items-center flex-wrap">
                @can('Create Projects')
                <a href="#" class="btn btn-secondary btn-md me-2 px-3 py-2" data-bs-toggle="modal" data-bs-target="#add-project"><i class="ti ti-square-rounded-plus me-1"></i>Add Project</a>
                @include('admin.investment.growup-projects.project.partial.add-project-modal')
                @endcan
            </div>
         </div>
      </div>
        <div class="row mt-4">
            <!-- Total Projects Card -->
            <div class="col-xl-2 col-md-2 col-sm-4">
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
                                            <h5 class="expense-title-1">Total Projects</h5>
                                            <p class="expense-title-2">{{ $totalProjects }}</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        {{-- <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span> --}}
                    </div>
                </div>
            </div>

            <!-- Total Investors Card -->
            <div class="col-xl-2 col-md-2 col-sm-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bxs-user-detail bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Investors</h5>
                                            <p class="expense-title-2">{{ $totalInvestors }}</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        {{-- <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span> --}}
                    </div>
                </div>
            </div>

            <!-- Total Farmers Card -->
            <div class="col-xl-2 col-md-2 col-sm-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bxs-user bx-flashing'></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Farmers</h5>
                                            <p class="expense-title-2">{{ $totalFarmers }}</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        {{-- <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span> --}}
                    </div>
                </div>
            </div>

            <!-- Total Wallet Deposit Card -->
            <div class="col-xl-2 col-md-2 col-sm-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-wallet bx-flashing' ></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Total Wallet Deposit</h5>
                                            <p class="expense-title-2">{{ number_format($totalDeposit, 2) }} BDT</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        {{-- <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span> --}}
                    </div>
                </div>
            </div>

            <!-- Today's Expense Card -->
            <div class="col-xl-2 col-md-2 col-sm-4">
                <div class="card position-relative mb-0">
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center">
                            <div class="top-counter-inner">
                                <ul>
                                    <li>
                                        <div class="counter-icon">
                                            <i class='bx bx-credit-card-front bx-flashing' ></i>
                                        </div>
                                        <div class="counter-info-1">
                                            <h5 class="expense-title-1">Today's Expense</h5>
                                            <p class="expense-title-2">{{ number_format($todayExpense, 2) }} BDT</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        {{-- <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span> --}}
                    </div>
                </div>
            </div>

            <!-- Total Expense Card -->
            <div class="col-xl-2 col-md-2 col-sm-4">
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
                                            <h5 class="expense-title-1">Total Expense</h5>
                                            <p class="expense-title-2">{{ number_format($totalExpense, 2) }} BDT</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        {{-- <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span> --}}
                    </div>
                </div>
            </div>
        </div>

      <div class="row mt-4">
        <!-- Investment & Disbursement Section start -->
        <div class="col-xl-6">
            <div class="card flex-fill mb-0">
                <div class="card-header pb-2 pt-2">
                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                        <h5 class="project-details-card-header-title">Investment & Disburse</h5>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="btn btn-white border btn-sm d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                <i class="ti ti-calendar me-1"></i>{{ $year }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                @foreach($availableYears as $availableYear)
                                    <li>
                                        <a href="?year={{ $availableYear }}" class="dropdown-item rounded-1 {{ $availableYear == $year ? 'active' : '' }}">
                                            {{ $availableYear }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2 justify-content-center mb-0">
                        <div class="col-md col-sm-4 col-6">
                            <div class="border rounded text-center p-2 custom-border-success-1">
                                <p class="project-semi-title-3 mb-2">Today's Investment</p>
                                <h6 class="project-semi-title-3 text-dark fw-600 fs-13">
                                    {{ number_format($totals['today_investment']) }} BDT
                                </h6>
                            </div>
                        </div>
                        <div class="col-md col-sm-4 col-6">
                            <div class="border rounded text-center p-2 custom-border-success-2">
                                <p class="project-semi-title-3 mb-2">Total Investment</p>
                                <h6 class="project-semi-title-3 text-dark fw-600 fs-13">
                                    {{ number_format($totals['total_investment']) }} BDT
                                </h6>
                            </div>
                        </div>
                        <div class="col-md col-sm-4 col-6">
                            <div class="border rounded text-center p-2 custom-border-warning-1">
                                <p class="project-semi-title-3 mb-2">Today's Disburse</p>
                                <h6 class="project-semi-title-3 text-dark fw-600 fs-13">
                                    {{ number_format($totals['today_disbursement']) }} BDT
                                </h6>
                            </div>
                        </div>
                        <div class="col-md col-sm-4 col-6">
                            <div class="border rounded text-center p-2 custom-border-warning-2">
                                <p class="project-semi-title-3 mb-2">Total Disburse</p>
                                <h6 class="project-semi-title-3 text-dark fw-600 fs-13">
                                    {{ number_format($totals['total_disbursement']) }} BDT
                                </h6>
                            </div>
                        </div>
                    </div>
                    <div id="investment-disbursement"></div>
                </div>
            </div>
        </div>
        <!-- Investment & Disbursement Section end -->


         <!--Client Info-->
         <div class="col-xl-3">
            <div class="card flex-fill mb-0">
               <div class="card-header pb-2 pt-2">
                  <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                     <h5 class="project-details-card-header-title">GrowUP Projects</h5>
                     {{-- <div class="dropdown">
                        <a href="javascript:void(0);" class="btn btn-white border btn-sm d-inline-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="ti ti-calendar me-1"></i>2025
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
                     </div> --}}
                  </div>
               </div>
               <div class="card-body">
                <div id="project-donut"></div>
                <div>
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <p class="expense-title-1 mb-0">
                            <i class="bx bxs-square-rounded fs-10 me-2" style="color: black"></i>Total Project
                        </p>
                        <span class="expense-title-1 mb-0">{{ $totalProjects }}</span>
                    </div>
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <p class="expense-title-1 mb-0">
                            <i class="bx bxs-square-rounded fs-10 me-2" style="color: #0C4B5E"></i>Active Project
                        </p>
                        <span class="expense-title-1 mb-0">{{ $activeProjects }}</span>
                    </div>
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <p class="expense-title-1 mb-0">
                            <i class="bx bxs-square-rounded fs-10 me-2" style="color: #fb6e52"></i>Inactive Project
                        </p>
                        <span class="expense-title-1 mb-0">{{ $inactiveProjects }}</span>
                    </div>
                </div>
            </div>
            </div>
         </div>
         <!--Client Info-->
         <!--Login Info-->
         <div class="col-xl-3">
            <div class="card flex-fill mb-0">
               <div class="card-header pb-2 pt-2">
                  <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                     <h5 class="project-details-card-header-title">Login Activities</h5>
                     {{-- <div class="dropdown">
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
                     </div> --}}
                  </div>
               </div>
               <div class="card-body schedule-timeline" style="max-height: 320px; overflow-y: auto;">
                    @foreach ($loginActivities as $loginActivity)
                        @php
                            $dt = \Carbon\Carbon::parse($loginActivity->date_time)->timezone('Asia/Dhaka');
                        @endphp
                        <div class="d-flex align-items-start mb-3">
                            <div class="align-items-center active-time mt-2 me-2">
                                <span>{{ $dt->format('d-M-Y') }}</span> {{-- date --}}
                            </div>
                            <span class="point-devider-1"><i class='bx bxs-square-rounded text-primary fs-13'></i></span>
                            <div class="flex-fill ps-2 timeline-flow">
                                <div class="mt-3">
                                    <p class="fw-semibold mb-0">{{ $loginActivity->login_ip }}</p>
                                    <span>{{ $dt->format('h:i A') }}</span> {{-- time --}}
                                </div>
                            </div>
                        </div>
                    @endforeach
               </div>
            </div>
         </div>
         <!--Login Info-->
      </div>
      <div class="row mt-4">
         <!--Pending Deposit & Withdraw-->
         <div class="col-xl-6">
            <div class="card flex-fill">
               <div class="card-header p-0 m-0">
                  <ul class="nav nav-tabs tab-style-1 nav-justified d-sm-flex d-block p-0 m-0" role="tablist">
                     <li class="nav-item" role="presentation">
                        <a class="nav-link fw-medium" data-bs-toggle="tab" data-bs-target="#openings" aria-current="page" href="#openings" aria-selected="false" role="tab" tabindex="-1">Pending Withdraw Request</a>
                     </li>
                     <li class="nav-item" role="presentation">
                        <a class="nav-link fw-medium active" data-bs-toggle="tab" data-bs-target="#applicants" href="#applicants" aria-selected="true" role="tab">Pending Deposit Request</a>
                     </li>
                  </ul>
               </div>
               <div class="card-body pt-1 px-0">
                    <div class="tab-content">
                        <div class="tab-pane fade" id="openings" role="tabpanel">
                            <div class="card-body p-0">
                                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                    <table class="table table-nowrap mb-0">
                                        <thead>
                                            <tr>
                                                <th>Sl</th>
                                                <th>Investor Info</th>
                                                <th>Withdrawal Details</th>
                                                <th>Withdraw Request</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pendingWithdrawRequest as $transaction)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <a href="#" class="text-start">
                                                        <p class="project-semi-title-3 fs-14">
                                                            <a href="{{ route('investor.details', $transaction->withdrawRequest->investor?->id) }}" class="text-dark">{{ $transaction->withdrawRequest->investor->name ?? 'N/A' }}</a>
                                                        </p>
                                                    </a>
                                                    <p class="pt-1 fs-10 m-0 p-0 fw-300 client-details-title-2">
                                                        <b>ID:</b> <span class="text-dark">({{ $transaction->withdrawRequest->investor->investor_code ?? 'N/A' }})</span>
                                                    </p>
                                                    <a href="tel:{{ $transaction->withdrawRequest->investor->phone ?? '' }}" class="fs-10 project-semi-title-3 pt-1 m-0">
                                                        <i class="bx bx-phone me-1"></i>{{ $transaction->withdrawRequest->investor->phone ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td class="text-center">
                                                    @if ($transaction->withdrawRequest->withdraw_media == 2)
                                                        <div class="text-start">
                                                            <p class="fs-12 m-0">{!! str_replace(',', '<br>', $transaction->withdrawRequest->send_money_bank_info) !!}</p>
                                                        </div>
                                                    @elseif($transaction->withdrawRequest->withdraw_media == 1)
                                                        <div class="text-start">
                                                            <p class="fs-12 m-0"><b>Mobile Banking:</b> {{ $transaction->withdrawRequest->send_money_mobile_media }}</p>
                                                            <p class="fs-12 m-0"><b>Account Number:</b> {{ $transaction->withdrawRequest->send_money_mob_number }}</p>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No details</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="border rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
                                                        <div class="d-flex align-items-center justify-content-between">
                                                            <div class="text-start">
                                                                <p class="project-semi-title-3">Withdraw Request</p>
                                                            </div>
                                                            <button type="button" class="d-flex align-items-center btn p-1 bg-light fs-10 text-black-1">
                                                                <p class="project-semi-title-3">
                                                                    {{ number_format($transaction->withdrawRequest->amount ?? 0, 2) }}
                                                                    <span class="fs-10 text-black-1">BDT</span>
                                                                </p>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    @can('Update Withdraws')
                                                    <div class="d-flex align-items-center justify-content-end">
                                                        @if($transaction->withdrawRequest)
                                                            <div class="border custom-bg-success-1 rounded custom-border-success-1 p-0 ps-2 w-48" data-bs-toggle="modal"
                                                                        data-bs-target="#wallet-withdraw-modal-{{ $transaction->withdrawRequest->id ?? '' }}">
                                                                <button type="button"
                                                                        class="d-flex align-items-center btn p-0 ps-1 pe-2 fs-10 text-black-1">
                                                                    <span class="project-semi-title-3 text-white p-1 px-0">Withdraw</span>
                                                                </button>
                                                            </div>
                                                        @else
                                                            <span class="text-danger fs-10">Withdraw request missing</span>
                                                        @endif
                                                    </div>
                                                    @endcan
                                                </td>
                                            </tr>

                                            @if($transaction->withdrawRequest)
                                                @include('admin.investment.transaction.withdraw.wallet-withdraw-modal', [
                                                    'withdraw' => $transaction->withdrawRequest
                                                ])
                                            @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <div class="tab-pane fade active show" id="applicants" role="tabpanel">
                        <div class="card-body p-0">
                           <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                              <table class="table table-nowrap mb-0">
                                 <thead>
                                    <tr>
                                       <th >Sl</th>
                                       <th >Investor Info</th>
                                       <th class="text-center">Documents</th>
                                       <th >Deposit Request</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    @foreach ($pendingDepositRequest as $transaction)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="#" class="text-start">
                                                <p class="project-semi-title-3 fs-14">
                                                    <a href="{{ route('investor.details', $transaction->depositRequest->investor?->id) }}" class="text-dark">{{ $transaction->depositRequest->investor->name ?? 'N/A' }}</a>
                                                </p>
                                            </a>
                                            <p class="pt-1 fs-10 m-0 p-0 fw-300 client-details-title-2">
                                                <b>ID:</b> <span class="text-dark">({{ $transaction->depositRequest->investor->investor_code ?? 'N/A' }})</span>
                                            </p>
                                            <a href="tel:{{ $transaction->depositRequest->investor->phone ?? '' }}" class="fs-10 project-semi-title-3 pt-1 m-0">
                                                <i class="bx bx-phone me-1"></i>{{ $transaction->depositRequest->investor->phone ?? 'N/A' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            @if ($transaction->depositRequest->payment_method == 'bank' && $transaction->depositRequest->bank_payment_slip)
                                                @php
                                                    $fileExtension = pathinfo($transaction->depositRequest->bank_payment_slip, PATHINFO_EXTENSION);
                                                    $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']);
                                                @endphp

                                                @if($isImage)
                                                    <a href="{{ asset('storage/'.$transaction->depositRequest->bank_payment_slip) }}" target="_blank">
                                                        <img src="{{ asset('storage/'.$transaction->depositRequest->bank_payment_slip) }}"
                                                            alt="Payment receipt"
                                                            class="img-thumbnail img-fluid"
                                                            style="width: 120px; height: 70px;">
                                                    </a>
                                                @else
                                                    <a href="{{ asset('storage/'.$transaction->depositRequest->bank_payment_slip) }}"
                                                    target="_blank"
                                                    class="btn btn-sm btn-outline-primary">
                                                        <i class="bx bx-file"></i> View Document
                                                    </a>
                                                @endif
                                            @elseif($transaction->depositRequest->mobile_transaction_id)
                                                <span class="badge bg-light text-dark">
                                                    {{ $transaction->depositRequest->mobile_transaction_id }}
                                                </span>
                                            @else
                                                <span class="text-muted">No document</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="border rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="text-start">
                                                        <p class="project-semi-title-3">Deposit Request</p>
                                                    </div>
                                                    <button type="button" class="d-flex align-items-center btn p-1 bg-light fs-10 text-black-1">
                                                        <p class="project-semi-title-3">
                                                            {{ number_format($transaction->depositRequest->amount ?? 0, 2) }}
                                                            <span class="fs-10 text-black-1">BDT</span>
                                                        </p>
                                                    </button>
                                                </div>
                                            </div>
                                            @can('Update WalletDeposit')
                                            <div class="d-flex align-items-center justify-content-end">
                                                @if($transaction->depositRequest)
                                                    <div class="border custom-bg-success-1 rounded custom-border-success-1 p-0 ps-2 w-48" data-bs-toggle="modal"
                                                                data-bs-target="#wallet-deposit-modal-{{ $transaction->depositRequest->id ?? '' }}">
                                                        <button type="button"
                                                                class="d-flex align-items-center btn p-0 ps-1 pe-2 fs-10 text-black-1"
                                                                >
                                                            <span class="project-semi-title-3 text-white p-1 px-0">Add to Wallet</span>
                                                        </button>
                                                    </div>
                                                @else
                                                    <span class="text-danger fs-10">Deposit request missing</span>
                                                @endif
                                            </div>
                                            @endcan
                                        </td>
                                    </tr>

                                    @if($transaction->depositRequest)
                                        @include('admin.investment.transaction.wallet-deposit.wallet-deposit-modal', [
                                            'deposit' => $transaction->depositRequest
                                        ])
                                    @endif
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
         <!--Pending Deposit & Withdraw-->
         <!--Pending Deposit & Withdraw-->
         <div class="col-xl-6">
            <div class="card flex-fill">
               <div class="card-header">
                  <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                     <h5 class="project-details-card-header-title">Running Projects</h5>
                  </div>
               </div>
               <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Project Info</th>
                                        <th>Investors</th>
                                        <th>Collected</th>
                                        <th>Goal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($runningProjects as $Project)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="#" class="text-start">
                                                <p class="project-semi-title-3 fs-14">
                                                    {{ $Project->project_name ?? 'N/A' }}
                                                </p>
                                            </a>
                                            <p class="pt-1 fs-10 m-0 p-0 fw-300 client-details-title-2">
                                                <b>ID:</b> <span class="text-dark">{{ $Project->project_code ?? 'N/A' }}</span>
                                            </p>
                                        </td>
                                        <td class="text-center">
                                            <div class=" p-0 ps-2 m-0 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3">
                                                            {{ $Project?->projectInvestment?->count() ?? 0 }}
                                                        </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class=" p-0 ps-2 m-0 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3">
                                                            {{ $Project->getTotalInvestmentAttribute() ?? 0 }}
                                                            <span class="fs-10 text-black-1">BDT</span>
                                                        </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class=" p-0 ps-2 m-0 mb-2">
                                                <div class="d-flex align-items-center justify-content-between">
                                                        <p class="project-semi-title-3">
                                                            {{ number_format($Project->investment_goal ?? 0, 2) }}
                                                            <span class="fs-10 text-black-1">BDT</span>
                                                        </p>
                                                </div>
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
         <!--Pending Deposit & Withdraw-->
      </div>
   </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function () {
        if ($('#project-donut').length > 0) {
            var totalProjects = {{ $totalProjects }};
            var activeProjects = {{ $activeProjects }};
            var inactiveProjects = {{ $inactiveProjects }};
            var activePercentage = totalProjects > 0 ? Math.round((activeProjects / totalProjects) * 100) : 0;
            var inactivePercentage = totalProjects > 0 ? Math.round((inactiveProjects / totalProjects) * 100) : 0;
            var options = {
                series: [activeProjects, inactiveProjects],
                chart: {
                    type: 'donut',
                    height: 185,
                },
                labels: ['Active', 'Inactive'],
                colors: ['#0C4B5E', '#fb6e52'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '65%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total Projects',
                                    formatter: function (w) {
                                        return totalProjects;
                                    }
                                }
                            }
                        }
                    }
                },
                stroke: {
                    lineCap: 'round',
                    show: true,
                    width: 0,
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
<!-- Investment & Disbursement Section start -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartData = @json($chartData);

        const options = {
            chart: {
                height: 230,
                type: 'bar',
                stacked: true,
                toolbar: { show: false }
            },
            colors: ['#e9593c', '#8cc052'],
            responsive: [{
                breakpoint: 480,
                options: {
                    legend: {
                        position: 'bottom',
                        offsetX: -10,
                        offsetY: 0
                    }
                }
            }],
            plotOptions: {
                bar: {
                    borderRadius: 5,
                    borderRadiusWhenStacked: 'all',
                    horizontal: false,
                    endingShape: 'rounded'
                },
            },
            series: [{
                name: 'Disbursement',
                data: chartData.disbursement.map(amount => amount / 1000) // Convert to thousands
            }, {
                name: 'Investment',
                data: chartData.investment.map(amount => amount / 1000) // Convert to thousands
            }],
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                labels: {
                    style: {
                        colors: '#6B7280',
                        fontSize: '13px',
                    }
                }
            },
            yaxis: {
                min: 0,
                labels: {
                    offsetX: -15,
                    style: {
                        colors: '#6B7280',
                        fontSize: '13px',
                    },
                    formatter: function(value) {
                        return value + "K";
                    }
                }
            },
            grid: {
                borderColor: 'transparent',
                strokeDashArray: 5,
                padding: { left: -8 },
            },
            legend: { show: false },
            dataLabels: { enabled: false },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return (val * 1000).toLocaleString() + " BDT";
                    }
                }
            },
            fill: { opacity: 1 },
        };

        const chart = new ApexCharts(
            document.querySelector("#investment-disbursement"),
            options
        );
        chart.render();
    });
</script>
<!-- Investment & Disbursement Section end -->
@endpush

