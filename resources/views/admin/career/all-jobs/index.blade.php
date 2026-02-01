@extends('layouts.admin')
@section('title','All Jobs')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row table-search-box">
                            <div class="col-sm-8 d-flex align-items-center">
                                <h4 class="project-details-card-header-title d-flex"><i class="bx bx-filter-alt bx-tada"></i>Filter</h4>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                   <select class="form-select form-control custom-input select2" id="defaultSelect" placeholder="Select Job category">
                                      <option>Select Job Category</option>
                                      <option>Project 1</option>
                                      <option>Project 2</option>
                                      <option>Project 3</option>
                                      <option>Project 4</option>
                                      <option>Project 5</option>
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
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>All Job</h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#add-job"><i class='bx bx-message-square-add bx-tada' ></i>Add New</a>
                        </div>
                        @include('admin.career.all-jobs.add-modal')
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
                                                    <th class="text-center">Title</th>
                                                    <th class="text-center">Category</th>
                                                    <th class="text-center">Image</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">01</td>
                                                    <td class="text-center" style="vertical-align:middle"><b style="font-size:15pt">HR Admin</b><br><span >Apply last date: 24 May, 2025</span></td>
                                                    <td class="text-center">HR Department</td>
                                                    <td class="text-center">
                                                        <img class="border border-1 border-black rounded" src="{{ asset('frontend') }}\assets\images\gallery.jpg" width="120px" height="85px">
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <button class="btn status-box-1 me-2">Active</button>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <a href="#" title="Edit" data-bs-toggle="modal" data-bs-target="#edit-job" class="btn btn-link btn-success btn-lg" >
                                                                <i class='bx bxs-edit'></i>
                                                            </a>
                                                            <button type="button" data-bs-toggle="tooltip" title="Delete" class="btn btn-link btn-danger btn-lg">
                                                                <i class='bx bx-trash-alt'></i>
                                                            </button>
                                                            @include('admin.career.all-jobs.edit-modal')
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
