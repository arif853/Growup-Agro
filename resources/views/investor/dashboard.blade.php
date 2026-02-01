@extends('layouts.investor')
@section('title', 'Investor Dashboard')
@section('content')
    <div class="container">
        <div class="page-inner ms-lg-0">
            <!-- Welcome Wrap -->
            <div class="card mb-2">
                <div class="card-body d-flex align-items-center justify-content-between flex-wrap p-3">
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-xl flex-shrink-0">
                            @if (Auth::user()->image)
                                <img src="{{ asset('storage/' . Auth::user()->image) }}" class="rounded-circle" alt="img">
                            @else
                                <img src="{{ asset('admin/assets/img/member-1.jpg') }}" class="rounded-circle"
                                    alt="img">
                            @endif
                        </span>
                        <div class="ms-3">
                            <h3 class="mb-2 qbit-card-title-lg">Welcome, {{ Auth::user()->name }}</h3>
                            <div class="pt-1 d-flex align-items-center justify-content-between">
                                <a class="create-btn-success p-1 px-3 h-auto" href="{{ route('investor.profile') }}">View
                                    Full
                                    Profile</a>
                                <a href="{{ route('investor.edit-profile') }}" class="action-btn-success"><i
                                        class="bx bxs-edit"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-wrap">
                        <a href="{{ route('wallet-deposit') }}" class="create-btn-success me-4 px-4">
                            <i class='bx bx-log-in-circle me-1'></i>Deposit
                        </a>
                        <a href="{{ route('wallet-withdraw') }}" class="create-btn-info px-4">
                            <i class='bx bx-log-out-circle me-1'></i>Withdraw
                        </a>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-start" id="projectTabs" role="tablist">

                                <button class="select-btn-info me-3 w-15 active" data-bs-toggle="tab" data-bs-target="#tasks-pane"
                                    type="button">Invested Project</button>
                                <button class="select-btn-info me-3 w-15" data-bs-toggle="tab" data-bs-target="#milestones-pane"
                                    type="button">Deposits</button>
                                <button class="select-btn-info me-3 w-15" data-bs-toggle="tab" data-bs-target="#files-pane"
                                    type="button">Withdrawals</button>
                                <button class="select-btn-info me-3 w-15" data-bs-toggle="tab" data-bs-target="#Wallet-pane"
                                    type="button">Wallet Recharges</button>
                                <button class="select-btn-info me-3 w-15" data-bs-toggle="tab" data-bs-target="#invoices-pane"
                                    type="button">Invoices</button>
                            </div>
                        </div>
                        <div class="card-body bg-light pt-0">
                            <div class="tab-content">

                                <div class="tab-pane fade show active" id="tasks-pane" role="tabpanel">
                                    <div class="card-header project-details-card-header p-2 px-3 bg-white">
                                        <div class="d-flex align-items-center">
                                            <h4 class="project-details-card-header-title mb-0">
                                                <i class='bx bx-purchase-tag-alt bx-tada'></i> Invested Projects list
                                            </h4>
                                        </div>
                                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 mt-4">

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-success-10 text-center rounded-2">
                            <div class="ripple-success d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-green-50 text-white rounded-1 mt-2">
                                <i class="bx bx-trending-up fs-20"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Today's Income</span>
                        <h3 class="qb-title-17-600 m-0">
                           5,500.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-success-10 text-center rounded-2">
                            <div class="ripple-success d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-success-50 text-white rounded-1 mt-2">
                                <i class='bx bx-line-chart fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Income</span>
                        <h3 class="qb-title-17-600 m-0">
                            250,730.50 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-success-10 text-center rounded-2">
                            <div class="ripple-purple d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-base-50 text-white rounded-1 mt-2">
                                <i class='bx bx-link-external fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Investment</span>
                        <h3 class="qb-title-17-600 m-0">
                            1,500,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-success-10 text-center rounded-2">
                            <div class="ripple-primary d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-primary-50 text-white rounded-1 mt-2">
                                <i class='bx bxs-leaf fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Invested Projects</span>
                        <h3 class="qb-title-17-600 m-0">
                            28
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-success-10 text-center rounded-2">
                            <div class="ripple-warning d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-orange-50 text-white rounded-1 mt-2">
                                <i class='bx bx-download fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Withdraw</span>
                        <h3 class="qb-title-17-600 m-0">
                           85,200.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                                                    {{-- <th>Actions</th> --}}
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
                                                                    <p class="mb-0">{{ $project->project_name }}</p>
                                                                    <small>Category:
                                                                        <b>{{ $project?->projectCategory?->project_category_name }}</b></small><br>
                                                                    <small>ID: <b>{{ $project->project_code }}</b></small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>৳
                                                            {{ number_format($project->projectInvestment->where('investor_id', $investor->id)->sum('amount'), 2) }}
                                                        </td>
                                                        <td>
                                                            Start Date: <span>
                                                                {{ \Carbon\Carbon::parse($project->project_start_date)->timezone('Asia/Dhaka')->format('d M, Y') }}</span><br>
                                                            Maturity Date: <span>
                                                                {{ \Carbon\Carbon::parse($project->project_end_date)->timezone('Asia/Dhaka')->format('d M, Y') }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if ($project->status)
                                                                <span class="badge bg-success">Running</span>
                                                            @else
                                                                <span class="badge bg-danger">Closed</span>
                                                            @endif
                                                        </td>
                                                        {{-- <td>
                                                            <a href="{{route('invoice.pdf', $investment?->invoice_no??0)}}" class="btn btn btn-outline-secondary"><i
                                                                    class="bx bx-show"></i>
                                                            </a>
                                                        </td> --}}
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
                                        </div>
                                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 mt-4">

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-success-10 text-center rounded-2">
                            <div class="ripple-success d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-green-50 text-white rounded-1 mt-2">
                                <i class='bx bxs-wallet fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Deposit</span>
                        <h3 class="qb-title-17-600 m-0">
                           1,250,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-warning-10 text-center rounded-2">
                            <div class="ripple-warning d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-orange-50 text-white rounded-1 mt-2">
                                <i class='bx bx-time-five fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Pending Deposit</span>
                        <h3 class="qb-title-17-600 m-0">
                            75,500.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-info-10 text-center rounded-2">
                            <div class="ripple-info d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-info-50 text-white rounded-1 mt-2">
                                <i class='bx bx-buildings fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Office Deposit</span>
                        <h3 class="qb-title-17-600 m-0">
                            320,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-primary-10 text-center rounded-2">
                            <div class="ripple-primary d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-primary-50 text-white rounded-1 mt-2">
                                <i class='bx bxs-bank fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Bank Deposit</span>
                        <h3 class="qb-title-17-600 m-0">
                            650,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-purple-10 text-center rounded-2">
                            <div class="ripple-purple d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-purple-50 text-white rounded-1 mt-2">
                                <i class='bx bxs-credit-card-front fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Payment Gateway</span>
                        <h3 class="qb-title-17-600 m-0">
                           280,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                                                                    <span>Date:
                                                                        {{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</span><br>
                                                                    <span>Time:
                                                                        {{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</span>
                                                                </td>
                                                                <td>
                                                                    @if ($transaction?->depositRequest?->status == 'pending')
                                                                        <span class="badge badge-warning">Pending</span>
                                                                    @elseif($transaction?->depositRequest?->status == 'approved')
                                                                        <span class="badge badge-success">Approved</span>
                                                                    @elseif($transaction?->depositRequest?->status == 'rejected')
                                                                        <span class="badge badge-danger">Rejected</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('invoice.pdf', $transaction?->invoice_no ?? 0) }}"
                                                                        class="action-btn-info me-2" title="View Invoice"><i
                                                                            class='bx bx-printer'></i></a>
                                                                    <a href="{{ route('invoice.pdf', $transaction?->invoice_no ?? 0) }}"
                                                                        download="invoice" class="action-btn-secondary me-2"
                                                                        title="Download Invoice"><i
                                                                            class='bx bx-download'></i></a>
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
                                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 mt-4">

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-warning-10 text-center rounded-2">
                            <div class="ripple-warning d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-orange-50 text-white rounded-1 mt-2">
                                <i class='bx bx-download fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Withdraw</span>
                        <h3 class="qb-title-17-600 m-0">
                           85,200.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-info-10 text-center rounded-2">
                            <div class="ripple-info d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-info-50 text-white rounded-1 mt-2">
                                <i class='bx bx-loader-circle fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Pending Request</span>
                        <h3 class="qb-title-17-600 m-0">
                            15,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-danger-10 text-center rounded-2">
                            <div class="ripple-danger d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-danger-50 text-white rounded-1 mt-2">
                                <i class='bx bx-x-circle fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Rejected</span>
                        <h3 class="qb-title-17-600 m-0">
                            5,500.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-success-10 text-center rounded-2">
                            <div class="ripple-success d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-green-50 text-white rounded-1 mt-2">
                                <i class='bx bxs-mobile fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">MFS Withdraw</span>
                        <h3 class="qb-title-17-600 m-0">
                            40,200.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-primary-10 text-center rounded-2">
                            <div class="ripple-primary d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-primary-50 text-white rounded-1 mt-2">
                                <i class='bx bxs-bank fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Bank Withdraw</span>
                        <h3 class="qb-title-17-600 m-0">
                           45,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
                                    </div>
                                    <div class="table-responsive">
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
                                                                <span>Date:
                                                                    {{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}</span><br>
                                                                <span> Time:
                                                                    {{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</span>
                                                            </td>
                                                            <td>
                                                                @if ($transaction?->withdrawRequest?->status == 'pending')
                                                                    <span class="badge badge-warning">Pending</span>
                                                                @elseif($transaction?->withdrawRequest?->status == 'approved')
                                                                    <span class="badge badge-success">Approved</span>
                                                                @elseif($transaction?->withdrawRequest?->status == 'rejected')
                                                                    <span class="badge badge-danger">Rejected</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('invoice.pdf', $transaction?->invoice_no ?? 0) }}"
                                                                    class="action-btn-info me-2" title="View Invoice"><i
                                                                        class='bx bx-printer'></i></a>
                                                                <a href="{{ route('invoice.pdf', $transaction?->invoice_no ?? 0) }}"
                                                                    download class="action-btn-secondary"
                                                                    title="Download Invoice"><i class='bx bx-download'></i></a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="Wallet-pane" role="tabpanel">
                                    <div class="card-header project-details-card-header p-2 px-3 bg-white">
                                        <div class="d-flex align-items-center">
                                            <h4 class="project-details-card-header-title mb-0">
                                                <i class='bx bx-purchase-tag-alt bx-tada'></i> Wallet Recharges
                                            </h4>

                                        </div>
                                    </div>
                                    <div class="table-responsive">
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
                                                            <td data-lable="SL">
                                                                <p class="link-md">{{ $loop->iteration }}</p>
                                                            </td>
                                                            <td data-lable="Transaction ID">
                                                                <p class="link-md">{{ $transaction->trx_id }}</p>
                                                            </td>
                                                            <td data-lable="Amount">
                                                                <p class="title-md">৳{{ $transaction->amount }}</p>
                                                            </td>
                                                            <td data-label="Date" class="text-center">
                                                                <p class="sub-title-xs">
                                                                    {{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}
                                                                </p>
                                                            </td>
                                                            <td data-label="Time" class="text-center">
                                                                <p class="sub-title-xs">
                                                                    {{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}
                                                                </p>
                                                            </td>
                                                            <td data-label="Recharged By" class="text-center">
                                                                <p class="title-md">
                                                                    {{ $transaction?->recharge?->rechargeBy?->name }}
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}"
                                                                    class="action-btn-info me-1" title="Print/View"><i
                                                                        class="bx bx-printer"></i></a>
                                                                <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}"
                                                                    download class="action-btn-success" title="Download"><i
                                                                        class="bx bx-download"></i></a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="invoices-pane" role="tabpanel">
                                    <div class="card-header project-details-card-header p-2 px-3 bg-white">
                                        <div class="d-flex align-items-center">
                                            <h4 class="project-details-card-header-title mb-0">
                                                <i class='bx bx-purchase-tag-alt bx-tada'></i> Invoices
                                            </h4>

                                        </div>
                                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 mt-4">

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-success-10 text-center rounded-2">
                            <div class="ripple-success d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-green-50 text-white rounded-1 mt-2">
                                <i class='bx bxs-bar-chart-alt-2 fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Project Investment</span>
                        <h3 class="qb-title-17-600 m-0">
                           2,500,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-purple-10 text-center rounded-2">
                            <div class="ripple-purple d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-purple-50 text-white rounded-1 mt-2">
                                <i class='bx bx-list-check fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Invested Project</span>
                        <h3 class="qb-title-17-600 m-0">
                            42
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-warning-10 text-center rounded-2">
                            <div class="ripple-warning d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-orange-50 text-white rounded-1 mt-2">
                                <i class='bx bx-trending-up fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total ROI Received</span>
                        <h3 class="qb-title-17-600 m-0">
                            350,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-primary-10 text-center rounded-2">
                            <div class="ripple-primary d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-primary-50 text-white rounded-1 mt-2">
                                <i class='bx bxs-wallet fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Capital Return</span>
                        <h3 class="qb-title-17-600 m-0">
                            1,800,000.00 <span class="sub-title-sm">BDT</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card mb-3">
            <div class="card-body bg-white p-2 rounded-2">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="d-inline-block h-50px w-50px qb-bg-info-10 text-center rounded-2">
                            <div class="ripple-info d-inline-flex justify-content-center align-items-center h-30px w-30px qb-bg-info-50 text-white rounded-1 mt-2">
                                <i class='bx bx-briefcase-alt-2 fs-20'></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <span class="qb-title-12-400">Total Project</span>
                        <h3 class="qb-title-17-600 m-0">
                           150
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
                                    </div>
                                    <div class="table-responsive">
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
                                                            <td data-label="SL">
                                                                <p class="link-md">{{ $loop->iteration }}</p>
                                                            </td>
                                                            <td data-label="Transaction ID">
                                                                <p class="link-md">{{ $transaction->trx_id }}</p>
                                                            </td>
                                                            <td data-label="Transaction Type">
                                                                <p class="link-md">
                                                                    {{ ucwords(str_replace('_', ' ', $transaction->type)) }}
                                                                </p>
                                                            </td>
                                                            <td data-label="Amount">
                                                                <p class="title-md">৳{{ $transaction->amount }}</p>
                                                            </td>
                                                            <td data-label="Date">
                                                                <p class="sub-title-xs">
                                                                    {{ $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y') }}
                                                                </p>
                                                            </td>
                                                            <td data-label="Time">
                                                                <p class="sub-title-xs">
                                                                    {{ $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A') }}
                                                                </p>
                                                            </td>
                                                            <td class="text-center" data-label="Status">
                                                                @if ($transaction?->withdrawRequest?->status == 'pending')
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
                                                                <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}"
                                                                    class="action-btn-info me-1" title="Print/View"><i
                                                                        class="bx bx-printer"></i></a>
                                                                <a href="{{ $transaction->invoice_no ? route('invoice.pdf', $transaction->invoice_no) : 'javascript:void(0)' }}"
                                                                    download class="action-btn-success" title="Download"><i
                                                                        class="bx bx-download"></i></a>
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

            <div class="row">
                <!-- Recent Transactions -->
                <div class="col-xl-4 col-sm-12 col-md-12">
                    <div class="card flex-fill mb-0">
                        <div class="card-header">
                            <h5 class="qbit-card-title-lg">Recent Transactions</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th class="text-end">Amount</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($transactions as $transaction)
                                            <tr>
                                                <td>{{ $transaction->created_at->format('d M, Y') }}</td>
                                                <td>
                                                    @php
                                                        $typeLabels = [
                                                            'recharge' => 'Recharge',
                                                            'deposit' => 'Deposit',
                                                            'withdraw' => 'Withdraw',
                                                            'investment' => 'Investment',
                                                            'project_roi' => 'ROI',
                                                            'project_capital_back_to_wallet' => 'Capital back',
                                                        ];
                                                    @endphp
                                                    {{ $typeLabels[$transaction->type] ?? ucfirst($transaction->type) }}
                                                </td>
                                                <td class="text-end">{{ number_format($transaction->amount, 2) }}</td>
                                                <td class="text-center">
                                                    @if ($transaction->deposit_request_id)
                                                        @if (strtolower($transaction->depositRequest->status) == 'pending')
                                                            <span class="badge bg-warning">Pending</span>
                                                        @elseif(strtolower($transaction->depositRequest->status) == 'completed')
                                                            <span class="badge bg-success">Completed</span>
                                                        @elseif(strtolower($transaction->depositRequest->status) == 'rejected')
                                                            <span class="badge bg-danger">Rejected</span>
                                                        @elseif(strtolower($transaction->depositRequest->status) == 'approved')
                                                            <span class="badge bg-success">Approved</span>
                                                        @endif
                                                    @elseif($transaction->recharge_id)
                                                        <span class="badge bg-success">Completed</span>
                                                    @elseif($transaction->withdraw_request_id)
                                                        @if (strtolower($transaction->withdrawRequest->status) == 'pending')
                                                            <span class="badge bg-warning">Pending</span>
                                                        @elseif(strtolower($transaction->withdrawRequest->status) == 'completed')
                                                            <span class="badge bg-success">Completed</span>
                                                        @elseif(strtolower($transaction->withdrawRequest->status) == 'rejected')
                                                            <span class="badge bg-danger">Rejected</span>
                                                        @elseif(strtolower($transaction->withdrawRequest->status) == 'approved')
                                                            <span class="badge bg-success">Approved</span>
                                                        @endif
                                                    @elseif($transaction->type == 'investment')
                                                        <span class="badge bg-success">Invested</span>
                                                    @else
                                                        ---
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-sm-12 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="qbit-card-title-lg mb-0"><i class="bx bx-wallet"></i> Investment History</h4>
                        </div>
                        <div class="card-body ">
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table id="repaymentsTable" class="display table table-hover ">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Project</th>
                                            <th>Investment Date</th>
                                            <th>Project Duration</th>
                                            <th class="text-end">Invested Amount</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($investments as $investment)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <span
                                                        class="expense-title-1">{{ $investment?->project?->project_name }}</span>
                                                    <p class="sub-title-sm">Project Code:
                                                        {{ $investment?->project?->project_code }}</p>
                                                </td>
                                                <td>
                                                    <p class="title-sm">
                                                        {{ \Carbon\Carbon::parse($investment->investment_date)->format('d M, Y') }}
                                                    </p>

                                                </td>
                                                <td>
                                                    <p class="title-sm">
                                                        {{ $investment?->project?->project_duration_actual ?? 0 }} Days
                                                    </p>
                                                    <p class="title-sm">
                                                        End Date:
                                                        {{ \Carbon\Carbon::parse($investment->project?->project_end_date)->format('d M, Y') }}
                                                    </p>
                                                </td>
                                                <td class="text-end">
                                                    <p class="title-md">{{ number_format($investment->amount, 2) }} <span
                                                            class="sub-title-xxs">BDT</span></p>
                                                </td>
                                                <td class="text-center">
                                                    <span
                                                        class="{{ $investment?->project?->project_end_date > Carbon\Carbon::now() ? 'qbit-badge-success' : 'qbit-badge-danger' }}">
                                                        <i class="bx bx-checkbox-square"></i>
                                                        {{ $investment?->project?->project_end_date > Carbon\Carbon::now() ? 'Running' : 'Matured' }}
                                                    </span>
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

@push('scripts')
    <script>
        $(document).ready(function() {


        });
    </script>
@endpush
