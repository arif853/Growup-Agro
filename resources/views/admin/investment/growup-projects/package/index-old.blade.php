@extends('layouts.admin')
@section('title','Package')
@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
</style>
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card">
            <div class="card-body">
                <div class="row table-search-box">
                    <div class="col-sm-8 d-flex align-items-center">
                        <h4 class="project-details-card-header-title d-flex"><i class="bx bx-filter-alt bx-tada"></i>Filter</h4>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                           <select class="form-select form-control custom-input select2" id="defaultSelect" placeholder="Select Mother Project">
                              <option>Select Mother Project</option>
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
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header package-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-copy-alt bx-tada' ></i>Package Info</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#add-package"><i class='bx bx-message-square-add bx-tada' ></i>Add New</a>
                   </div>
                    <!--create package modal-->
                    @include('admin.grow-up.package.add-package-modal')
                </div>
                <!--create package modal-->
                <div class="card-body">
                   <div class="table-responsive">
                      <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                         <div class="row">
                            <div class="col-sm-12">
                               <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                  <thead class="">
                                     <tr role="row">
                                        <th class="text-center">Sl</th>
                                        <th class="text-center">Project name</th>
                                        <th class="text-center">Investment</th>
                                        <th class="text-center">Assigned Farmer</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Details</th>
                                        <th class="text-center" >Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                     @foreach ($packages as $package)
                                     <tr role="row" class="odd">
                                        <td class="sorting_1">{{$package->serial_no}}</td>
                                        <td class="text-left" style="vertical-align:middle">
                                            <b>{{$package->project_name}}</b>
                                            <br><span >{{$package->projectCategory->project_category_name}}</span><br>
                                             <span style="color:black;font-weight:bold;text-decoration:overline">DB id: {{$package->id}}</span>
                                        </td>
                                        <td class="text-left" style="vertical-align:middle">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <button data-bs-toggle="modal" data-bs-target="#manual-invest" class="btn btn-warning btn-xs mt-1 d-flex justify-content-center align-items-center">Manual Investment</button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center">
                                                <button data-bs-toggle="modal" data-bs-target="#assign-farmer" class="btn btn-secondary btn-xs mt-1 d-flex justify-content-center align-items-center">Assign Farmer</button>
                                            </div>
                                        </td>
                                        <td>
                                            @if($package->status)
                                            <a href="{{ route('package.toggle-status', $package->id) }}"
                                                class="badge badge-success">Active</a>
                                            @else
                                            <a href="{{ route('package.toggle-status', $package->id) }}"
                                                class="badge badge-danger">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                           <div class="form-button-action d-flex justify-content-center align-items-center flex-wrap">
                                              <a  data-bs-toggle="modal" data-bs-target="#view-package" title="View" class="btn btn-info btn-xs mt-1 me-1 d-flex justify-content-center align-items-center" >
                                              <i class='bx bxs-show me-1'></i>View
                                              </a>
                                              <a title="Edit" class="btn btn-secondary btn-xs mt-1 me-1 d-flex justify-content-center align-items-center" >
                                              <i class='bx bx-dollar me-1'></i>Investments
                                              </a>
                                            </div>
                                        </td>
                                        <td>
                                           <div class="form-button-action d-flex justify-content-center align-items-center flex-wrap">
                                              <a  data-bs-toggle="modal" data-bs-target="#edit-package-{{$package->id}}" title="Edit" class="btn btn-primary btn-xs mt-1 me-1 d-flex justify-content-center align-items-center" >
                                              <i class='bx bxs-edit me-1'></i>Edit
                                              </a>
                                              @include('admin.grow-up.package.edit-package-modal')
                                              {{-- <a title="Edit" class="btn btn-info btn-xs mt-1 me-1 d-flex justify-content-center align-items-center" >
                                              <i class='bx bxs-videos me-1'></i>Video
                                              </a>
                                              <a title="Edit" class="btn btn-warning btn-xs mt-1 me-1 d-flex justify-content-center align-items-center" >
                                              <i class='bx bx-select-multiple me-1'></i>Task History
                                              </a>
                                              <a title="Edit" class="btn btn-danger btn-xs mt-1 me-1 d-flex justify-content-center align-items-center" >
                                              <i class='bx bx-history me-1'></i>Sells History
                                              </a>
                                              <a title="Edit" class="btn btn-primary btn-xs mt-1 me-1 d-flex justify-content-center align-items-center" >
                                              <i class='bx bx-dollar-circle me-1'></i>Farmer ROI
                                              </a> --}}
                                            </div>
                                        </td>
                                     </tr>
                                     @endforeach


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
