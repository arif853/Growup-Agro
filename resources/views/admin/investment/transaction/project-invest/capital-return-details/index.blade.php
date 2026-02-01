@extends('layouts.admin')
@section('title','Project Wise Capital Return')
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
                                Projectwise Capital Return
                            </h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover basic-datatables">
                                <table class="table table-hover basic-datatables">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>SL</th>
                                            <th>Investor</th>
                                            <th>Total Capital Return</th>
                                            <th>Investment Amount</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($investments as $investorId => $investmentGroup)
                                        @php
                                            $investor = $investmentGroup->first()->investor;
                                            $totalInvestment = $investmentGroup->sum('amount');
                                            $capitalReturn = $capitalReturns->firstWhere('investor_id', $investorId);
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($investor->image)
                                                        <img src="{{ asset('storage/'.$investor->image) }}" class="rounded-circle avatar-xs me-2" alt="investor">
                                                    @else
                                                        <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded-circle avatar-xs me-2" alt="investor">
                                                    @endif
                                                    <div>
                                                        <p class="mb-0"><a href="{{ route('investor.details', $investor->id) }}" class="text-dark fw-bold">{{ $investor->name }}</a></p>
                                                        <small class="text-muted">ID: {{ $investor->investor_code }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                {{ $capitalReturn ? number_format($capitalReturn->total_amount, 2).' BDT' : '0.00 BDT' }}
                                            </td>
                                            <td>
                                                {{ number_format($totalInvestment, 2) }} BDT
                                            </td>

                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
