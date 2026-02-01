@extends('layouts.admin')
@section('title','All Invoices')
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">
            <div class="card">
                <form method="GET" action="{{ route('investment.transaction.all-invoices.index') }}">
                    <div class="card-body">
                        <div class="row table-search-box">
                            <div class="col-sm-1 d-flex align-items-center">
                                <h4 class="project-details-card-header-title d-flex">
                                    <i class="bx bx-filter-alt bx-tada"></i>Filter
                                </h4>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select id="investment_type" class="form-control custom-input select2" name="investment_type">
                                        <option value="">--- Select A Type ---</option>
                                        @foreach ($investmentTypes as $investmentType)
                                            <option value="{{ $investmentType->id}}" {{ request('investment_type') == $investmentType->id ? 'selected' : ''}}>{{ $investmentType->name??'' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select id="project_id" class="form-control custom-input select2" name="project_id">
                                        <option value="">--- Select A Project ---</option>
                                        @foreach ($allprojects as $project)
                                            <option value="{{ $project->id}}" {{ request('project_id') == $project->id ? 'selected' : ''}}>{{ $project->project_name??'' }} ({{ $project->project_code??'' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <input id="from_date" class="form-control custom-input datepicker" name="from_date" placeholder="From Date" value="{{ request('from_date') }}">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <input id="to_date" class="form-control custom-input datepicker" name="to_date" placeholder="From Date" value="{{ request('to_date') }}">
                                </div>
                            </div>
                            {{-- <div class="col-sm-1">
                                <div class="form-group">
                                    <input type="text" name="search" placeholder="Transaction ID / Investor Name /Investor Phone / Transaction Type" class="form-control custom-input" value="{{ request('search') }}" />
                                </div>
                            </div> --}}

                            <div class="col-sm-1">
                                <a href="{{ route('investment.transaction.all-invoices.index') }}" class="relode-button" title="Reset Filter">
                                    <i class='bx bx-revision bx-tada'></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card card-round">
               <div class="card-header project-details-card-header">
                  <div class="d-flex align-items-center">
                     <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>All Invoices</h4>
                     <a href="javascript:void(0)"  id="download-invoices" type="submit" class="purchase-button ms-auto" title="Download"> <i class='bx bxs-download bx-tada' ></i>Download Zip</a>

                  </div>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table id="invoices-datatable" class="display table table-striped table-hover" style="width:100%">
                        <thead class="">
                            <tr role="row">
                                <th>Sl</th>
                                <th>Investor Info</th>
                                <th>Transaction Info</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actioned By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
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

@push('scripts')
<script>
    $(document).ready(function() {
        // --- DataTable Initialization (No changes here) ---
        var table = $('#invoices-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('investment.transaction.all-invoices.index') }}",
                data: function (d) {
                    d.search = $('input[name=search]').val();
                    d.investment_type = $('#investment_type').val();
                    d.project_id = $('#project_id').val();
                    d.project_from_date = $('#from_date').val();
                    d.project_to_date = $('#to_date').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'investor_info', name: 'investor_info'},
                {data: 'transaction_info', name: 'transaction_info'},
                {data: 'amount_info', name: 'amount_info'},
                {data: 'status', name: 'status'},
                {data: 'actioned_by', name: 'actioned_by'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            order: [[0, 'desc']]
        });

        // --- Function to reload the table ---
        function reloadTable() {
            table.ajax.reload();
        }

        // --- CORRECTED EVENT HANDLERS ---

        // HANDLER 1: When Investment Type changes, ONLY update the Project list.
        $('#investment_type').on('change', function () {
            let investment_type_id = $(this).val();
            let projectDropdown = $('#project_id');

            // Set a loading state
            projectDropdown.html('<option value="">Loading...</option>').prop('disabled', true);

            if (!investment_type_id) {
                projectDropdown.html('<option value="">--- Select A Project ---</option>').prop('disabled', false);
                reloadTable();
                return; // Stop here
            }

            $.ajax({
                url: "{{ route('investment.wise.projects') }}",
                method: 'GET',
                data: { investment_type: investment_type_id },
                success: function (response) {
                    projectDropdown.empty().append('<option value="">--- Select A Project ---</option>');

                    if (response.projects && response.projects.length > 0) {
                        $.each(response.projects, function (index, project) {
                            projectDropdown.append(`<option value="${project.id}">${project.project_name} (${project.project_code})</option>`);
                        });
                    } else {
                        projectDropdown.append('<option value="">No projects found</option>');
                    }

                    projectDropdown.prop('disabled', false);
                    projectDropdown.trigger('change');
                },
                error: function () {
                    projectDropdown.html('<option value="">Error loading projects</option>').prop('disabled', false);
                }
            });
        });

        $('#project_id').on('change', function () {
            reloadTable();
        });

        $('#from_date, #to_date').on('dp.change',function () {
            reloadTable();
        });

        $('input[name=search]').keyup(function() {
            reloadTable();
        });
    });
</script>


<script>
$(document).ready(function() {
    $('#download-invoices').on('click', function() {
        $('#download-invoices').prop('disabled', true);
    // Show the loading icon before sending the request
        Swal.fire({
            title: 'Processing...',
            text: 'Please wait while we generate your file.',
            allowOutsideClick: false, // Prevents user from closing it
            didOpen: () => {
                Swal.showLoading(); // Shows a loading spinner
            }
        });

    let data = {
        investment_type: $('#investment_type').val(),
        project_id: $('#project_id').val(),
        project_from_date: $('#from_date').val(),
        project_to_date: $('#to_date').val()
    };

    $.ajax({
    url: '{{ route("investment.wise.projects.invoices") }}',
    method: 'GET',
    data: data,
    // We need to tell jQuery to expect binary data (a blob)
    xhrFields: {
        responseType: 'blob'
    },
    success: function(blob, status, xhr) {
        // --- Success: The server sent a file ---

        // Get the filename from the Content-Disposition header if available
        let filename = "invoices.zip"; // Default filename
        const disposition = xhr.getResponseHeader('Content-Disposition');
        if (disposition && disposition.indexOf('attachment') !== -1) {
            const filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
            const matches = filenameRegex.exec(disposition);
            if (matches != null && matches[1]) {
                filename = matches[1].replace(/['"]/g, '');
            }
        }

        // Create a temporary URL for the blob object
        const url = window.URL.createObjectURL(blob);

        // Create a temporary, hidden anchor element
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        a.download = filename; // Use the extracted or default filename
        document.body.appendChild(a);

        // Programmatically click the anchor to trigger the download
        a.click();

        // Clean up by revoking the temporary URL and removing the anchor
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);

        // Re-enable the button
        $('#download-invoices').prop('disabled', false);

        // Optionally, show a success message
        Swal.fire({
            icon: 'success',
            title: 'Download Started!',
            text: 'Your file is being downloaded.',
            timer: 2500,
            showConfirmButton: false,
            timerProgressBar: true
        });
    },
    error: function(xhr) {
            console.log('Error:', xhr.responseText);
            let errorMessage = 'An unexpected error occurred.';

            if (xhr.responseText ) {
                errorMessage = 'Cannot process more than 100 invoices at once.'
            }

            Swal.fire({
                icon: 'error',
                title: 'Oops... Something went wrong!',
                text: errorMessage
            });
        }
    });
    });
});
</script>
@endpush
