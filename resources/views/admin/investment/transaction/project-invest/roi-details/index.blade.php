@extends('layouts.admin')
@section('title','Project Wise ROI')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title">
                                <i class='bx bx-list-ul bx-tada'></i>
                                ROI Summary for Project: {{ $project->name }}
                            </h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover basic-datatables">
                                <thead class="bg-light">
                                    <tr>
                                        <th>SL</th>
                                        <th>Investor</th>
                                        <th>Total Investment</th>
                                        <th>Investment Count</th>
                                        <th>Total ROI</th>
                                        <th>ROI Count</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($investorSummaries as $index => $summary)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center overflow-hidden w-100">
                                                @if ($summary['investor']->image)
                                                    <img src="{{ asset('storage/'.$summary['investor']->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
                                                @else
                                                    <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
                                                @endif
                                                <div class="w-100">
                                                    <a href="#" class="text-start">
                                                        <p class="expense-title-1 mb-0"><a href="{{ route('investor.details', $summary['investor']->id) }}" class="text-dark fw-bold">{{ $summary['investor']->name ?? '' }}</a></p>
                                                    </a>
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{ $summary['investor']->investor_code ?? '' }})</span></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        {{-- <td>{{ $summary['investor']->name }}</td> --}}
                                        <td>{{ number_format($summary['total_investment'], 2) }} BDT</td>
                                        <td>{{ $summary['investment_details']->count() }}</td>
                                        <td>{{ number_format($summary['total_roi'], 2) }} BDT</td>
                                        <td>{{ $summary['roi_count'] }}</td>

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
