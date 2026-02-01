@extends('layouts.admin')
@section('title','Counter')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-money bx-tada' ></i> Counter</h4>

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
                                        <th>Title 1</th>
                                        <th>Amount 1</th>
                                        <th>Title 2</th>
                                        <th>Amount 2</th>
                                        <th>Title 3</th>
                                        <th>Amount 3</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                    @foreach($counters as $counter)
                                     <tr role="row" class="odd">
                                        <td class="sorting_1">0{{ $loop->iteration }}</td>
                                        <td>{{ $counter->title_1 }}</td>
                                        <td>{{ $counter->amount_1 }}</td>
                                        <td>{{ $counter->title_2 }}</td>
                                        <td>{{ $counter->amount_2 }}</td>
                                        <td>{{ $counter->title_3 }}</td>
                                        <td>{{ $counter->amount_3 }}</td>
                                        <td>
                                            @if($counter->status)
                                            <a href="{{ route('counter.toggle-status', $counter->id) }}"
                                                class="badge badge-success">Active</a>
                                            @else
                                            <a href="{{ route('counter.toggle-status', $counter->id) }}"
                                                class="badge badge-danger">Inactive</a>
                                            @endif
                                        </td>
                                        <td>
                                           <div class="form-button-action">
                                            <a href="#" data-bs-toggle="modal"
                                            data-bs-target="#edit_counter_{{ $counter->id }}"
                                            title="edit" class="btn btn-link btn-success btn-lg">
                                            <i class='bx bxs-edit'></i>
                                            </a>
                                           </div>
                                        </td>
                                        <!--edit counter modal-->
                                        @include('admin.website.counter.edit-counter-modal')
                                        <!--edit counter modal-->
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
