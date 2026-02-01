@extends('layouts.investor')
@section('title','ROI')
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
                            <h4 class="card-title"><i class="bx bx-history"></i> ROI</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="roi-datatable" class="table table-hover responsive-table" style="width:100%">
                                <thead class="bg-light">
                                    <tr>
                                        <th>SL</th>
                                        <th>Project</th>
                                        <th class="text-center">ROI</th>
                                        <th class="text-center">Invoice No</th>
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
            'Project_info',
            'roi_details',
            'invoice_no',
            'roi_action'
        ];
        $('#roi-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('investor.invoice.roi') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'project_info', name: 'project_info'},
                {data: 'roi_details', name: 'roi_details'},
                {data: 'invoice_no', name: 'invoice_no'},
                {data: 'roi_action', name: 'roi_action', orderable: false, searchable: false},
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
