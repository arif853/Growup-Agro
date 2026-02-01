@extends('layouts.admin')
@section('title','Investment History')
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">
            <div class="card">
                <form method="GET" action="{{ route('investment.transaction.wallet-history.index') }}">
                    <div class="card-body">
                        <div class="row table-search-box">
                            <div class="col-sm-1 d-flex align-items-center">
                                <h4 class="project-details-card-header-title d-flex">
                                    <i class="bx bx-filter-alt bx-tada"></i>Filter
                                </h4>
                            </div>

                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="search">Project</label>
                                    <select name="project_id" class="form-select custom-input select2" id="project_id" value="{{ request('project_id') }}">
                                        <option value="">Select Project</option>
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="from_date">From Date</label>
                                    <input type="text" name="from_date" class="form-control custom-input datepicker" id="from_date" value="{{ request('from_date') }}" placeholder="From Date"/>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="to_date">To Date</label>
                                    <input type="text" name="to_date" class="form-control custom-input datepicker" id="to_date" value="{{ request('to_date') }}" placeholder="To Date"/>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="search">Search</label>
                                    <input type="text" name="search" placeholder="Transaction ID / Investor Name /Investor Phone / Transaction Type" class="form-control custom-input" value="{{ request('search') }}" />
                                </div>
                            </div>
                            <div class="col-sm-1 ">
                                <div class="form-group">
                                    <div class="fs-12" id="reset">Reset</div>
                                    <a href="{{ route('investment.transaction.wallet-history.index') }}" name="reset" id="reset" class="relode-button" title="Reset Filter"><i class='bx bx-revision bx-tada'></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card card-round">
               <div class="card-header project-details-card-header">
                  <div class="d-flex align-items-center">
                     <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Investment History</h4>
                  </div>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table id="wallet-history-datatable" class="display table table-striped table-hover" style="width:100%">
                        <thead class="">
                            <tr role="row">
                                <th>Sl</th>
                                <th>Investor Info</th>
                                <th>Project Info</th>
                                <th>Media</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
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
        $('#wallet-history-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('investment.transaction.wallet-history.index') }}",
                data: function (d) {
                    d.search = $('input[name=search]').val();
                    d.project_id = $('#project_id').val();
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                }
            },
            columns: [
                { data: 'id', name: 'id', orderable: false, searchable: false },
                {data: 'investor_info', name: 'investor_info'},
                {data: 'transaction_info', name: 'transaction_info'},
                {data: 'actioned_by', name: 'actioned_by'},
                {data: 'amount_info', name: 'amount_info'},
                {data: 'status', name: 'status'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            order: [[0, 'desc']]
        });

        $('input[name=search]').keyup(function() {
            $('#wallet-history-datatable').DataTable().ajax.reload();
        });
        $('#project_id').on('change', function() {
            $('#wallet-history-datatable').DataTable().ajax.reload();
        });
        $('#from_date, #to_date').on('dp.change',function () {
           $('#wallet-history-datatable').DataTable().ajax.reload();
        });
    });
</script>
@endpush
