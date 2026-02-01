












@extends('layouts.admin')
@section('title','Keypoint')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-info-circle bx-tada'></i>About Keypoint</h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal"
                                data-bs-target="#create-keypoint-modal"><i class='bx bx-message-square-add bx-tada'></i>
                                Add New Keypoint</a>
                        </div>
                    </div>
                    <!--create keypoint modal-->
                    @include('admin.website.about-us.keypoint.create-keypoint-modal')
                    <!--create keypoint modal-->
                    <div class="card-body">
                        <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                            <thead class="">
                               <tr role="row">
                                  <th>Sl</th>
                                  <th>Title</th>
                                  <th>Icon</th>
                                  <th>Status</th>
                                  <th>Action</th>
                               </tr>
                            </thead>
                            <tbody>
                              @foreach($keypoints as $keypoint)
                              <tr role="row" class="odd">
                                  <td class="sorting_1">0{{ $loop->iteration }}</td>
                                  <td>{{ $keypoint->title }}</td>
                                  <td>
                                      @if($keypoint->image)
                                      <img src="{{ asset('storage/' . $keypoint->image) }}" width="96px"
                                          height="72px" alt="image">
                                      @endif
                                  </td>
                                  <td>
                                      @if($keypoint->status)
                                      <a href="{{ route('keypoint.toggle-status', $keypoint->id) }}"
                                          class="badge badge-success">Active</a>
                                      @else
                                      <a href="{{ route('keypoint.toggle-status', $keypoint->id) }}"
                                          class="badge badge-danger">Inactive</a>
                                      @endif
                                  <td>
                                      <div class="form-button-action">
                                          <a href="#" data-bs-toggle="modal"
                                              data-bs-target="#edit_keypoint_{{ $keypoint->id }}"
                                              title="edit" class="btn btn-link btn-success btn-lg">
                                              <i class='bx bxs-edit'></i>
                                          </a>
                                          <a href="#" id="delete-keypoint-link"
                                              data-keypoint-id="{{ $keypoint->id }}" title="delete"
                                              class="btn btn-link btn-danger btn-lg"
                                              data-original-title="Remove">
                                              <i class='bx bx-trash-alt'></i> </a>
                                          <form id="delete-keypoint-form-{{ $keypoint->id }}"
                                              action="{{ route('keypoint.destroy', $keypoint->id) }}"
                                              method="POST" style="display: none;">
                                              @csrf
                                              @method('DELETE')
                                          </form>
                                      </div>

                                  </td>
                              </tr>
                             <!--edit keypoint modal-->
                             @include('admin.website.about-us.keypoint.edit-keypoint-modal')
                             <!--edit keypoint modal-->
                              @endforeach
                            </tbody>
                         </table>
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
        const deleteLinks = document.querySelectorAll('[id^="delete-keypoint-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const keypointId = this.getAttribute('data-keypoint-id');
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
                        document.getElementById('delete-keypoint-form-' + keypointId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
