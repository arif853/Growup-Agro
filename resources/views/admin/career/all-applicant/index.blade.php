@extends('layouts.admin')
@section('title','All Applicant')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row table-search-box">
                            <div class="col-sm-5 d-flex align-items-center">
                                <h4 class="project-details-card-header-title d-flex"><i class="bx bx-filter-alt bx-tada"></i>Filter</h4>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                   <select class="form-select form-control custom-input select2" id="defaultSelecth" placeholder="Select Job category">
                                      <option>Select Job</option>
                                      <option>Job 1</option>
                                      <option>Job 2</option>
                                      <option>Job 3</option>
                                   </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                   <select class="form-select form-control custom-input select2" id="defaultSelect" placeholder="Select Job category">
                                      <option>Select District</option>
                                      <option>District 1</option>
                                      <option>District 2</option>
                                      <option>District 3</option>
                                   </select>
                                </div>
                            </div>
                            <div class="col-sm-1">
                               <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>All Applicant</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="add-row"
                                            class="display table table-striped table-hover basic-datatables" role="grid"
                                            aria-describedby="add-row_info">
                                            <thead class="">
                                                <tr role="row">
                                                    <th>Sl</th>
                                                    <th class="text-center">Applicant Name</th>
                                                    <th class="text-center">District</th>
                                                    <th class="text-center">Educational Qualification</th>
                                                    <th class="text-center">Age</th>
                                                    <th class="text-center">Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">01</td>
                                                    <td class="text-center" style="vertical-align:middle"><b>Arif Hossen</b></td>
                                                    <td class="text-center">Dhaka</td>
                                                    <td class="text-center">
                                                        Under Graduate
                                                    </td>
                                                    <td class="text-center">
                                                       26 Years and 3 Months
                                                    </td>
                                                    <td class="text-center">
                                                       Accept
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            {{-- <a href="#" title="Edit" data-bs-toggle="modal" data-bs-target="#edit-job" class="btn btn-link btn-success btn-lg" >
                                                                <i class='bx bxs-edit'></i>
                                                            </a> --}}
                                                            <button type="button" data-bs-toggle="tooltip" title="Details" class="btn btn-link btn-secondary btn-lg">
                                                                <i class='bx bx-show'></i>
                                                            </button>
                                                            <button type="button" data-bs-toggle="tooltip" title="Delete" class="btn btn-link btn-danger btn-lg">
                                                                <i class='bx bx-trash-alt'></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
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
@endsection
