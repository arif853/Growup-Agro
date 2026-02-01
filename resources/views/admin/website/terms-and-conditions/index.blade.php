@extends('layouts.admin')
@section('title','Terms and Conditions')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-info-circle bx-tada' ></i> Terms and Conditions</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#edit_terms"><i class='bx bx-edit bx-tada' ></i> Edit Terms and Conditions</a>
                   </div>
                </div>

                <div class="card-body">
                    <div class="p-4">{!! $term->description ?? '' !!}</div>
                </div>
             </div>
          </div>
       </div>
    </div>
    @include('admin.website.terms-and-conditions.edit-modal');
 </div>
@endsection

