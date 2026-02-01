@extends('layouts.investor')
@section('title','Investment History')
@push('styles')
<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/investor-responsive.css">
@endpush
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title"><i class="bx bx-history"></i> Daily ROI List</h4>
                            <a href="{{ route('investor.investment-history') }}" class="btn btn-secondary">Back to All Investments</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover basic-datatables responsive-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>SL</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roiList as $roi)
                                    <tr>
                                        <td data-label="SL">{{ $loop->iteration }}</td>
                                        <td class="text-center" data-label="Date">
                                            <span class="badge bg-light text-dark">
                                                {{ \Carbon\Carbon::parse($roi->counting_date)->format('d M Y') }}
                                            </span>
                                        </td>
                                        <td class="text-center" data-label="Amount">
                                            <span class="fw-bold">{{ number_format($roi->roi_amount, 2) }} BDT</span>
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
