@extends('layouts.admin')
@section('title','Plastic Album')
@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
</style>
@endpush
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-carousel bx-tada'></i>Plastic
                                Mother Products</h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal"
                                data-bs-target="#add-album"><i class='bx bx-message-square-add bx-tada'></i>Add New</a>
                        </div>
                    </div>
                    <!--create project modal-->
                    @include('admin.plastic.album.add-modal')
                    <!--create project modal-->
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
                                                    <th class="text-center">Image</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($albums as $album)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{$loop->iteration}}</td>
                                                    <td>
                                                        <b>{{$album->title}}</b>
                                                    </td>
                                                    <td class="text-center">
                                                        <img class="border border-1 border-black rounded"
                                                            src="{{ asset('storage/'. $album->image) }}" width="120px"
                                                            height="85px">
                                                    </td>
                                                    <td>
                                                        @if ($album->status)
                                                        <button class="badge badge-success">Active</button>
                                                        @else
                                                        <button class="badge badge-danger">Inactive</button>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                                             <form
                                                                action="{{ route('plastic-album.toggle-status', $album->id) }}"
                                                                method="GET" class="d-inline">
                                                                <div class="form-switch m-0">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        role="switch"
                                                                        id="SwitchCheck{{ $album->id }}"
                                                                        onchange="this.form.submit()" {{
                                                                        $album->status ? 'checked' : '' }}
                                                                    >
                                                                </div>
                                                            </form>

                                                            <a href="#" data-bs-toggle="modal"
                                                            data-bs-target="#edit_album_{{ $album->id }}" title="Edit">
                                                             <i class='bx bxs-edit'></i>
                                                         </a>

                                                            <a href="#" id="delete-category-link"
                                                                data-category-id="{{ $album->id }}"
                                                                title="delete" class="btn btn-link btn-danger btn-lg"
                                                                data-original-title="Remove">
                                                                <i class='bx bx-trash-alt'></i> </a>
                                                            <form id="delete-album-form-{{ $album->id }}"
                                                                action="{{ route('plastic-album.destroy', $album->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>


                                                        </div>
                                                    </td>


                                                </tr>
                                                @include('admin.plastic.album.edit-modal')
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
        const deleteLinks = document.querySelectorAll('[id^="delete-album-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const albumId = this.getAttribute('data-album-id');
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
                        document.getElementById('delete-album-form-' + albumId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
