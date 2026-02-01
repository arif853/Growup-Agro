@extends('layouts.admin')
@section('title','Job Category')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-carousel bx-tada' ></i>Job categories</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#add-category"><i class='bx bx-message-square-add bx-tada' ></i>Add New</a>
                   </div>
                </div>
                <!--create project modal-->
                @include('admin.career.job-category.add-modal')
                <!--create project modal-->
                <div class="card-body">
                   <div class="table-responsive">
                      <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                         <div class="row">
                            <div class="col-sm-12">
                               <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                  <thead class="">
                                     <tr role="row">
                                        <th>Sl</th>
                                        <th>Category Name</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                     <tr role="row" class="odd">
                                        <td class="sorting_1">01</td>
                                        <td>
                                            <b>Growup Agro Mart</b>
                                        </td>
                                        <td><button class="btn status-box-1">Active</button></td>
                                        <td>
                                           <div class="form-button-action">
                                              <a  data-bs-toggle="modal" data-bs-target="#edit-category" title="" class="btn btn-link btn-success btn-lg" >
                                              <i class='bx bxs-edit'></i>
                                              </a>
                                              <a  data-bs-toggle="modal" data-bs-target="#delete-category" title="" class="btn btn-link btn-danger btn-lg" >
                                                <i class='bx bxs-trash'></i>
                                              </a>
                                              @include('admin.career.job-category.edit-modal')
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
