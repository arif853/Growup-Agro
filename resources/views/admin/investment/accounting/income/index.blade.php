@extends('layouts.admin')
@section('title','Income')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form method="GET" action="{{ route('investor.index') }}">
                        <div class="card-body">
                            <div class="row table-search-box">
                                <div class="col-sm-8 d-flex align-items-center">
                                    <h4 class="project-details-card-header-title d-flex"><i class="bx bx-filter-alt bx-tada"></i>Filter</h4>
                                </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <input type="text" name="search" placeholder="Investor ID / Mobile no. / Name" class="form-control custom-input" value="{{ request('search') }}" />
                                        </div>
                                    </div>

                                <div class="col-sm-1">
                                    <a href="#" class="relode-button" title="Reset Filter"><i class='bx bx-revision bx-tada'></i></a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Income</h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#add-income">
                                <i class="bx bx-message-square-add bx-tada"></i>New Income
                            </a>
                            @include('admin.investment.accounting.income.add-income')
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">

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
