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
                            <h4 class="card-title"><i class="bx bx-history"></i> Investment History - {{ $project->project_name }}</h4>
                            <a href="{{ route('investor.investment-history') }}" class="btn btn-secondary">Back to All Investments</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover basic-datatables responsive-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Project</th>
                                        <th class="text-center">Investment</th>
                                        <th class="text-center">Invoice No</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($investments as $investment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td data-label="Project">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('storage/'.$project->image) }}"
                                                     class="img-fluid img-thumbnail p-0 me-2" width="60" style="border-radius: 5px" alt="{{ $project->project_name }}">
                                                <div>
                                                    <h6 class="mb-0">{{ $project->project_name }}</h6>
                                                    <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>Category:</b> <span class="text-dark">({{$project?->projectCategory?->project_category_name}})</span></p>
                                                    <p class="fs-12 m-0 p-0 fw-300 client-details-title-2"><b>Project ID:</b> <span class="text-dark">({{$project->project_code}})</span></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center" data-label="Investment">
                                            <div class="d-flex flex-column">
                                                <strong>{{ number_format($investment->amount, 2) }} BDT</strong>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($investment->investment_date)->format('d M Y') }}
                                                </small>
                                            </div>
                                        </td>
                                        <td class="text-center" data-label="Invoice No">
                                            <small><i class='bx bx-receipt'></i> {{ $investment->invoice_no ?? 'N/A' }}</small>
                                        </td>
                                        <td class="text-center" data-label="Actions">
                                            @if($investment->invoice_no)
                                            <a href="{{route('invoice.pdf', $investment?->invoice_no??0)}}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
                                            <a href="{{route('invoice.pdf', $investment?->invoice_no??0)}}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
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
        </div>
    </div>
</div>
@endsection
