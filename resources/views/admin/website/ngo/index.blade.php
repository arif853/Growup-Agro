@extends('layouts.admin')
@section('title','All Event')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-carousel bx-tada' ></i>News / Event information</h4>
                      <a href="{{route('ngo.create')}}" class="purchase-button ms-auto" ><i class='bx bx-message-square-add bx-tada' ></i>Add New</a>
                   </div>
                </div>
                <div class="card-body">
                   <div class="table-responsive">
                      <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                         <div class="row">
                            <div class="col-sm-12">
                               <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                  <thead class="">
                                     <tr role="row">
                                        <th>Sl</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                     <tr role="row" class="odd">
                                        <td class="sorting_1">01</td>
                                        <td>
                                            <b>Agricultural Funding Grow up project by krishi Association</b>
                                            <br>
                                            <span >Published: 22 November, 2023</span>
                                        </td>
                                        <td>Image</td>
                                        <td><button class="btn status-box-1">Active</button></td>
                                        <td>
                                            <div class="form-button-action">
                                                <button type="button"  data-bs-toggle="modal" data-bs-target="#ngo-view" title="View Information"  class="btn btn-link btn-success btn-lg" >
                                                    <i class='bx bx-info-square' ></i>

                                                </button>
                                                @include('admin.ngo.partial.view-ngo')

                                                  <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-success btn-lg" >
                                                  <i class='bx bxs-edit'></i>
                                                  </button>
                                                  <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger btn-lg" data-original-title="Remove">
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
