@extends('layouts.investor')
@section('title','Investment History')
@push('styles')
<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/investor-responsive.css">
@endpush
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
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title"><i class="bx bx-history"></i> Investment History</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="investment-history-datatable" class="table table-hover responsive-table" style="width:100%">
                                <thead class="bg-light">
                                    <tr>
                                        <th>SL</th>
                                        <th>Project</th>
                                        <th class="text-center">Investment</th>
                                        <th class="text-center">ROI</th>
                                        <th class="text-center">Capital Return</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Actions</th>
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
        const columnLabels = [
            '#',
            'Project Info',
            'Investment Details',
            'ROI Details',
            'Capital Return Details',
            'Status',
            'Action'
        ];
        $('#investment-history-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('investor.investment-history') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'project_info', name: 'project_info'},
                {data: 'investment_details', name: 'investment_details'},
                {data: 'roi_details', name: 'roi_details'},
                {data: 'capital_return_details', name: 'capital_return_details'},
                {data: 'status', name: 'status'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            order: [[1, 'asc']],
            createdRow: function(row, data, dataIndex) {
                // Select all cells in the row
                $('td', row).each(function(index) {
                    // Add the data-label attribute using the columnLabels array
                    $(this).attr('data-label', columnLabels[index]);
                });
            }
        });
    });
</script>
@endpush
