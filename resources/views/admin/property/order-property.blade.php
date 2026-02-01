@extends('layouts.admin')
@section('title','Ordered Property')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-carousel bx-tada' ></i>Ordered Properties</h4>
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
                                        <th>Property name</th>
                                        <th>Ordered By</th>
                                        <th>Contact info</th>
                                        <th>Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                     <tr role="row" class="odd">
                                        <td class="sorting_1">01</td>
                                        <td>
                                            <b>RS Tower, Maltinagar, Jaleshwaritola,Bogura</b>
                                            <br>
                                            <span >Ordered at: 22 March, 2025 (04:03:27 pm)</span>
                                        </td>
                                        <td>
                                            <b>Mirza</b>
                                            <br>
                                            <span >mirzaalisha0171@gmail.com</span>
                                        </td>
                                        <td>
                                            <b>01819477793</b>
                                            <br>
                                            <span >ASA Tower, 2nd floor, 23/3 Bir Uttam ANM Nuruzzaman Sarak Shyamoli Dhaka-1207</span>
                                        </td>
                                        <td>
                                           <div class="form-button-action">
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
