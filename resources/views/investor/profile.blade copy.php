@extends('layouts.investor')
@section('title','Investor')
@push('styles')
<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/investor-responsive.css">

<style>
    .sidebar-contact {
        display: none !important;
    }
    .select-btn-success{
        display: inline-flex;
        height: 30px;
        text-align: center;
        border-radius: 50px 25px 50px 25px;
        transition: all 0.2s ease-in-out;
        font-size: 13px;
        border: 1px dashed #686D76 !important;
        align-items: center;
        justify-content: center;
        color: rgba(52, 129, 1, 0.8) !important;
        background: rgb(52, 129, 1, .25) !important;
        padding: 5px 15px;
    }
    .select-btn-success:hover {
        background-color: rgba(52, 129, 1) !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 5px rgba(0, 0, 0, 0.15);
        color: #fff !important;
    }
    .select-btn-success i {
        margin-right: 3px;
    }
    .select-btn-success.active{
        color: #fff !important;
        background-color: rgba(52, 129, 1) !important;
        box-shadow: 0 4px 5px rgba(0, 0, 0, 0.15);
    }
</style>
@endpush
@section('content')
<div class="container">
   <div class="panel-header">
      <div class="shadow border-0 overflow-hidden">
         <!-- Header with background image -->
         <div class="position-relative profile-main-header"
            style="height: 200px; background: url('{{ asset('frontend') }}/assets/images/width-bg-1.jpg') center center / cover no-repeat;">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
            <div class="position-absolute  end-0 p-5 z-2 balance-card">
               <!-- Wallet Card with Glass Effect -->
               <div class="p-4 pb-3 rounded-4 shadow-lg"
                  style="background: #F7F7F7; backdrop-filter: blur(6px);">
                  <div class="d-flex justify-content-between align-items-center mb-5">
                     <span class="title-lg fs-18">Wallet Balance</span>
                     <span class="title-lg text-success fs-18">৳{{ number_format($investor->wallet->balance ?? 0, 2) }}</span> <!-- Dynamic -->
                  </div>
                  <!-- Action Buttons -->
                  <div class="d-flex flex-wrap gap-2">
                     <a href="{{ route('wallet-deposit') }}" class="create-btn-info">
                     <i class="bi bi-plus-circle me-1"></i>Make Deposit
                     </a>
                     <a href="{{ route('wallet-withdraw') }}" class="create-btn-success">
                     <i class="bi bi-dash-circle me-1"></i>Make Withdraw
                     </a>
                  </div>
               </div>
            </div>
            <div class="position-absolute bottom-0 start-0 d-flex align-items-center gap-3 p-4 z-2">
               @if ($investor->image)
               <img src="{{ asset('storage/' . $investor->image) }}" class="rounded-circle border border-4 border-white shadow" style="width: 85px; height: 85px; object-fit: cover;" alt="Photo">
               @else
               <img src="{{ asset('admin/assets/img/member-1.jpg') }}" class="rounded-circle border border-4 border-white shadow" style="width: 85px; height: 85px; object-fit: cover;" alt="Photo">
               @endif
               <div class="text-white position-relative d-inline-block">
                  <h3 class="title-lg fs-18 mb-2 text-white">{{ $investor->name }}
                     <span>
                     <a href="{{ route('investor.edit-profile') }}" class="action-btn-info" data-bs-toggle="tooltip" title="Edit Profile">
                     <i class='bx bx-edit fs-18'></i>
                     </a>
                     </span>
                  </h3>
                  <span class="badge bg-white text-success fw-semibold px-3 py-2 rounded-pill">
                  Investor ID: {{$investor->investor_code ?? ''}}
                  </span>
               </div>
            </div>
         </div>
      </div>
      <div class="card-header bg-white p-4 px-10">
         <div class="d-flex align-items-center justify-content-between" id="projectTabs" role="tablist">
            <button class="select-btn-success w-15 active" data-bs-toggle="tab" data-bs-target="#overview-pane" type="button" aria-selected="true" role="tab">Overview</button>
            <button class="select-btn-success w-15" data-bs-toggle="tab" data-bs-target="#tasks-pane" type="button" aria-selected="false" tabindex="-1" role="tab">Deposits</button>
            <button class="select-btn-success w-15" data-bs-toggle="tab" data-bs-target="#milestones-pane" type="button" aria-selected="false" tabindex="-1" role="tab">Wallet Recharges</button>
            <button class="select-btn-success w-15" data-bs-toggle="tab" data-bs-target="#files-pane" type="button" aria-selected="false" tabindex="-1" role="tab">Invested Project</button>
            <button class="select-btn-success w-15" data-bs-toggle="tab" data-bs-target="#bugs-pane" type="button" aria-selected="false" tabindex="-1" role="tab">Withdrawals</button>
            <button class="select-btn-success w-15" data-bs-toggle="tab" data-bs-target="#invoices-pane" type="button" aria-selected="false" tabindex="-1" role="tab">Invoices</button>
         </div>
      </div>
   </div>
   <div class="page-inner">
      <div class="row">
         <div class="col-md-4">
            <div class="card">
               <div class="card-body p-0">
                <div class="m-3 custom-border-warning-1 custom-bg-warning-100 rounded">
                    <div class="card-body p-3 pt-2 d-flex align-items-center justify-content-between">
                        <h5 class="pb-2 m-0 d-flex align-items-center justify-content-center client-main-title">
                            <i class='bx bx-pie-chart-alt-2 text-success me-2'></i>Profile Completion
                        </h5>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge custom-bg-warning-100 custom-border-warning-1 text-dark">{{ count($missingFields) }} items missing</span>
                        </div>
                    </div>

                    <div class="collapse show" id="ProfileCompletionDetails">
                        <div class="p-2 card-body client-details-inner">
                            <div class="row align-items-center">
                            <div class="col-md-6 text-center mb-4 mb-md-0">
                                <div class="position-relative d-inline-block" style="width: 120px; height: 120px;">
                                    <svg class="circular-progress" viewBox="0 0 36 36" width="120" height="120">
                                        <path class="circle-bg"
                                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                            stroke="#f3f4f6"
                                            stroke-width="3"
                                            fill="none" />
                                        <path class="circle-progress"
                                            stroke-dasharray="{{ $completionPercentage }}, 100"
                                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                            stroke="url(#progressGradient)"
                                            stroke-width="3"
                                            stroke-linecap="round"
                                            fill="none" />
                                        <defs>
                                        <linearGradient id="progressGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%" stop-color="#047634" />
                                            <stop offset="100%" stop-color="#15c15c" />
                                        </linearGradient>
                                        </defs>
                                    </svg>
                                    <div class="position-absolute top-50 start-50 translate-middle text-center">
                                        <span class="d-block fs-2 fw-bold text-dark">{{ $completionPercentage }}%</span>
                                        <span class="text-muted small">Complete</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="list-group list-group-flush">
                                    @foreach($missingFields as $field)
                                    <div class=" border-0 px-0 py-1 d-flex align-items-center custom-bg-warning-100">
                                        <div class="rounded-circle me-3">
                                        <i class='bx bx-x text-danger fs-3'></i>
                                        </div>
                                        <div class="flex-grow-1">
                                        <h6 class="mb-0 fw-3">{{ $field }}</h6>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                  <!--Personal Info-->
                  <div class="m-3 custom-border-success-1 custom-bg-success-100 rounded">
                     <div class="card-body p-3 pt-2 d-flex align-items-center justify-content-between">
                        <a class="align-items-center collapsed" data-bs-toggle="collapse" href="#InvestorInfo" role="button" aria-expanded="false" aria-controls="InvestorInfo">
                           <h5 class="pb-2 m-0 d-flex align-items-center justify-content-center client-main-title"><i class="bx bx-badge-check text-success me-1"></i>Personal Information</h5>
                        </a>
                        <a href="#" class="action-btn-info" data-bs-toggle="modal" data-bs-target="#add-investor-info" title="Edit Contact Info">
                        <i class="bx bx-edit-alt"></i>
                        </a>
                        @include('investor.add-investor-info')
                     </div>
                     <div class="collapse" id="InvestorInfo" style="">
                        <div class="p-2 card-body client-details-inner">
                           <div class="d-flex align-items-center justify-content-between">
                              <span class="title-md w-40"><i
                                 class="bx bx-phone me-1"></i>Phone Number:</span>
                              <span class="sub-title-md text-muted">{{$investor->phone?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i
                                 class="bx bx-envelope me-1"></i>Email:</span>
                              <span class="sub-title-md text-muted">{{$investor->email?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i
                                 class="bx bx-map me-1"></i>District:</span>
                              <span class="sub-title-md text-muted">{{$investor->district?->name?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i
                                 class="bx bx-map-pin me-1"></i>City/Upozila:</span>
                              <span class="sub-title-md text-muted">{{$investor->upazila?->name?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i class="bx bx-id-card me-1"></i>NID Number:</span>
                              <span class="sub-title-md text-muted">{{$investor->nid?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i class="bx bx-home me-1"></i>Address:</span>
                              <span class="sub-title-md text-muted">{{$investor->address?? '---'}}</span>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!--Personal Info-->

                  <!--Nominee Info-->
                  <div class="m-3 custom-border-info-1 custom-bg-info-100 rounded">
                     <div class="card-body p-3 pt-2 d-flex align-items-center justify-content-between">
                        <a class="align-items-center collapsed" data-bs-toggle="collapse" href="#NomineeInfo" role="button" aria-expanded="false" aria-controls="NomineeInfo">
                           <h5 class="pb-2 m-0 d-flex align-items-center justify-content-center client-main-title"><i class="bx bx-badge-check text-success me-1"></i>Nominee Information</h5>
                        </a>
                        <a href="#" class="action-btn-info" data-bs-toggle="modal" data-bs-target="#add-nominee-info" title="Edit Nominee Info">
                        <i class="bx bx-edit-alt"></i>
                        </a>
                        @include('investor.add-nominee-info')
                     </div>
                     <div class="collapse" id="NomineeInfo" style="">
                        <div class="p-2 card-body client-details-inner">
                           <div class="d-flex align-items-center justify-content-between">
                              <span class="title-md w-40"><i class="bx bx-user me-1"></i>Name:</span>
                              <span class="sub-title-md">{{$nomineeinformation->name?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i class="bx bx-rocket me-1"></i>Relation:</span>
                              <span class="sub-title-md">{{$nomineeinformation->relation?->name?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"> <i class="bx bx-phone me-1"></i> Contact Number:</span>
                              <span class="sub-title-md">{{$nomineeinformation->contact?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i class="bx bx-id-card me-1"></i>NID Number:</span>
                              <span class="sub-title-md">{{$nomineeinformation->nid?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i class="bx bx-home me-1"></i>Address:</span>
                              <span class="sub-title-md">{{$nomineeinformation->address?? '---'}}</span>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!--Nominee Info-->
                  <!--Mobile Banking Info-->
                  <div class="m-3 custom-border-warning-1 custom-bg-warning-100 rounded">
                     <div class="card-body p-3 pt-2 d-flex align-items-center justify-content-between">
                        <a class="align-items-center collapsed" data-bs-toggle="collapse" href="#MobileBanking" role="button" aria-expanded="false" aria-controls="MobileBanking">
                           <h5 class="pb-2 m-0 d-flex align-items-center justify-content-center client-main-title"><i class="bx bx-badge-check text-success me-1"></i>Mobile Banking</h5>
                        </a>
                        <a href="#" class="action-btn-info" data-bs-toggle="modal" data-bs-target="#add-mobile-banking-withdrawal-account-info" title="Edit Mobile Banking Info">
                        <i class="bx bx-edit-alt"></i>
                        </a>
                         @include('investor.mobile-banking-withdrawal-account-info')
                     </div>
                     <div class="collapse" id="MobileBanking" style="">
                        <div class="p-2 card-body client-details-inner">
                           <div class="d-flex align-items-center justify-content-between">
                              <span class="title-md w-40"><i class="bx bx-money me-1 text-muted"></i>Bkash:</span>
                              <span class="sub-title-md">{{$bankinginformation->bkash_number?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i class="bx bx-wallet me-1 text-muted"></i>Nagad:</span>
                              <span class="sub-title-md">{{$bankinginformation->nagad_number?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"> <i class="bx bx-rocket me-1 text-muted"></i>Rocket:</span>
                              <span class="sub-title-md">{{$bankinginformation->rocket_number?? '---'}}</span>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!--Mobile Banking Info-->
                  <!--Mobile Banking Info-->
                  <div class="m-3 custom-border-amit-danger-1 custom-bg-amit-danger-100 rounded">
                     <div class="card-body p-3 pt-2 d-flex align-items-center justify-content-between">
                        <a class="align-items-center collapsed" data-bs-toggle="collapse" href="#BankAccount" role="button" aria-expanded="false" aria-controls="BankAccount">
                           <h5 class="pb-2 m-0 d-flex align-items-center justify-content-center client-main-title"><i class="bx bx-badge-check text-success me-1"></i>Bank Account</h5>
                        </a>
                        <a href="#" class="action-btn-info" data-bs-toggle="modal" data-bs-target="#add-bank-withdrawal-account-info" title="Edit Bank Account Info">
                        <i class="bx bx-edit-alt"></i>
                        </a>
                         @include('investor.bank-withdrawal-account-info')
                     </div>
                     <div class="collapse" id="BankAccount" style="">
                        <div class="p-2 card-body client-details-inner">
                           <div class="d-flex align-items-center justify-content-between">
                              <span class="title-md w-40"><i class="bx bx-money me-1 text-muted"></i>Holder Name:</span>
                              <span class="sub-title-md">{{$bankinginformation->bank_account_name?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"><i class="bx bx-wallet me-1 text-muted"></i>Bank Name:</span>
                              <span class="sub-title-md">{{$bankinginformation->bank_name?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"> <i class="bx bx-home me-1 text-muted"></i>Branch:</span>
                              <span class="sub-title-md">{{$bankinginformation->branch_name?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"> <i class="bx bx-id-card me-1 text-muted"></i>Account No:</span>
                              <span class="sub-title-md">{{$bankinginformation->account_number?? '---'}}</span>
                           </div>
                           <div class="d-flex align-items-center justify-content-between mt-3">
                              <span class="title-md w-40"> <i class="bx bx-rocket me-1 text-muted"></i>Routing No:</span>
                              <span class="sub-title-md">{{$bankinginformation->routing_no?? '---'}}</span>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!--Mobile Banking Info-->

                  {{-- <!-- Bank Info Card -->
                  <div class="card shadow border-0 mb-3">
                     <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold text-secondary mb-0">Bank Information</h6>
                        <a href="#" class="text-muted fs-4" data-bs-toggle="modal" data-bs-target="#add-bank-withdrawal-account-info" title="Edit Bank Info">
                        <i class="bx bx-edit-alt"></i>
                        </a>
                        @include('investor.bank-withdrawal-account-info')
                     </div>
                     <div class="card-body ">
                        <div class="mb-2 d-flex justify-content-between">
                           <span class="fw-semibold text-dark small">
                           <i class="bx bx-user me-1 text-muted"></i>Holder Name:
                           </span>
                           <span class="text-muted small">{{$bankinginformation->bank_account_name?? '---'}}</span>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                           <span class="fw-semibold text-dark small">
                           <i class='bx bxs-bank me-1 text-muted'></i>Bank Name:
                           </span>
                           <span class="text-muted small">{{$bankinginformation->bank_name?? '---'}}</span>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                           <span class="fw-semibold text-dark small">
                           <i class="bx bx-map-pin me-1 text-muted"></i>Branch:
                           </span>
                           <span class="text-muted small">{{$bankinginformation->branch_name?? '---'}}</span>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                           <span class="fw-semibold text-dark small">
                           <i class="bx bx-id-card me-1 text-muted"></i>Account No:
                           </span>
                           <span class="text-muted small">{{$bankinginformation->account_number?? '---'}}</span>
                        </div>
                        <div class=" d-flex justify-content-between">
                           <span class="fw-semibold text-dark small">
                           <i class="bx bx-broadcast me-1 text-muted"></i>Routing No:
                           </span>
                           <span class="text-muted small">{{$bankinginformation->routing_no?? '---'}}</span>
                        </div>
                     </div>
                  </div> --}}

                  <!--Project Head-->
                  {{-- <div class="m-3 custom-border-purple-1 custom-bg-purple-100 rounded">
                     <div class="card-body p-3 pt-2">
                        <a class="align-items-center collapsed" data-bs-toggle="collapse" href="#project-head" role="button" aria-expanded="false" aria-controls="project-head">
                           <h5 class="pb-2 m-0 d-flex align-items-center justify-content-center client-main-title">Project Head<i class="bx bx-badge-check text-success ms-1"></i></h5>
                           <div class="pt-3 d-flex align-items-center overflow-hidden w-100 client-details-inner">
                              <img src="{{ asset('admin/assets/img/project-head.jpg') }}" class="rounded-circle border avatar avatar-xl border-white me-2" alt="img" style="height: 50px; width: 50px;">
                              <div>
                                 <p class="client-main-title pb-1">Md. Arif Hossain</p>
                                 <p class="m-0 project-semi-details-1 text-start">Senior Developer</p>
                                 <p class="m-0 project-semi-details-1 text-start"><i class='bx bxs-business'></i> QBit Tech</p>
                              </div>
                           </div>
                        </a>
                     </div>
                     <div class="collapse" id="project-head" style="">
                        <div class="pt-2 pb-2 card-body client-details-inner">
                           <div class="text-center">
                              <h6 class="pipeline-title-1 m-0">UPDATE PROJECT HEAD</h6>
                           </div>
                           <form>
                              <div class="form-group pt-2">
                                 <select class="form-select form-control custom-input" id="defaultSelect" placeholder="Status">
                                    <option>Md. Arif Hossen</option>
                                    <option>Amit Roy</option>
                                 </select>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div> --}}
                  <!--Project Head-->
               </div>
            </div>
         </div>
         <div class="col-md-8">
            <div class="tab-content">
               <div class="tab-pane fade show active" id="overview-pane" role="tabpanel">

               </div>
               <div class="tab-pane fade" id="tasks-pane" role="tabpanel">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">Deposits<i class="bx bx-badge-check text-success ms-1"></i></h5>
                      </div>
                      <div class="table-responsive px-2 pb-2"  style="max-height: 457px; overflow-y: auto;">
                     <table id="tasks-table" class="display table table-striped table-hover responsive-table">
                        <thead class="table-primary">
                           <tr>
                              <th style="width:5%;">#</th>
                              <th>Transaction ID</th>
                              <th>Deposit Amount</th>
                              <th>Deposit Date</th>
                              <th>Time</th>
                              <th>Status</th>
                              <th class="text-center">Invoice</th>
                           </tr>
                        </thead>
                        <tbody>
                           @if ($investor?->wallet)
                            @foreach ($investor?->wallet?->walletTransactions->where('type', 'deposit')->sortByDesc('created_at')->take(20) as $transaction)
                            <tr>
                                <td data-label="SL">{{ $loop->iteration }}</td>
                                <td data-label="Transaction ID"><p class="link-m">{{ $transaction->trx_id }}</p></td>
                                <td data-label="Deposit Amount"><p class="title-md">৳{{ $transaction->amount }}</p></td>
                                <td data-label="Deposit Date"><p class="sub-title-xs">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</p></td>
                                <td data-label="Time"><p class="sub-title-xs">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</p></td>
                                <td class="text-center" data-label="Status">
                                    @if($transaction?->depositRequest?->status == 'pending')
                                    <span class="qbit-badge-warning">Pending</span>
                                    @elseif($transaction?->depositRequest?->status == 'approved')
                                    <span class="qbit-badge-success">Approved</span>
                                    @elseif($transaction?->depositRequest?->status == 'rejected')
                                    <span class="qbit-badge--danger">Rejected</span>
                                    @endif
                                </td>
                                <td class="text-center" data-label="Invoice">
                                    <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}" class="action-btn-info me-1" title="Print/View"><i class="bx bx-printer"></i></a>
                                    <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}" download class="action-btn-success"  title="Download"><i class="bx bx-download"></i></a>
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                     </table>
                  </div>
                  </div>
               </div>
               <div class="tab-pane fade" id="milestones-pane" role="tabpanel">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">Recharges<i class="bx bx-badge-check text-success ms-1"></i></h5>
                      </div>
                      <div class="table-responsive px-2 pb-2"  style="max-height: 600px; overflow-y: auto;">
                        <table class="table table-bordered table-hover align-middle small responsive-table">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Transaction ID</th>
                                    <th>Amount</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Time</th>
                                    <th class="text-center">Recharged By</th>
                                    <th>Invoice</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @if ($investor?->wallet)
                                @foreach ($investor?->wallet?->walletTransactions->where('type', 'recharge')->sortByDesc('created_at')->take(20) as $transaction)
                                <tr>
                                    <td data-lable="SL"><p class="link-md">{{ $loop->iteration }}</p></td>
                                    <td data-lable="Transaction ID"><p class="link-md">{{ $transaction->trx_id }}</p></td>
                                    <td data-lable="Amount"><p class="title-md">৳{{ $transaction->amount }}</p></td>
                                    <td data-label="Date" class="text-center"><p class="sub-title-xs">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</p></td>
                                    <td data-label="Time" class="text-center"><p class="sub-title-xs">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</p></td>
                                    <td data-label="Recharged By" class="text-center"><p class="title-md">{{ $transaction?->recharge?->rechargeBy?->name }}</td>
                                    <td class="text-center">
                                        <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}" class="action-btn-info me-1" title="Print/View"><i class="bx bx-printer"></i></a>
                                        <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}" download class="action-btn-success"  title="Download"><i class="bx bx-download"></i></a>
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
                  <div class="card">
                      <div class="card-header">
                          <h5 class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">Invested Projects<i class="bx bx-badge-check text-success ms-1"></i></h5>
                      </div>
                      <div class="table-responsive px-2 pb-2"  style="max-height: 600px; overflow-y: auto;">
                     <table id="tasks-table" class="display table table-striped table-hover responsive-table">
                        <thead class="table-primary">
                           <tr>
                              <th style="width:5%;">#</th>
                              <th>Project</th>
                              <th>Invested Amount</th>
                              <th>Invested On</th>
                              <th>Project Started</th>
                              <th>Status</th>
                              <th class="text-center">Options</th>
                           </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects as $project)
                           <tr data-task-id="1">
                              <td data-lable="SL">1</td>
                              <td data-lable="Project">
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
                              <td class="text-center" data-lable="Invested Amount">
                                 <p class="title-md">৳ {{ number_format($project?->projectInvestment->where('investor_id', auth()->id())->sum('amount'),2) }}</p>
                              </td>
                              <td data-lable="Invested On">
                                 <p class="sub-title-xs">10 May 2025</p>
                              </td>
                              <td data-lable="Project Started">
                                 <p class="sub-title-xs text-success">{{ \Carbon\Carbon::parse($project->project_start_date)->timezone('Asia/Dhaka')->format('d M, Y') }}</p>
                              </td>
                              <td data-lable="Status" class="text-center"><span class="qbit-badge-success"><i class="bx bx-checkbox-square"></i>{{ $project->status ? 'Running' : 'Inactive' }}</span></td>
                              <td class="text-center">
                                 <a href="#" class="action-btn-success me-1" data-bs-toggle="modal" data-bs-target="#clientDetailsModal" title="View"><i class="bx bx-show-alt"></i></a>
                              </td>
                           </tr>
                           @endforeach
                            @foreach ($projects->take(20) as $project)
                            <tr data-task-id="1">
                                <td data-lable="SL">{{ $loop->iteration }}</td>
                                <td data-lable="Project">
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
                                <td class="text-center" data-lable="Invested Amount">
                                    <p class="title-md">৳ {{ number_format($project->projectInvestment->where('investor_id', auth()->id())->sum('amount'),2) }}</p>
                                </td>
                                <td data-lable="Invested On">
                                    <p class="sub-title-xs">10 May 2025</p>
                                </td>
                                <td data-lable="Project Started">
                                    <p class="sub-title-xs text-success">{{ \Carbon\Carbon::parse($project->project_start_date)->timezone('Asia/Dhaka')->format('d M, Y') }}</p>
                                </td>
                                <td class="text-center" data-lable="Status"><span class="qbit-badge-success"><i class="bx bx-checkbox-square"></i>{{ $project->status ? 'Running' : 'Inactive' }}</span></td>
                                <td class="text-center">
                                    <a href="{{ route('investor.project-details', $project->slug) }}" class="action-btn-success me-1" title="View"><i class="bx bx-show-alt"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                     </table>
                  </div>
                  </div>
               </div>
               <div class="tab-pane fade" id="bugs-pane" role="tabpanel">
                  <div class="card">
                      <div class="card-header">
                          <h5 class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">Withdraws<i class="bx bx-badge-check text-success ms-1"></i></h5>
                      </div>
                      <div class="table-responsive px-2 pb-2"  style="max-height: 600px; overflow-y: auto;">
                            <table class="table table-bordered table-hover small text-center responsive-table">
                                <thead class="table-warning">
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($investor?->wallet)
                                    @foreach ($investor?->wallet?->walletTransactions->where('type', 'withdraw')->sortByDesc('created_at')->take(10) as $transaction)
                                    <tr>
                                        <td data-label="Transaction ID"><p class="link-md">{{ $transaction->trx_id }}</p></td>
                                        <td data-label="Amount"><p class="title-md">৳{{ $transaction->amount }}</p></td>
                                        <td data-label="Date"><p class="sub-title-xs">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</p></td>
                                        <td data-label="Time"><p class="sub-title-xs">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</p></td>
                                        <td data-label="Status">
                                            @if($transaction?->withdrawRequest?->status == 'pending')
                                            <span class="qbit-badge-warning">Pending</span>
                                            @elseif($transaction?->withdrawRequest?->status == 'approved')
                                            <span class="qbit-badge-success">Approved</span>
                                            @elseif($transaction?->withdrawRequest?->status == 'rejected')
                                            <span class="qbit-badge-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td data-label="Action">
                                            <button class="action-btn-info me-1" title="View Invoice"><i class='bx bx-printer' ></i></button>
                                            <button class="action-btn-success" title="Download Invoice"><i class='bx bx-download' ></i></button>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
               </div>
               <div class="tab-pane fade" id="invoices-pane" role="tabpanel">
                <div class="card">
                      <div class="card-header">
                          <h5 class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">Invoices<i class="bx bx-badge-check text-success ms-1"></i></h5>
                      </div>
                      <div class="table-responsive px-2 pb-2" style="max-height: 600px; overflow-y: auto;">
                         <table class="display table table-striped table-hover responsive-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Transaction ID</th>
                                    <th>Transaction Type</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th class="text-center">Status</th>
                                    <th>Invoice</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($investor?->wallet)
                                @foreach ($investor?->wallet?->walletTransactions->sortByDesc('created_at')->take(20) as $transaction)
                                <tr>
                                    <td data-label="SL"><p class="link-md">{{ $loop->iteration }}</p></td>
                                    <td data-label="Transaction ID"><p class="link-md">{{ $transaction->trx_id }}</p></td>
                                    <td data-label="Transaction Type"><p class="link-md">{{ ucwords(str_replace('_', ' ', $transaction->type)) }}</p></td>
                                    <td data-label="Amount"><p class="title-md">৳{{ $transaction->amount }}</p></td>
                                    <td data-label="Date"><p class="sub-title-xs">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</p></td>
                                    <td data-label="Time"><p class="sub-title-xs">{{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</p></td>
                                    <td class="text-center" data-label="Status">
                                        @if($transaction?->withdrawRequest?->status == 'pending')
                                        <span class="qbit-badge-warning">Pending</span>
                                        @elseif($transaction?->withdrawRequest?->status == 'approved')
                                        <span class="qbit-badge-success">Approved</span>
                                        @elseif($transaction?->withdrawRequest?->status == 'rejected')
                                        <span class="qbit-badge-danger">Rejected</span>
                                        @elseif($transaction?->depositRequest?->status == 'pending')
                                        <span class="qbit-badge-warning">Pending</span>
                                        @elseif($transaction?->depositRequest?->status == 'approved')
                                        <span class="qbit-badge-success">Approved</span>
                                        @elseif($transaction?->depositRequest?->status == 'rejected')
                                        <span class="qbit-badge--danger">Rejected</span>
                                        @elseif ($transaction?->type == 'recharge')
                                        <span class="qbit-badge-info">Recharged</span>
                                        @elseif ($transaction?->type == 'investment')
                                        <span class="qbit-badge-success">Invested</span>
                                        @else
                                        ---
                                        @endif
                                    </td>
                                    <td data-label="Invoice">
                                        <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}" class="action-btn-info me-1" title="Print/View"><i class="bx bx-printer"></i></a>
                                        <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}" download class="action-btn-success"  title="Download"><i class="bx bx-download"></i></a>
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
      <div class="col-md-4">

    </div>

   </div>
</div>
@endsection
@push('styles')
<style>
   .circular-progress {
   transform: rotate(-90deg);
   }
   .circle-bg {
   fill: none;
   stroke: #f3f4f6;
   stroke-width: 3;
   }
   .circle-progress {
   fill: none;
   stroke-width: 3;
   stroke-linecap: round;
   animation: progress 1.5s ease-in-out forwards;
   }
   @keyframes progress {
   0% {
   stroke-dasharray: 0, 100;
   }
   }
   .list-group-item {
   transition: all 0.3s ease;
   }
   .list-group-item:hover {
   background-color: #f9fafb;
   transform: translateX(2px);
   }
</style>
@endpush
