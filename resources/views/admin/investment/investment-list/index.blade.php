@extends('layouts.admin')
@section('title','Investors')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form method="GET" action="{{ route('investment.investment.index') }}">
                        <div class="card-body">
                            <div class="row table-search-box">
                                <div class="col-sm-1 d-flex align-items-center">
                                    <h4 class="project-details-card-header-title d-flex"><i class="bx bx-filter-alt bx-tada"></i>Filter</h4>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="project_category_id">Project Category</label>
                                        <select class="form-select select2" name="project_category_id" id="project_category_id">
                                            <option value="">Select Project Category</option>
                                            @foreach($projectCategories as $category)
                                            <option value="{{ $category->id }}" {{ request('project_category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->project_category_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="project_name">Project Name</label>
                                        <input type="text" name="project_name" placeholder="Project Name" class="form-control custom-input" value="{{ request('project_name') }}" id="project_name" />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="project_name">Project ID</label>
                                        <input type="text" name="project_id" placeholder="Project ID" class="form-control custom-input" value="{{ request('project_id') }}" id="project_id" />
                                    </div>
                                </div>

                                <div class="col-sm-1 ">
                                    <div class="form-group">
                                        <div class="fs-12" id="reset">Reset</div>
                                        <a href="{{ route('investment.investment.index') }}" name="reset" id="reset" class="relode-button" title="Reset Filter"><i class='bx bx-revision bx-tada'></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                            <div class="table-title">
                                <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i>
                                    Investment List</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div id="add-row_wrapper"
                                            class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <table id="invested-projects-datatable"
                                                        class="display table table-striped table-hover basic-datatables dataTable no-footer"
                                                        role="grid" aria-describedby="add-row_info">
                                                        <thead class="">
                                                            <tr role="row">
                                                                <th >Sl</th>
                                                                <th >Project Name</th>
                                                                <th >Date</th>
                                                                <th >Total Investment</th>
                                                                <th >Count</th>
                                                                <th > Investor's</th>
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
        $('#invested-projects-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('investment.investment.index') }}",
                data: function (d) {
                    d.project_category_id = $('#project_category_id').val();
                    d.project_name = $('#project_name').val();
                    d.project_id = $('#project_id').val();
                }
            },
            columns: [
                { data: 'id', name: 'id', orderable: false, searchable: false },
                {data: 'project_info', name: 'project_info'},
                {data: 'project_date', name: 'project_date'},
                {data: 'project_investment_goal', name: 'project_investment_goal'},
                {data: 'project_inside', name: 'project_investment_goal'},
                {data: 'project_investors', name: 'project_investors'}
            ],
            order: [[0, 'desc']]
        });


        $('#project_name, #project_id').on('keyup', function () {
            $('#invested-projects-datatable').DataTable().ajax.reload();
        });
        $('#project_category_id').on('change', function () {
            $('#invested-projects-datatable').DataTable().ajax.reload();
        });
    });
</script>
@endpush
