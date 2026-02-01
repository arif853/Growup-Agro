@extends('layouts.admin')
@section('title','NGO Activities')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada'></i> NGO
                                Activities</h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal"
                                data-bs-target="#create-ngo-modal"><i class='bx bx-message-square-add bx-tada'></i> Add
                                New Activity</a>
                        </div>
                    </div>
                    <!--create ngo activities modal-->
                    @include('admin.website.ngo-activities.create-ngo-activities-modal')
                    <!--create slider modal-->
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
                                                    <th>Title</th>
                                                    <th>Location</th>
                                                    <th>Tags</th>
                                                    <th>Description</th>
                                                    <th>Image</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($ngos as $ngo)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{$loop->iteration}}</td>
                                                    <td>{{$ngo->title}}<br>
                                                        {{ $ngo->date }}
                                                    </td>
                                                    <td>{{$ngo->location}}</td>
                                                    <td>{{$ngo->tags}}</td>
                                                    <td class="w-25">{!! Str::limit($ngo->description, 500, '...') !!}</td>
                                                    <td>
                                                        @if($ngo->image)
                                                        <img src="{{ asset('storage/' . $ngo->image) }}" width="96px"
                                                            height="72px" alt="image">
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @if($ngo->status)
                                                        <a href="{{ route('ngo.toggle-status', $ngo->id) }}"
                                                            class="badge badge-success">Active</a>
                                                        @else
                                                        <a href="{{ route('ngo.toggle-status', $ngo->id) }}"
                                                            class="badge badge-danger">Inactive</a>
                                                        @endif
                                                    <td>
                                                        <div class="form-button-action">
                                                            <a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#edit_ngo_{{ $ngo->id }}" title="edit"
                                                                class="btn btn-link btn-success btn-lg">
                                                                <i class='bx bxs-edit '></i>
                                                            </a>
                                                            <a href="#" id="delete-ngo-link"
                                                                data-ngo-id="{{ $ngo->id }}" title="delete"
                                                                class="btn btn-link btn-danger btn-lg"
                                                                data-original-title="Remove">
                                                                <i class='bx bx-trash-alt'></i> </a>
                                                            <form id="delete-ngo-form-{{ $ngo->id }}"
                                                                action="{{ route('ngo.destroy', $ngo->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        </div>

                                                    </td>
                                                </tr>
                                                @include('admin.website.ngo-activities.edit-ngo-activities-modal')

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
        const deleteLinks = document.querySelectorAll('[id^="delete-ngo-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const ngoId = this.getAttribute('data-ngo-id');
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
                        document.getElementById('delete-ngo-form-' + ngoId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
