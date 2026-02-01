@extends('layouts.admin')
@section('title','Wallet Deposit')
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">
            <div class="card">
               <div class="card-body">
                  <div class="row table-search-box">

                     <div class="col-sm-2">
                        <div class="form-group">
                            <label for="from_date">Status</label>
                            <select name="status" class="form-select custom-input" id="status">
                                <option value="">All</option>
                                <option value="approved">Approved</option>
                                <option value="pending">Pending</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="from_date">From Date</label>
                            <input type="text" name="from_date" class="form-control custom-input datepicker" id="from_date" value="{{ request('from_date') }}" placeholder="From Date"/>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="to_date">To Date</label>
                            <input type="text" name="to_date" class="form-control custom-input datepicker" id="to_date" value="{{ request('to_date') }}" placeholder="To Date"/>
                        </div>
                    </div>
                     <div class="col-sm-3">
                        <div class="form-group">
                            <label for="search">Search</label>
                           <input type="text" name="search" placeholder="Investor ID / Mobile no. / Name" class="form-control custom-input" />
                        </div>
                     </div>
                     <div class="col-sm-1 pt-4">
                        <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                     </div>
                  </div>
               </div>
            </div>

            <div class="card card-round">
               <div class="card-header project-details-card-header">
                  <div class="d-flex align-items-center">
                     <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Wallet Deposit</h4>
                  </div>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                        <div class="row">
                           <div class="col-sm-12">
                              <table id="wallet-deposit-datatable"
                                 class="display table table-striped table-hover basic-datatables" role="grid"
                                 aria-describedby="add-row_info">
                                 <thead class="">
                                    <tr role="row">
                                       <th class="">Sl</th>
                                       <th class="text-center ">Investor Name</th>
                                       <th class="text-center">Documents</th>
                                       <th class="text-center">Media</th>
                                       <th class="text-center">Status</th>
                                       <th class="text-center">Actioned By</th>
                                       <th class="text-center">Action</th>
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
      </div>
   </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#wallet-deposit-datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('investment.transaction.wallet-deposit.index') }}",
            data: function (d) {
                d.search = $('input[name=search]').val();
                d.from_date = $('input[name=from_date]').val();
                d.to_date = $('input[name=to_date]').val();
                d.status = $('select[name=status]').val();
            }
        },
        columns: [
            { data: 'id', name: 'id', orderable: false, searchable: false },
            {data: 'investor', name: 'investor'},
            {data: 'deposit', name: 'deposit'},
            {data: 'media', name: 'media'},
            {data: 'status', name: 'status'},
            {data: 'actioned_by', name: 'actioned_by'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[0, 'desc']]
    });

    $('input[name=search]').keyup(function() {
        $('#wallet-deposit-datatable').DataTable().ajax.reload();
    });

    $('.relode-button').click(function() {
        $('input[name=search]').val('');
        $('#wallet-deposit-datatable').DataTable().ajax.reload();
    });

    $('#from_date, #to_date').on('dp.change',function () {
        $('#wallet-deposit-datatable').DataTable().ajax.reload();
    });
    $('#status').change(function() {
        $('#wallet-deposit-datatable').DataTable().ajax.reload();
    });
    // Use event delegation for dynamic content
    $(document).on('click', '.approve-btn', function() {
        const depositId = $(this).data('id');
        const modal = $('#wallet-deposit-modal-' + depositId);
        const note = modal.find('textarea[name="note"]').val();

        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to approve this deposit request!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, approve it!'
        }).then((result) => {
            if (result.isConfirmed) {
                processDepositRequest(depositId, 'approve', note);
            }
        });
    });

    $(document).on('click', '.reject-btn', function() {
        const depositId = $(this).data('id');
        const modal = $('#wallet-deposit-modal-' + depositId);
        const note = modal.find('textarea[name="note"]').val();

        if (!note.trim()) {
            Swal.fire({
                title: 'Note Required',
                text: "Please provide a reason for rejecting this deposit request.",
                icon: 'warning',
                confirmButtonColor: '#3085d6',
            });
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to reject this deposit request!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, reject it!'
        }).then((result) => {
            if (result.isConfirmed) {
                processDepositRequest(depositId, 'reject', note);
            }
        });
    });

    function processDepositRequest(depositId, action, note) {
        $.ajax({
            url: "{{ route('deposit-requests.process', ':id') }}".replace(':id', depositId),
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                action: action,
                note: note
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#wallet-deposit-modal-' + depositId).modal('hide');
                        $('#wallet-deposit-datatable').DataTable().ajax.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Something went wrong',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }
});
</script>
@endpush
