@extends('layouts.admin')
@section('title','Project')
@push('styles')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
</style>
<style>
    .select2-container--bootstrap {
        z-index: 9999 !important;
    }
</style>

@endpush
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form method="GET" action="{{ route('investment.growup.projects.completed.index') }}">
                        <div class="card-body">
                            <div class="row table-search-box">
                                <div class="col-sm-1 d-flex align-items-center">
                                    <h4 class="project-details-card-header-title d-flex"><i class="bx bx-filter-alt bx-tada"></i>Filter</h4>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="project_category_id">Project Category</label>
                                        <select class="form-select select2" name="project_category_id" id="project_category_id">
                                            <option value="">Select Project Category</option>
                                            @foreach($projectCategories as $category)
                                            <option value="{{ $category->id }}" {{ request('project_category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->project_category_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="project_name">Project Name</label>
                                        <input type="text" name="project_name" placeholder="Project Name" class="form-control custom-input" value="{{ request('project_name') }}" id="project_name" />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="project_name">Project ID</label>
                                        <input type="text" name="project_id" placeholder="Project ID" class="form-control custom-input" value="{{ request('project_id') }}" id="project_id" />
                                    </div>
                                </div>

                                <div class="col-sm-1 ">
                                    <div class="form-group">
                                        <div class="fs-12" id="reset">Reset</div>
                                        <a href="{{ route('investment.growup.projects.completed.index') }}" name="reset" id="reset" class="relode-button" title="Reset Filter"><i class='bx bx-revision bx-tada'></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pb-2">
                            <div class="table-title">
                                <h4 class="project-details-card-header-title"><i class='bx bx-edit bx-tada'></i> GrowUP
                                    Projects</h4>
                            </div>
                        </div>
                    </div>

                    <!--Assign COA Modal-->
                    {{-- @include('admin.investment.growup-projects.project.partial.chartof-account-modal') --}}
                    <!--Assign COA Modal-->
                    <!--Assign Farmer Modal-->
                    @include('admin.investment.growup-projects.project.partial.assign-farmer-modal')
                    <!--Assign Farmer Modal-->
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        {{-- Give the table a new, specific ID --}}
                                        <table id="projects-datatable" class="display table table-striped table-hover" role="grid">
                                            <thead>
                                                <tr role="row">
                                                    <th class="">ID</th>
                                                    <th class="w-20">Project Name</th>
                                                    <th class="text-center">Date</th>
                                                    <th class="text-center ">Total Investment</th>
                                                    {{-- <th class="text-center w-15">Assigned Farmer</th> --}}
                                                    {{-- @can('Update Projects') --}}
                                                    {{-- <th class="text-center">Option's</th> --}}
                                                    {{-- @endcan --}}
                                                    {{-- @canany(['Update ProjectConfig', 'Delete ProjectConfig','Toggle ProjectConfig']) --}}
                                                    <th class="text-center">Action</th>
                                                    {{-- @endcanany --}}
                                                </tr>
                                            </thead>
                                            {{-- The tbody is now empty. Yajra will populate it. --}}
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--quick add security Modal-->
                                     {{-- @include('admin.investment.growup-projects.project.partial.quickadd-security-modal') --}}
                                    <!--quick add security Modal-->
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('admin.investment.growup-projects.project.partial.investment-list')
 {{-- @include('admin.investment.growup-projects.project.partial.edit-project-modal') --}}

@endsection
@push('scripts')
<script src="{{ asset('admin') }}/assets/js/plugin/tinymce/tinymce.min.js"></script>

<script>
    $(document).ready(function() {
        // --- DataTable initialization ---
        var table = $('#projects-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax:{
                url: '{{ route("project.completed.data") }}',
                data: function (d) {
                    d.project_category_id = $('#project_category_id').val();
                    d.project_name = $('#project_name').val();
                    d.project_id = $('#project_id').val();
                }
            },
            columns: [
                // Corresponds to addIndexColumn()
                { data: 'id', name: 'id', orderable: false, searchable: false },
                // Corresponds to addColumn('project_name_col', ...)
                { data: 'project_name_col', name: 'project_name_col', orderable: false, searchable: true },
                { data: 'project_date', name: 'project_date', orderable: false, searchable: true },
                { data: 'total_investment', name: 'total_investment', orderable: false, searchable: false },
                // { data: 'assigned_farmer', name: 'assigned_farmer', orderable: false, searchable: false },
                // { data: 'options', name: 'options', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        // --- EVENT DELEGATION FOR DELETE BUTTON ---
        // Use event delegation for the delete link since it's loaded dynamically
        $('#projects-datatable').on('click', '.delete-project-link', function(e) {
            e.preventDefault(); // Prevent the default link behavior
            var projectId = $(this).data('project-id');
            var form = $('#delete-project-form-' + projectId);

            // Use a confirmation dialog (like SweetAlert) before submitting
            if (confirm('Are you sure you want to delete this project?')) {
                form.submit();
            }
        });

        // --- EVENT DELEGATION FOR STATUS TOGGLE ---
        $('#projects-datatable').on('click', '.toggle-status', function() {
            // Find the closest form and submit it
            $(this).closest('form').submit();
        });

        $('#project_name, #project_id').on('keyup', function () {
            table.draw();
        });
        $('#project_category_id').on('change', function () {
            table.draw();
        });


    });
     $(document).on('shown.bs.modal', '.modal', function(event) {
        if (this.id.startsWith('project-description_')) {
            var button = $(event.relatedTarget);
            var projectId = button.data('project-id');

            // --- CORRECTED: Use the unique ID selector ---
            var textareaSelector = '#editor_' + projectId;
            var $textarea = $(textareaSelector);

            // Only initialize if the textarea exists and doesn't already have an editor
            if ($textarea.length && !$textarea.data('editor-instance')) {
                console.log("Initializing editor for " + textareaSelector);
                var editor = new RichTextEditor(textareaSelector, {
                    width: "100%",
                    height: "350px",
                    maxHeight: "400px",
                    minHeight: "200px"
                });
                $textarea.data('editor-instance', editor);
            }
        }
    });

    // Listener for when ANY modal is HIDDEN
    $(document).on('hidden.bs.modal', '.modal', function(event) {
        if (this.id.startsWith('project-description_')) {
            var projectId = this.id.replace('project-description_', '');

            // --- CORRECTED: Use the unique ID selector ---
            var textareaSelector = '#editor_' + projectId;
            var $textarea = $(textareaSelector);

            if ($textarea.length && $textarea.data('editor-instance')) {
                console.log("Cleaning up editor for " + textareaSelector);

                // --- MANUAL CLEANUP PROCESS ---
                // 1. Find the editor's main container (usually the next sibling)
                var editorContainer = $textarea.next('.rte-container');

                // 2. If the container is found, remove it from the page
                if (editorContainer.length) {
                    editorContainer.remove();
                }

                // 3. Show the original textarea again
                $textarea.show();

                // 4. Clear our custom data to allow re-initialization next time
                $textarea.data('editor-instance', null);
            }
        }
    });
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-project-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const projectId = this.getAttribute('data-project-id');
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
                        document.getElementById('delete-project-form-' + projectId).submit();
                    }
                });
            });
        });
    });
    // sweet alert for active in active
    $('.toggle-status').on('change', function (e) {
        e.preventDefault();

        const checkbox = $(this);
        const isChecked = checkbox.is(':checked');
        const statusText = isChecked ? 'Inactive' : 'Active';
        const form = checkbox.closest('form');

        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to change the status to "${statusText}".`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, change it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit(); // Submit the form
            } else {
                checkbox.prop('checked', !isChecked); // Revert switch
            }
        });
    });
</script>

<script>

$(document).ready(function(){
    // tinymce.init({
    //     selector: '#tinyTextarea',
    //     height: 200,
    //     plugins: [
    //         'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
    //         'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
    //         'insertdatetime', 'media', 'table', 'help', 'wordcount'
    //     ],
    //     toolbar: 'undo redo | blocks | ' +
    //     'bold italic backcolor | alignleft aligncenter ' +
    //     'alignright alignjustify | bullist numlist outdent indent | ' +
    //     'removeformat | help',
    //     content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
    // });


    $(document).on('change', '.enable-all-modules', function(){
        console.log('Enable all modules');

        var projectId = $(this).data('project-id');
        var isChecked = $(this).is(':checked');

        // This selector remains mostly the same, as it correctly finds related checkboxes at the moment of the click.
        $('input[type="checkbox"][data-id$="_' + projectId + '"]').each(function(){
            $(this).prop('checked', isChecked);

            // Trigger the change event on each checkbox so the logic below also runs for them
            $(this).trigger('change');
        });
    });

    // --- DELEGATED EVENT for individual checkboxes to enable/disable their hidden inputs ---
    // This is a new, more robust way to handle the enable/disable logic.
    $(document).on('change', '.form-check-input[type="checkbox"]', function() {
        var id = $(this).data('id');
        var hiddenInput = $('.hidden-security-id-' + id);
        // If the checkbox is checked, enable its corresponding hidden input. Otherwise, disable it.
        hiddenInput.prop('disabled', !$(this).is(':checked'));
    });


    $(document).on('click', '.add-key-button', function() {
        // Find the container row, which is identified by an ID starting with "project-keys-"
        var containerRow = $(this).closest('.modal-body').find('div[id^="project-keys-"]');

        // This is the HTML for an entire new col-6 block.
        var newkeyColumn = `
            <div class="col-lg-12 mb-3">
                <div class="custom-border-success-1 rounded h-100">
                    <div class="card-body p-2 px-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <input type="hidden" name="key_point_id[]" value="">
                            <h5 class="p-0 m-0 client-main-title">key</h5>
                            <button type="button" class="action-btn-info p-2 h-10 w-auto fs-10 add-key-button" style="display: none;">
                            <i class="bx bx-plus me-1"></i> Add key
                            </button>
                            {{-- The "Remove" button for the column. It's hidden on the first one. --}}
                            <button type="button" class="action-btn-danger p-2 h-10 w-auto fs-10 remove-key-col-button" >
                                <i class='bx bx-x'></i> Remove key
                            </button>
                        </div>
                    </div>
                    <div class="p-3 pt-2 pb-2 card-body client-details-inner">
                        <div class="row">
                            <div class="col-md-5 mb-2">
                                <input type="text" class="form-control custom-input" name="key_title[]" placeholder="key Title" >
                            </div>
                            <div class="col-md-7">
                                <textarea class="form-control custom-input-s" name="key_description[]" rows="4" placeholder="Key Description"></textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </div>`;

        // Append the new column to the row
        containerRow.append(newkeyColumn);
    });

    // --- EVENT for Removing an entire "Overview" column ---
    $(document).on('click', '.remove-key-col-button', function() {
        // Find the closest parent 'col-lg-6' and remove it
        $(this).closest('.col-lg-12').remove();
    });

});


$(document).ready(function () {
    $(document).on('click', '.show-investment-list', function () {
        let projectId = $(this).data('id');

        let $container = $('#dynamicList');
        $container.html('<div class="text-center py-4">Loading...</div>');

        $.ajax({
            url: '/dashboard/investment/grow-up-project/project/investor/list/' + projectId,
            type: 'GET',
            success: function(response) {
            console.log("Response from server:", response);

            if (response.success) {
                let investments = response.data;
                let html = `
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Investor Name</th>
                                <th>Investor ID</th>
                                <th>Invested Amount</th>
                                <th>Date</th>
                                <!-- add more columns as needed -->
                            </tr>
                        </thead>
                        <tbody>
                `;

                investments.forEach(function(item, index) {
                    const createdAt = item.created_at
                        ? new Date(item.created_at).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        })
                        : '';

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td class="project-details-card-header-title">${item.investor ? item.investor.name : 'N/A'}</td>
                            <td>${item.investor ? item.investor.investor_code || '' : ''}</td>
                            <td>${item ? item.amount || '' : ''} BDT</td>
                            <td>${createdAt}</td>
                        </tr>
                    `;
                });


                html += `</tbody></table>`;

                $container.html(html);  // Assuming $container is the container where you want to show the table
            } else {
                $container.html('<p>No data found.</p>');
            }
        }
        ,
            error: function () {
                $container.html('<div class="text-danger text-center py-4">Failed to load investment data.</div>');
            }
        });
    });
});


</script>
@endpush

