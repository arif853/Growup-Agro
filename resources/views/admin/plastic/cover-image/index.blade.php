@extends('layouts.admin')
@section('title','Plastic Cover Image')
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
                            <h4 class="project-details-card-header-title"><i class='bx bx-carousel bx-tada'></i>Cover
                                Image</h4>
                                  <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal"
                                data-bs-target="#edit-cover"><i class='bx bxs-edit bx-tada'></i>Edit Cover</a>

                            @include('admin.plastic.cover-image.edit-modal')
                        </div>
                    </div>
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
                                                    <th class="text-center"> Plastic Cover Image</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                             @if ($coverImage && $coverImage->plastic_cover)
                                            <tbody>
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">01</td>
                                                    <td class="text-center">

                                                        <img class="border border-1 border-black rounded"
                                                            src="{{ asset('storage/' . $coverImage->plastic_cover) }}"
                                                            width="120px" height="90px">


                                                    </td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <a data-bs-toggle="modal" data-bs-target="#edit-cover"
                                                                title="" class="btn btn-link btn-success btn-lg">
                                                                <i class='bx bxs-edit'></i>
                                                            </a>

                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                             @endif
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
