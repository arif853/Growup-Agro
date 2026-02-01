@extends('layouts.admin')
@section('title','Project Configuration')
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-6">
            <div class="card card-round">
               <div class="card-header project-details-card-header">
                  <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                     <div class="table-title">
                        <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i>Business Type</h4>
                     </div>
                     @can('Create ProjectConfig')
                        <div class="multi-button-area ms-md-auto">
                            <a href="#" class="purchase-button" data-bs-toggle="modal" data-bs-target="#addRowModal-business"><i class="bx bx-message-square-add bx-tada"></i>Add New</a>
                        </div>
                     @endcan
                  </div>
               </div>
               <!--CREATE Business type Modal-->
                @include('admin.investment.growup-projects.project-config.partial.business-type.add-modal')

               <div class="card-body">
                  <div class="table-responsive">
                     <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                        <div class="row">
                           <div class="col-sm-12">
                              <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                 <thead class="">
                                    <tr role="row">
                                       <th>Sl</th>
                                       <th>Business Type Name</th>
                                       <th class="text-center"></th>
                                       @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig'])
                                       <th class="text-center">Action</th>
                                       @endcanany
                                    </tr>
                                 </thead>
                                 <tbody>
                                    @foreach ($businesstypes as $key=>$businesstype)
                                    <tr role="row" class="odd">
                                       <td class="sorting_1">{{$key+1}}</td>
                                       <td>
                                          <p class="expense-title-1 mb-0">{{$businesstype->name}}</p>
                                          <p class="fs-12 m-0 p-0 mt-1 fw-300 client-details-title-2"><b>Business Type ID:</b> <span class="text-dark">({{$businesstype->code}})</span></p>
                                       </td>
                                       <td class="text-center">
                                          <div class="border border-dashed bg-white rounded p-2 m-0">
                                             <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                   <span class="d-block border border-2 h-15 border-success rounded-5 me-2"></span>
                                                   <div class="text-start">
                                                      <p class="project-semi-title-3">Business Type Inside</p>
                                                   </div>
                                                </div>
                                                <button type="button" class="d-flex align-items-center custom-border-success-1 btn p-1 px-2 custom-bg-success-100 fs-10 text-black-1 brn-business-type" data-id="{{$businesstype->id}}"
                                                   data-bs-toggle="modal" data-bs-target="#projectListModalBusinessType">
                                                <span class="me-2 project-semi-title-3">{{$businesstype->projects->count()}}</span>
                                                </button>
                                             </div>
                                          </div>
                                       </td>
                                       @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig'])
                                       <td class="text-center">
                                            @can('Toggle ProjectConfig')
                                            <form
                                                action="{{ route('investment.growup.business-types.toggle-status', $businesstype->id) }}"
                                                method="GET" class="d-inline p-0 m-0">
                                                <div class="button r" id="button-1">
                                                    <input type="checkbox"
                                                    class="checkbox status-toggle"
                                                    data-entity="Business Type"
                                                    onchange="event.preventDefault();"
                                                    {{ $businesstype->status == 0 ? 'checked' : '' }}>

                                                    <div class="knobs"></div>
                                                    <div class="layer"></div>
                                                </div>
                                            </form>
                                            @endcan
                                          <div class="mt-2 form-button-action align-items-center">
                                            @can('Update ProjectConfig')
                                             <a class="btn btn-primary btn-link btn-md "  data-bs-toggle="modal" data-bs-target="#editRowModal-business-{{$businesstype->id}}" data-bs-title="Edit Business Type">
                                             <i class="bx bxs-edit bx-tada"></i> </a>
                                             @endcan
                                             @can('Delete ProjectConfig')
                                            <form id="deleteBusinessType-{{ $businesstype->id }}"
                                                action="{{ route('investment.growup.business-types.destroy', $businesstype->id) }}"
                                                method="POST">
                                                @csrf
                                                <a href="#"
                                                class="btn btn-warning btn-link btn-md"
                                                onclick="confirmBusinessTypeDelete(event, {{ $businesstype->id }})"
                                                data-bs-toggle="tooltip"
                                                data-bs-title="Delete">
                                                <i class="bx bx-trash-alt"></i>
                                                </a>
                                            </form>
                                            @endcan

                                          </div>
                                       </td>
                                       @endcanany
                                    </tr>
                                    <!--Edit Business type Modal-->
                                    @include('admin.investment.growup-projects.project-config.partial.business-type.edit-modal')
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
         @include('admin.investment.growup-projects.project-config.partial.business-type.project-list')
         <div class="col-md-6">
            <div class="card card-round">
               <div class="card-header project-details-card-header">
                  <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                     <div class="table-title">
                        <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i>Investment Type</h4>
                     </div>
                     @can('Create ProjectConfig')
                     <div class="multi-button-area ms-md-auto">
                        <a href="#" class="purchase-button" data-bs-toggle="modal" data-bs-target="#addRowModal-investment"><i class="bx bx-message-square-add bx-tada"></i>Add New</a>
                     </div>
                     @endcan
                  </div>
               </div>
                <!--CREATE Investment type Modal-->
                @include('admin.investment.growup-projects.project-config.partial.investment-type.add-modal')
                <div class="card-body">
                    <div class="table-responsive">
                        <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                            <div class="row">
                            <div class="col-sm-12">
                                <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                    <thead class="">
                                        <tr role="row">
                                        <th>Sl</th>
                                        <th>Investment Type Name</th>
                                        <th class="text-center"></th>
                                        @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig'])
                                        <th class="text-center">Action</th>
                                        @endcanany
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($investmenttypes as $key=>$investmenttype)
                                        <tr role="row" class="odd">
                                        <td class="sorting_1">{{$key+1}}</td>
                                        <td>
                                            <p class="expense-title-1 mb-0">{{$investmenttype->name}}</p>
                                            <p class="fs-12 m-0 p-0 mt-1 fw-300 client-details-title-2"><b>Investment Type ID:</b> <span class="text-dark">({{$investmenttype->code}})</span></p>
                                        </td>
                                        <td class="text-center">
                                            <div class="border border-dashed bg-white rounded p-2 m-0">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center">
                                                    <span class="d-block border border-2 h-15 border-success rounded-5 me-2"></span>
                                                    <div class="text-start">
                                                        <p class="project-semi-title-3">Investment Type Inside</p>
                                                    </div>
                                                    </div>
                                                    <button type="button" class="d-flex align-items-center custom-border-success-1 btn p-1 px-2 custom-bg-success-100 fs-10 text-black-1 btn-investment-type" data-id="{{$investmenttype->id}}"
                                                    data-bs-toggle="modal" data-bs-target="#projectListModalInvestmentType">
                                                    <span class="me-2 project-semi-title-3">{{$investmenttype->projects->count()}}</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig'])
                                        <td class="text-center">
                                            @can('Toggle ProjectConfig')
                                            <form
                                                action="{{ route('investment.growup.investment-types.toggle-status', $investmenttype->id) }}"
                                                method="GET" class="d-inline p-0 m-0">
                                                <div class="button r" id="button-1">
                                                    <input type="checkbox"
                                                    class="checkbox status-toggle"
                                                    data-entity="Investment Type"
                                                    onchange="event.preventDefault();"
                                                    {{ $investmenttype->status == 0 ? 'checked' : '' }}>

                                                    <div class="knobs"></div>
                                                    <div class="layer"></div>
                                                </div>
                                            </form>
                                            @endcan
                                            <div class="mt-2 form-button-action align-items-center">
                                                @can('Update ProjectConfig')
                                                <a class="btn btn-primary btn-link btn-md " data-bs-toggle="modal" data-bs-target="#editRowModal-investment-{{$investmenttype->id}}" data-bs-title="Edit Salary">
                                                <i class="bx bxs-edit bx-tada"></i> </a>
                                                @endcan
                                                @can('Delete ProjectConfig')
                                                <form id="deleteInvestmentType-{{ $investmenttype->id }}"
                                                    action="{{ route('investment.growup.investment-types.destroy', $investmenttype->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <a href="#"
                                                    class="btn btn-warning btn-link btn-md"
                                                    onclick="confirmInvestmentTypeDelete(event, {{ $investmenttype->id }})"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-title="Delete">
                                                    <i class="bx bx-trash-alt"></i>
                                                    </a>
                                                </form>
                                                @endcan
                                            </div>
                                        </td>
                                        @endcanany
                                        </tr>
                                        <!--Edit Investment type Modal-->
                                        @include('admin.investment.growup-projects.project-config.partial.investment-type.edit-modal')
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
         @include('admin.investment.growup-projects.project-config.partial.investment-type.project-list')
      </div>
   </div>
</div>
@endsection
@push('scripts')
<script>
function confirmBusinessTypeDelete(event, id) {
    event.preventDefault();

    Swal.fire({
        title: 'Are you sure?',
        text: 'This Business Type will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`deleteBusinessType-${id}`).submit();
        }
    });
}


function confirmInvestmentTypeDelete(event, id) {
    event.preventDefault();

    Swal.fire({
        title: 'Are you sure?',
        text: 'This Investment Type will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`deleteInvestmentType-${id}`).submit();
        }
    });
}
</script>

<script>
    $(document).ready(function () {
        $('.status-toggle').on('change', function (e) {
            e.preventDefault(); // prevent immediate form submit

            const checkbox = $(this);
            const form = checkbox.closest('form');
            const isChecked = checkbox.is(':checked');
            const entity = checkbox.data('entity') || 'item';
            const newStatus = isChecked ? 'Inactive' : 'Active';

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to set this ${entity} as ${newStatus}.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                } else {
                    checkbox.prop('checked', !isChecked); // revert toggle
                }
            });
        });
    });




$(document).on('click', '.brn-business-type', function () {
    let businessTypeId = $(this).data('id');

    $.ajax({
        url: "{{ route('investment.growup.project.byBusinessType') }}",
        type: "GET",
        data: {
            business_type_id: businessTypeId
        },
        success: function (response) {
            if (response.success) {
                let projects = response.data;
                let html = `
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Project Name</th>
                                <th>Project ID</th>
                                <th>Created At</th>
                                <!-- Add more columns if needed -->
                            </tr>
                        </thead>
                        <tbody>
                `;

                projects.forEach(function (project, index) {
                    let formattedDate = 'N/A';
                    if (project.created_at) {
                        let dateObj = new Date(project.created_at);
                        formattedDate = dateObj.toLocaleDateString('en-US', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        }); // e.g. "15 Nov, 2023"
                    }

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${project.project_name ?? 'N/A'}</td>
                            <td>${project.project_code ?? 'N/A'}</td>
                            <td>${formattedDate}</td>
                        </tr>
                    `;
                });

                html += `</tbody></table>`;

                $('#projectListModalBusinessType .modal-body').html(html);
            } else {
                $('#projectListModalBusinessType .modal-body').html('<p class="text-danger">No projects found.</p>');
            }
        },
        error: function () {
            $('#projectListModalBusinessType .modal-body').html('<p class="text-danger">An error occurred while fetching data.</p>');
        }
    });
});





$(document).on('click', '.btn-investment-type', function () {
    let investmentTypeId = $(this).data('id');

    $.ajax({
        url: "{{ route('investment.growup.project.byInvestmentType') }}",
        type: "GET",
        data: {
            investment_type_id: investmentTypeId
        },
        success: function (response) {
            if (response.success) {
                let projects = response.data;
                let html = `
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Project Name</th>
                                <th>Project ID</th>
                                <th>Created At</th>
                                <!-- Add more columns if needed -->
                            </tr>
                        </thead>
                        <tbody>
                `;

                projects.forEach(function (project, index) {
                    let formattedDate = 'N/A';
                    if (project.created_at) {
                        let dateObj = new Date(project.created_at);
                        formattedDate = dateObj.toLocaleDateString('en-US', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        }); // e.g. "15 Nov, 2023"
                    }

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${project.project_name ?? 'N/A'}</td>
                            <td>${project.project_code ?? 'N/A'}</td>
                            <td>${formattedDate}</td>
                        </tr>
                    `;
                });

                html += `</tbody></table>`;

                $('#projectListModalInvestmentType .modal-body').html(html);
            } else {
                $('#projectListModalInvestmentType .modal-body').html('<p class="text-danger">No projects found.</p>');
            }
        },
        error: function () {
            $('#projectListModalInvestmentType .modal-body').html('<p class="text-danger">An error occurred while fetching data.</p>');
        }
    });
});

</script>

@endpush
