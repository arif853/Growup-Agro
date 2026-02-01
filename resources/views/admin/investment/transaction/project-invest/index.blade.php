@extends('layouts.admin')
@section('title','Investment History')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row mt-4">
            <!-- Customer Card -->
            <div class="col-xl-3 col-md-6 mb-4">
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
                                            <h5 class="expense-title-1">Total Project</h5>
                                            <p class="expense-title-2">{{ $totalProjects }}</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>

            <!-- Category Card -->
            <div class="col-xl-3 col-md-6 mb-4">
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
                                            <h5 class="expense-title-1">Total Investment</h5>
                                            <p class="expense-title-2">{{ number_format($totalInvestment, 2) }} BDT</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>

            <!-- Product Card -->
            <div class="col-xl-3 col-md-6 mb-4">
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
                                            <h5 class="expense-title-1">Total ROI</h5>
                                            <p class="expense-title-2">{{ number_format($totalROI, 2) }} BDT</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>

            <!-- Purchase Card -->
            <div class="col-xl-3 col-md-6 mb-4">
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
                                            <h5 class="expense-title-1">Total Capital Return</h5>
                                            <p class="expense-title-2">{{ number_format($totalCapitalReturn, 2) }} BDT</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <span class="position-absolute top-0 end-0"><img src="/admin/assets/img/bg/card-bg-04.png" alt="Img"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Invested Projects</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="project-invest-datatable" class="table table-hover" style="width:100%">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Project</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Investment</th>
                                        <th class="text-center">ROI</th>
                                        <th class="text-center">Capital Return</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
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
        $('#project-invest-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('investment.transaction.project-invest.index') }}",
            columns: [
                { data: 'id', name: 'id', orderable: false, searchable: false },
                {data: 'project_info', name: 'project_info'},
                {data: 'project_date', name: 'project_date'},
                {data: 'investment_info', name: 'investment_info'},
                {data: 'roi_info', name: 'roi_info'},
                {data: 'capital_return_info', name: 'capital_return_info'},
                {data: 'status', name: 'status'},
            ],
            order: [[0, 'desc']]
        });
    });
</script>
@endpush
