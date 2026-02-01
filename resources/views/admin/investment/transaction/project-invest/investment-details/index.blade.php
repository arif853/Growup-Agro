@extends('layouts.admin')
@section('title','Project Wise Investments')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Project Wise Investments</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover basic-datatables">
                                <thead class="bg-light">
                                    <tr>
                                        <th>SL</th>
                                        <th>Investor</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Invoice No</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($investments as $investment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center overflow-hidden w-100">
                                                @if (optional($investment->investor)->image)
                                                    <img src="{{ asset('storage/'.optional($investment->investor)->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
                                                @else
                                                    <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
                                                @endif
                                                <div class="w-100">
                                                    <a href="#" class="text-start">
                                                        <p class="expense-title-1 mb-0"><a href="{{ route('investor.details', $investment->investor->id) }}" class="text-dark fw-bold">{{ optional($investment->investor)->name ?? '' }}</a></p>
                                                    </a>
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{ optional($investment->investor)->investor_code ?? '' }})</span></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($investment->amount, 2) }} BDT</td>
                                        <td>{{ \Carbon\Carbon::parse($investment->investment_date)->format('d M Y') }}</td>
                                        <td>{{ $investment->invoice_no }}</td>
                                        <td>
                                            @can('Pdf ProjectInvest')
                                            <a href="{{ $investment?->invoice_no ? route('invoice.pdf', $investment->invoice_no) : 'javascript:void(0)' }}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
                                            <a href="{{ $investment?->invoice_no ? route('invoice.pdf', $investment->invoice_no) : 'javascript:void(0)' }}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
                                            @endcan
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
