@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<div id="coa-container"></div>

<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                        <div class="table-title">
                            <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada' ></i> Assign Chart of Account</h4>
                        </div>
                    </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <label for="project-select" class="form-label">Select Project</label>
                                    <select id="project-select" name="project_id" class="form-select select2">
                                        <option value="">-- Select Project --</option>
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-4">Chart of Accounts Tree</h4>
                    </div>
                    <div class="card-body">
                        <div id="coaTreeView"></div>
                        <div class="mt-4 d-flex justify-content-end">
                            <button id="saveCoaAssignments" type="submit" class="btn btn-success">Save</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jstree@3.3.12/dist/themes/default/style.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        .loading-overlay {
            position: relative;
        }
        .loading-overlay::after {
            content: "Loading...";
            position: absolute;
            background: rgba(255,255,255,0.8);
            top: 0; left: 0;
            right: 0; bottom: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 18px;
            color: #333;
            z-index: 10;
        }
    </style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jstree@3.3.12/dist/jstree.min.js"></script>
<script>
    $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#saveCoaAssignments').on('click', function () {
            const selectedCoaIds = $('#coaTreeView').jstree('get_checked');
            const projectId = $('#project-select').val();

            if (!projectId) {
                alert('Please select a project first.');
                return;
            }

            $.ajax({
                url: `/dashboard/investment/chart-of-account/assign-project-coa/store/${projectId}`,
                type: 'POST',
                data: {
                    coa_ids: selectedCoaIds,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message || 'COAs assigned successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // Reload the page after the alert closes
                    });;
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Something went wrong!',
                    });
                }
            });
        });


        // On project change, load assigned COAs and pre-check
       $('#project-select').on('change', function () {
            const projectId = $(this).val();

            if (!projectId) return;

            $('#coa-container').addClass('loading');

            $.get(`/dashboard/investment/chart-of-account/assign-project-coa/projects/${projectId}/assigned-coas`, function (assignedIds) {
                chartOfAccountsTree(assignedIds);
                $('#coa-container').removeClass('loading');
            });
        });


        function chartOfAccountsTree(selectedIds = []) {
            $('#coaTreeView').jstree('destroy').empty(); // Reset tree if reloading

            $('#coaTreeView').jstree({
                'core': {
                    'data': {
                        'url': '/dashboard/investment/chart-of-account/tree',
                        'dataType': 'json'
                    },
                    'themes': {
                        'responsive': true,
                        'variant': 'large',
                        'dots': true,
                        'icons': true
                    },
                    'check_callback': true
                },
                'plugins': ['types', 'checkbox'],
                'checkbox': {
                    'three_state': true,
                    'cascade': 'down+up',
                    'tie_selection': false
                },
            }).on('ready.jstree', function () {
                $('#coaTreeView').jstree('open_all');

                // Select pre-assigned nodes
                selectedIds.forEach(function (id) {
                    $('#coaTreeView').jstree('check_node', id.toString());
                });
            }).on('hover_node.jstree', function (e, data) {
                const node = data.node;
                const title = `${node.data?.type_label || ''} | ${node.data?.code} - ${node.data?.name}`;
                $(`#${node.id}_anchor`).attr('title', title);
            });
        }

        chartOfAccountsTree();
    });

</script>

@endpush
