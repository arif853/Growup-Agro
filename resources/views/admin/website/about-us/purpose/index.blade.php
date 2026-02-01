@extends('layouts.admin')
@section('title','Purpose')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-shape-circle'></i>Purpose</h4>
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
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                    @foreach($purposes as $purpose)
                                     <tr role="row" class="odd">
                                        <td class="sorting_1">0{{ $loop->iteration }}</td>
                                        <td>{{ $purpose->title }}</td>
                                        <td class="w-25">{!! $purpose->description !!}</td>
                                        <td>
                                            @if($purpose->status)
                                            <a href="{{ route('purpose.toggle-status', $purpose->id) }}"
                                                class="badge badge-success">Active</a>
                                            @else
                                            <a href="{{ route('purpose.toggle-status', $purpose->id) }}"
                                                class="badge badge-danger">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                           <div class="form-button-action">
                                            <a href="#" data-bs-toggle="modal"
                                            data-bs-target="#edit_purpose_{{ $purpose->id }}"
                                            title="edit" class="btn btn-link btn-success btn-lg">
                                            <i class='bx bxs-edit'></i>

                                           </div>
                                        </td>
                                        <!--edit purpose modal-->
                                        @include('admin.website.about-us.purpose.edit-purpose-modal')
                                        <!--edit purpose modal-->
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
