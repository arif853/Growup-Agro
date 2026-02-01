@extends('layouts.admin')
@section('title','Supplier List')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
        <div class="col-md-4">
            <div class="card card-round">
                <div class="card-header project-details-card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada' ></i>Create Supplier</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label >Supplier Name</label>
                                    <input type="text" class="form-control custom-input"  placeholder="Supplier Name">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label >Phone</label>
                                    <input type="text" class="form-control custom-input"  placeholder="Phone Number">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label >Email</label>
                                    <input type="email" class="form-control custom-input"  placeholder="Email Address">
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-select">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>Cancel</a>
                            <a href="#" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Submit</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
          <div class="col-md-8">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Supplier List</h4>
                   </div>
                   <div class="row table-search-box pt-3 pb-2">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" placeholder="Supplier Name">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" placeholder="Supplier Phone">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <input type="text" class="form-control custom-input" placeholder="Supplier Email">
                            </div>
                        </div>
                        <div class="col-sm-1">
                                <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                   <div class="table-responsive">
                      <table class="display table table-striped table-hover basic-datatables">
                         <thead>
                            <tr>
                               <th>Sl</th>
                               <th>Supplier</th>
                               <th>Action</th>
                            </tr>
                         </thead>
                         <tbody>
                            <tr>
                               <td>01</td>
                               <td>
                                    <div class="d-flex align-items-center overflow-hidden w-100">
                                        <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/profiles/avatar-24.jpg" class="rounded border avatar avatar-md me-2" alt="img">
                                        <div class="w-100">
                                        <a href="#" class="text-start">
                                            <p class="expense-title-1 mb-0">Md. Riyazul Islam</p>
                                        </a>
                                        <div class="d-flex align-items-center justify-content-between">
                                        <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">(3841)</span></p>
                                        <p class="project-semi-title-3 mt-2 mb-0"><i class="bx bxs-map me-1"></i>Dhaka-1217</p>
                                        </div>

                                        </div>
                                    </div>

                                    <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <a href="#" class="w-50 project-semi-title-3"><i class="bx bx-phone me-1"></i>+8801844674502</a>
                                        <a href="#" class="w-50 project-semi-title-3"><i class="bx bx-envelope me-1"></i>ceo@qbit-tech.com</a>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="button r" id="button-1">
                                        <input type="checkbox" class="checkbox">
                                        <div class="knobs"></div>
                                        <div class="layer"></div>
                                    </div>
                                    <div class="mt-2 form-button-action align-items-center">
                                        <button class="btn btn-info btn-link btn-md " data-bs-title="Details">
                                        <i class="bx bxs-show bx-tada"></i> </button>
                                        <button class="btn btn-primary btn-link btn-md " data-bs-title="Edit">
                                        <i class="bx bxs-edit bx-tada"></i> </button>
                                        <button class="btn btn-danger btn-link btn-md " data-bs-toggle="tooltip" data-bs-title="Delete">
                                        <i class="bx bx-trash-alt"></i> </button>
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
@endsection
