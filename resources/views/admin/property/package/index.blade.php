@extends('layouts.admin')
@section('title','Property Info')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i
                                    class='bx bx-carousel bx-tada'></i>Properties Package Info</h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal"
                                data-bs-target="#add-package"><i class='bx bx-message-square-add bx-tada'></i>Add
                                New</a>
                        </div>
                    </div>
                    <!--create project modal-->
                    @include('admin.property.package.add-package')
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
                                                    <th>Property name</th>
                                                    <th>Package Name</th>
                                                    <th>Image</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($packages as $package)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{$loop->iteration}}</td>
                                                    <td>

                                                        <b>{{$package->property->property_name}}</b>
                                                        <br>
                                                        <span ></span>
                                                        <br>
                                                        <span >Sl No.:
                                                            {{$package->serial_no}}</span>
                                                    </td>
                                                    <td>{{$package->package_name}}</td>
                                                    <td>
                                                        @if($package->image)
                                                        <img src="{{ asset('storage/' . $package->image) }}"
                                                            width="96px" height="72px" alt="image">
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @if($package->status)
                                                        <a href="{{ route('property-info.toggle-status', $package->id) }}"
                                                            class="badge badge-success">Active</a>
                                                        @else
                                                        <a href="{{ route('property-info.toggle-status', $package->id) }}"
                                                            class="badge badge-danger">Inactive</a>
                                                        @endif
                                                    <td>
                                                        <div class="form-button-action">
                                                            <a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#edit_package_{{ $package->id }}"
                                                                title="edit" class="btn btn-link btn-success btn-lg">
                                                                <i class='bx bxs-edit '></i>
                                                            </a>
                                                            <a href="#" id="delete-package-link"
                                                                data-package-id="{{ $package->id }}" title="delete"
                                                                class="btn btn-link btn-danger btn-lg"
                                                                data-original-title="Remove">
                                                                <i class='bx bx-trash-alt'></i> </a>
                                                            <form id="delete-package-form-{{ $package->id }}"
                                                                action="{{ route('property-info.destroy', $package->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        </div>

                                                    </td>
                                                </tr>
                                                @include('admin.property.package.edit-package')
                                                @include('admin.property.package.view-property')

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
        const deleteLinks = document.querySelectorAll('[id^="delete-package-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const packageId = this.getAttribute('data-package-id');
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
                        document.getElementById('delete-package-form-' + packageId).submit();
                    }
                });
            });
        });
    });
</script>

@endpush
