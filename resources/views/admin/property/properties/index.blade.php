@extends('layouts.admin')
@section('title','Property')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-carousel bx-tada' ></i>Properties</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#add-property"><i class='bx bx-message-square-add bx-tada' ></i>Add New</a>
                   </div>
                </div>
                <!--create Property modal-->
                @include('admin.property.properties.create-property-modal')
                <!--create Property modal-->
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
                                        <th>Image</th>
                                        <th>Icon</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                     </tr>
                                  </thead>
                                  <tbody>
                                    @foreach ($properties as $property)
                                     <tr role="row" class="odd">
                                        <td class="sorting_1">0{{$loop->iteration}}</td>
                                        <td>
                                            <b>{{$property->property_name}}</b>
                                            <br>
                                            <p>{{$property->location}}</p>
                                            <span ></span>
                                            <br>
                                            <span >Sl No.: {{$property->serial_no}}</span>
                                            </td>
                                        <td>
                                            @if($property->image)
                                            <img src="{{ asset('storage/' . $property->image) }}" width="96px"
                                                height="72px" alt="image">
                                            @endif
                                        </td>
                                        <td>
                                            @if($property->logo)
                                            <img src="{{ asset('storage/' . $property->logo) }}" width="96px"
                                                height="72px" alt="image">
                                            @endif
                                        </td>

                                        <td>
                                            @if($property->status)
                                            <a href="{{ route('property.toggle-status', $property->id) }}"
                                                class="badge badge-success">Active</a>
                                            @else
                                            <a href="{{ route('property.toggle-status', $property->id) }}"
                                                class="badge badge-danger">Inactive</a>
                                            @endif
                                        <td>
                                            <div class="form-button-action">
                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#edit_property_{{ $property->id }}"
                                                    title="edit" class="btn btn-link btn-success btn-lg">
                                                    <i class='bx bxs-edit '></i>
                                                </a>
                                                <a href="#" id="delete-property-link"
                                                    data-property-id="{{ $property->id }}" title="delete"
                                                    class="btn btn-link btn-danger btn-lg"
                                                    data-original-title="Remove">
                                                    <i class='bx bx-trash-alt'></i> </a>
                                                <form id="delete-property-form-{{ $property->id }}"
                                                    action="{{ route('property.destroy', $property->id) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>

                                        </td>
                                     </tr>
                                     @include('admin.property.properties.edit-property-modal')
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
        const deleteLinks = document.querySelectorAll('[id^="delete-property-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const propertyId = this.getAttribute('data-property-id');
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
                        document.getElementById('delete-property-form-' + propertyId).submit();
                    }
                });
            });
        });
    });
</script>

@endpush
