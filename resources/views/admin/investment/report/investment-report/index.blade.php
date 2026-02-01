@extends('layouts.admin')
@section('title','Investment Report')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Investment Report</h4>
                   </div>
                   <form method="GET" action="{{route('investment-report.index')}}">
                        <div class="row table-search-box pt-3 pb-2">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select form-control custom-input select2" name="project_id" id="projectFilter">
                                        <option value="all" {{ request('project_id') == 'all' ? 'selected' : '' }}>All Projects</option>
                                        @foreach ($projects as $project)
                                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                            {{ $project->project_name }} ({{ $project->project_code }})
                                        </option>

                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select form-control custom-input select2" name="investor_id" id="paymentMethod">
                                        <option value="all" {{ request('investor_id') == 'all' ? 'selected' : '' }}>All Investor</option>
                                        @foreach ($investors as $investor)
                                        <option value="{{ $investor->id }}" {{ request('investor_id') == $investor->id ? 'selected' : '' }}>
                                            {{ $investor->name }} ({{ $investor->investor_code }})
                                        </option>

                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <input type="text" name="from_date" class="form-control custom-input datepicker"
                                            value="{{ request('from_date') }}" placeholder="From Date">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <input type="text" name="to_date" class="form-control custom-input datepicker"
                                            value="{{ request('to_date') }}" placeholder="To Date">
                                </div>
                            </div>
                            <div class="col-sm-2 mt-2">
                                <button type="submit" class="btn btn-primary btn-block me-2">Filter</button>
                                <a href="{{ route('investment-report.index') }}" class="btn btn-secondary btn-block me-2">Reset</a>
                                @can('Pdf InvestmentReport')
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
                                <th>#</th>
                                <th>Invoice No</th>
                                <th>Investor</th>
                                <th class="text-center">Date</th>
                                <th class="text-end">Investment Amount</th>
                                <th class="text-center">Method</th>
                                <th>Project Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($investments as $key => $investment)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td> {{$investment?->invoice_no ?? '---'}}</td>

                                <td>
                                    <strong><a href="{{ route('investor.details', $investment?->investor?->id) }}" class="text-dark fw-bold">{{$investment?->investor?->name ?? '---'}}</a></strong><br>
                                    <div class="text-muted small">{{$investment?->investor?->investor_code ?? '---'}}</div>
                                </td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($investment?->investment_date)->format('d F, Y') }}</td>
                                <td class="text-end">{{number_format($investment->amount, 2)}}</td>
                                <td class="text-center">{{ $investment?->investment_media == 1 ? 'Invest From Wallet' : ($investment?->investment_media == 2 ? 'Invest By Payment Gateway' : 'Unknown') }}</td>
                                <td>
                                    <strong>{{$investment?->project?->project_name ?? '---'}}</strong>
                                    <div class="text-muted small">{{$investment?->project?->project_code ?? '---'}}</div>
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
