@extends('layouts.admin')
@section('title','Privacy and Policy')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="card card-round">
                <div class="card-header project-details-card-header">
                   <div class="d-flex align-items-center">
                      <h4 class="project-details-card-header-title"><i class='bx bx-info-circle bx-tada' ></i> Privacy and Policy</h4>
                      <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#edit_privacy"><i class='bx bx-edit bx-tada' ></i> Edit Privacy and Policy</a>
                   </div>
                </div>

                <div class="card-body">
                    <div class="p-4">{!! $privacy->description ?? '' !!}</div>
                </div>
             </div>
          </div>
       </div>
    </div>
    @include('admin.website.privacy-and-policy.edit-modal');
 </div>
@endsection

