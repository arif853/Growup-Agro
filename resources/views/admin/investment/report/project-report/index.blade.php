@extends('layouts.admin')
@section('title','Project Report')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title">
                          <i class='bx bx-list-ul bx-tada'></i> Project Report
                          @if(request('status') && request('status') != 'all')
                              <small class="text-muted">
                                  @if(request('status') == '1')
                                      (Running Projects)
                                  @else
                                      (Inactive Projects)
                                  @endif
                              </small>
                          @endif
                      </h4>
                   </div>
                   <form method="GET" action="{{ route('project-report.index') }}">
                       <div class="row table-search-box pt-3 pb-2">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select form-control custom-input" name="status" id="projectFilter">
                                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Projects</option>
                                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Running Projects</option>
                                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive Projects</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <input type="text" name="start_date_from" class="form-control custom-input datepicker"
                                           value="{{ request('start_date_from') }}" placeholder="Start Date From" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <input type="text" name="start_date_to" class="form-control custom-input datepicker"
                                           value="{{ request('start_date_to') }}" placeholder="Start Date To" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-sm-3 mt-2">
                                <button type="submit" class="btn btn-primary btn-block me-2">Filter</button>
                                <a href="{{ route('project-report.index') }}" class="btn btn-secondary btn-block me-2">Reset</a>
                                @can('Pdf ProjectReport')
                                <button type="submit" name="export" value="pdf" class="btn btn-danger btn-block">Export PDF</button>
                                @endcan
                            </div>
                        </div>
                   </form>
                </div>
                <div class="card-body">
                   <div class="table-responsive">
                       <table class="table table-bordered table-hover basic-datatables">
                            <thead class="table-light">
                                <tr>
                                    <th>Sl</th>
                                    <th>Project Name</th>
                                    <th class="text-end">Investment Goal</th>
                                    <th class="text-end">Total Raised</th>
                                    <th class="text-center">Investors</th>
                                    <th class="text-center">Annual ROI (%)</th>
                                    <th class="text-center">Start Date</th>
                                    <th class="text-center">Duration(days)</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $key => $project)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            <strong>{{ $project->project_name }}</strong>
                                            <div class="text-muted small">{{ $project->project_code }}</div>
                                        </td>
                                        <td class="text-end">{{ number_format($project->investment_goal, 2) }}</td>
                                        <td class="text-end">{{ number_format($project->total_raised, 2) }}</td>
                                        <td class="text-center">{{ $project->total_investors }}</td>
                                        <td class="text-center">{{ $project->annual_roi }}</td>
                                        <td class="text-center">
                                            {{ $project->project_start_date ? Carbon\Carbon::parse($project->project_start_date)->format('d M, Y') : 'N/A' }}
                                        </td>
                                        <td class="text-center">{{ $project->project_duration_actual }}</td>
                                        <td class="text-center">
                                            <span>
                                                @if($project->status == 0)
                                                {{ 'Inactive' }}
                                                @elseif($project->status == 1)
                                                {{ 'Running' }}
                                                @endif
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No projects found matching your criteria</td>
                                    </tr>
                                @endforelse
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

@section('scripts')
<script>
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true,
            clearBtn: true
        });
    });
</script>
@endsection
