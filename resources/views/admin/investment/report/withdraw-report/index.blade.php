@extends('layouts.admin')
@section('title','Withdraw Report')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Withdraw Report</h4>
                   </div>
                   <form method="GET" action="{{ route('withdraw-report.index') }}">
                       <div class="row table-search-box pt-3 pb-2">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select form-control custom-input" name="status" id="statusFilter">
                                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <input type="text" name="from_date" class="form-control custom-input datepicker"
                                           value="{{ request('from_date') }}" placeholder="From Date">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <input type="text" name="to_date" class="form-control custom-input datepicker"
                                           value="{{ request('to_date') }}" placeholder="To Date">
                                </div>
                            </div>
                            <div class="col-sm-3 mt-2">
                                <button type="submit" class="btn btn-primary btn-block me-2">Filter</button>
                                <a href="{{ route('withdraw-report.index') }}" class="btn btn-secondary btn-block me-2">Reset</a>
                                @can('Pdf WithdrawReport')
                                <button type="submit" name="export" value="pdf" class="btn btn-danger btn-block">Export PDF</button>
                                @endcan
                            </div>
                        </div>
                   </form>
                </div>
                <div class="card-body">
                   <div class="table-responsive">
                       <table class="table table-bordered basic-datatables">
                            <thead class="table-light">
                                <tr>
                                    <th>Sl</th>
                                    <th>Invoice No</th>
                                    <th>Investor</th>
                                    <th>Date</th>
                                    <th>Payment Method</th>
                                    <th>Note</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($withdrawRequests as $key => $request)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $request->walletTransaction->invoice_no ?? 'N/A' }}</td>
                                        <td>
                                            <strong><a href="{{ route('investor.details', $request?->investor?->id) }}" class="text-dark fw-bold">{{$request?->investor?->name ?? '---'}}</a></strong><br>
                                            <div class="text-muted small">{{ $request->investor->investor_code }}</div>
                                        </td>
                                        <td>{{ $request->updated_at->format('d M, Y h:i A') }}</td>
                                        <td>
                                            @if($request->withdraw_media == 1)
                                                Mobile Banking
                                            @elseif($request->withdraw_media == 2)
                                                Bank Account
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            @if($request->withdraw_media == 1)
                                                <span>{{ $request->send_money_mob_number ?? 'N/A' }}</span>
                                            @elseif($request->withdraw_media == 2)
                                               <span>{{ $request->send_money_bank_info ?? 'N/A' }}</span>
                                            @endif
                                        </td>

                                        <td class="text-end">{{ number_format($request->amount, 2) }}</td>
                                        <td>
                                            @if ($request?->status)
                                            {{ ucfirst($request->status) }}
                                            @else
                                            ---
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No withdraw requests found</td>
                                    </tr>
                                @endforelse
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
@section('scripts')
<script>
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true,
            clearBtn: true
        });
    });
</script>
@endsection
