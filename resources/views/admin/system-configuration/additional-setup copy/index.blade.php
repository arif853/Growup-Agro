@extends('layouts.admin')
@section('title','Additional Setup')
@section('content')
<div class="container">
    <div class="page-inner">
       <div class="row">
          <div class="col-md-12">
             <div class="row">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header project-details-card-header">
                            <h4 class="project-details-card-header-title"><i class='bx bx-slider bx-tada'></i> Additional Setups</h4>
                        </div>
                        <div class="card-body overflow-y-auto" style="max-height: 80vh;">
                            <div class="nav flex-column nav-pills nav-secondary nav-pills-no-bd" id="v-pills-tab-without-border" role="tablist" aria-orientation="vertical">
                                <a class="nav-link {{ session('activeTab') == 'relation' || !session('activeTab') ? 'active' : '' }} mx-3" id="relation-tab-nobd" data-bs-toggle="pill" href="#relation-nobd" role="tab"
                                    aria-controls="relation-nobd" aria-selected="false" tabindex="-1">Relation</a>
                                <a class="nav-link {{ session('activeTab') == 'project-security-information' ? 'active' : '' }} mx-3" id="project-security-information-tab-nobd" data-bs-toggle="pill" href="#project-security-information-nobd" role="tab"
                                    aria-controls="project-security-information-nobd" aria-selected="false" tabindex="-1">Project Security Information</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                   <div class="tab-content" id="v-pills-without-border-tabContent">
                        <div class="tab-pane fade {{ session('activeTab') == 'relation' || !session('activeTab') ? 'show active' : '' }}" id="relation-nobd" role="tabpanel" aria-labelledby="relation-tab-nobd">
                        @include('admin.system-configuration.additional-setup.relation.create-modal')
                         <div class="card">
                            <div class="card-header project-details-card-header">
                               <div class="d-flex align-items-center">
                                  <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada' ></i>Relation</h4>
                                  @can('Create AdditionalSetting')
                                  <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#Modal-relation">
                                      <i class='bx bx-message-square-add bx-tada' ></i> Add Relation</a>
                                  @endcan
                               </div>
                            </div>
                            <div class="card-body">
                               <div class="table-responsive">
                                  <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                     <div class="row">
                                        <div class="col-sm-12">
                                            <table  class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                                <thead class="">
                                                   <tr role="row">
                                                      <th class="text-center">Sl</th>
                                                      <th class="text-start">Relation</th>
                                                      <th class="text-center">Status</th>
                                                      <th class="text-center">Action</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                  @foreach ($relations as $relation)
                                                   <tr role="row" class="odd">
                                                      <td class="sorting_1 text-center">{{ $loop->iteration }}</td>
                                                      <td class="text-start">{{ $relation->name }}</td>
                                                      <td class="text-center">
                                                        @can('Toggle AdditionalSetting')

                                                        <form action="{{ route('relation.toggle', $relation->id) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit" class="btn {{ $relation->status == 1 ? 'status-box-1' : 'status-box-1' }}">
                                                                {{ $relation->status == 1 ? 'Active' : 'Inactive' }}
                                                            </button>
                                                        </form>
                                                        @endcan
                                                      </td>
                                                      <td class="text-center">
                                                         <div class="form-button-action">
                                                            @can('Update AdditionalSetting')
                                                            <button class="btn btn-primary btn-link btn-lg me-2" data-bs-toggle="modal" data-bs-target="#Modal-relation-edit-{{ $relation->id }}">
                                                            <i class='bx bxs-edit bx-tada' ></i> </button>
                                                            @endcan
                                                            @can('Delete AdditionalSetting')
                                                            <a href="#" id="delete-relation-link" title="delete"
                                                                class="btn btn-link btn-danger btn-lg"
                                                                data-relation-id="{{ $relation->id }}">
                                                                <i class='bx bx-trash-alt'></i>
                                                            </a>

                                                            <form id="delete-relation-form-{{ $relation->id }}"
                                                                action="{{ route('relation.destroy', $relation->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                            @endcan
                                                         </div>
                                                      </td>
                                                      @include('admin.system-configuration.additional-setup.relation.edit-modal')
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
                   <div class="tab-content" id="v-pills-without-border-tabContent">
                        <div class="tab-pane fade {{ session('activeTab') == 'project-security-information'? 'show active' : '' }}" id="project-security-information-nobd" role="tabpanel" aria-labelledby="project-security-information-tab-nobd">
                        @include('admin.system-configuration.additional-setup.project-security-information.create-modal')
                         <div class="card">
                            <div class="card-header project-details-card-header">
                               <div class="d-flex align-items-center">
                                  <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada' ></i>Add Project Security Information</h4>
                                  @can('Create AdditionalSetting')
                                  <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal" data-bs-target="#Modal-project-security-information">
                                      <i class='bx bx-message-square-add bx-tada' ></i> Add Project Security Information</a>
                                  @endcan
                               </div>
                            </div>
                            <div class="card-body">
                               <div class="table-responsive">
                                  <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                     <div class="row">
                                        <div class="col-sm-12">
                                            <table  class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                                <thead class="">
                                                   <tr role="row">
                                                      <th class="text-center">Sl</th>
                                                      <th class="text-start">Name</th>
                                                      <th class="text-center">Status</th>
                                                      <th class="text-center">Action</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                  @foreach ($projectSecurityInformations as $projectSecurityInformation)
                                                   <tr role="row" class="odd">
                                                      <td class="sorting_1 text-center">{{ $loop->iteration }}</td>
                                                      <td class="text-start">{{ $projectSecurityInformation->name }}</td>
                                                      <td class="text-center">
                                                        @can('Toggle AdditionalSetting')
                                                        <form action="{{ route('project-security-information.toggle', $projectSecurityInformation->id) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit" class="btn {{ $projectSecurityInformation->status == 1 ? 'status-box-1' : 'status-box-1' }}">
                                                                {{ $projectSecurityInformation->status == 1 ? 'Active' : 'Inactive' }}
                                                            </button>
                                                        </form>
                                                        @endcan
                                                      </td>
                                                      <td class="text-center">
                                                         <div class="form-button-action">
                                                            @can('Update AdditionalSetting')
                                                            <button class="btn btn-primary btn-link btn-lg me-2" data-bs-toggle="modal" data-bs-target="#Modal-project-security-information-edit-{{ $projectSecurityInformation->id }}">
                                                            <i class='bx bxs-edit bx-tada' ></i> </button>
                                                            @endcan
                                                            @can('Delete AdditionalSetting')
                                                            <a href="#" id="delete-project_security_information-link" title="delete"
                                                                class="btn btn-link btn-danger btn-lg"
                                                                data-project_security_information-id="{{ $projectSecurityInformation->id }}">
                                                                <i class='bx bx-trash-alt'></i>
                                                            </a>

                                                            <form id="delete-project_security_information-form-{{ $projectSecurityInformation->id }}"
                                                                action="{{ route('project-security-information.destroy', $projectSecurityInformation->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                            @endcan
                                                         </div>
                                                      </td>
                                                      @include('admin.system-configuration.additional-setup.project-security-information.edit-modal')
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
          </div>
       </div>
    </div>
 </div>
@endsection
@push('scripts')
{{-- sweat alert for multiple crud using funtion--}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function handleDelete(deleteLink, entityType) {
            const entityId = deleteLink.getAttribute(`data-${entityType}-id`);
            console.log(entityId);

            console.log(`delete-${entityType}-id`);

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
                    console.log(`delete-${entityType}-form-${entityId}`);

                    document.getElementById(`delete-${entityType}-form-${entityId}`).submit();
                }
            });
        }
        const deleteLinks = document.querySelectorAll('[id^="delete-"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const entityType = deleteLink.id.split('-')[1];
                handleDelete(deleteLink, entityType);
            });
        });
    });
</script>

@endpush
