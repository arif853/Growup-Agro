@extends('layouts.admin')
@section('title','Achievement')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-medal bx-tada' ></i>Achievement Counter</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal"
                      data-bs-target="#create-achievement-modal"><i class='bx bx-message-square-add bx-tada'></i>
                      Add New</a>
                   </div>
                </div>
                @include('admin.website.achievement.create-achivement-modal')
                <div class="card-body">
                   <div class="table-responsive">
                      <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                         <div class="row">
                            <div class="col-sm-12">
                               <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                  <thead class="">
                                     <tr role="row">
                                        <th>Sl</th>
                                        <th>Text</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                    @foreach($achievements as $achievement)
                                     <tr role="row" class="odd">
                                        <td class="sorting_1">0{{ $loop->iteration }}</td>
                                        <td>{{$achievement->title}}</td>
                                        <td>{{$achievement->amount}}</td>
                                        <td>
                                            @if($achievement->status)
                                            <a href="{{ route('achievement.toggle-status', $achievement->id) }}"
                                                class="badge badge-success">Active</a>
                                            @else
                                            <a href="{{ route('achievement.toggle-status', $achievement->id) }}"
                                                class="badge badge-danger">Inactive</a>
                                            @endif
                                        <td>
                                            <div class="form-button-action">
                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#edit_achievement_{{ $achievement->id }}"
                                                    title="edit" class="btn btn-link btn-success btn-lg">
                                                    <i class='bx bxs-edit'></i>
                                                </a>
                                                <a href="#" id="delete-achievement-link"
                                                    data-achievement-id="{{ $achievement->id }}" title="delete"
                                                    class="btn btn-link btn-danger btn-lg"
                                                    data-original-title="Remove">
                                                    <i class='bx bx-trash-alt'></i> </a>
                                                <form id="delete-achievement-form-{{ $achievement->id }}"
                                                    action="{{ route('achievement.destroy', $achievement->id) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>

                                        </td>
                                        <!--edit counter modal-->
                                        @include('admin.website.achievement.edit-achievement-modal')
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
@push('script')
<script>
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-achievement-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const achievementId = this.getAttribute('data-achievement-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this action!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, find the form and submit it
                        document.getElementById('delete-achievement-form-' + achievementId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
