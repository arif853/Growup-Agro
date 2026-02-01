@extends('layouts.admin')
@section('title','Withdraw')
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-12">
            <div class="card">
               <div class="card-body">
                    <div class="row table-search-box pt-3 pb-2">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <select class="form-select form-control custom-input" name="status" id="status">
                                    <option value="all">All Status</option>
                                    <option value="approved">Approved</option>
                                    <option value="pending">Pending</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <input type="text" name="from_date" id="from_date" class="form-control custom-input datepicker"
                                    value="{{ request('from_date') }}" placeholder="From Date">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <input type="text" name="to_date" id="to_date" class="form-control custom-input datepicker"
                                    value="{{ request('to_date') }}" placeholder="To Date">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <input type="text" name="search" id="search"
                                    placeholder="Investor ID / Mobile no. / Name"
                                    class="form-control custom-input" />
                            </div>
                        </div>
                        <div class="col-sm-1">
                            <a class="relode-button"><i class='bx bx-revision bx-tada' ></i></a>
                        </div>

                    </div>

                  </div>
               </div>
            </div>

            <div class="card card-round">
               <div class="card-header project-details-card-header">
                  <div class="d-flex align-items-center">
                     <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Withdraw</h4>
                  </div>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                        <div class="row">
                           <div class="col-sm-12">
                              <table id="withdraw-history-datatable"
                                 class="display table table-striped table-hover basic-datatables" role="grid"
                                 aria-describedby="add-row_info">
                                 <thead class="">
                                    <tr role="row">
                                       <th class="">Sl</th>
                                       <th class="text-center">Investor Name</th>
                                       <th class="text-center">Withdraw</th>
                                       <th class="text-center">Date</th>
                                       <th class="text-center ">Status</th>
                                       <th class="text-center">Approved By</th>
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
    var withdrawTable = $('#withdraw-history-datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('investment.transaction.withdraw.index') }}",
            data: function (d) {
                d.search    = $('[name="search"]').val();
                d.from_date = $('[name="from_date"]').val();
                d.to_date   = $('[name="to_date"]').val();
                d.status    = $('[name="status"]').val();
            }
        },
        columns: [
            { data: 'id', name: 'id', orderable: false, searchable: false },
            { data: 'investor', name: 'investor' },
            { data: 'withdraw', name: 'withdraw' },
            { data: 'date', name: 'date' },
            { data: 'status', name: 'status' },
            { data: 'response_by', name: 'response_by' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
        order: [[0, 'desc']]
    });

    // 🔎 Search (Enter key only)
    $('[name="search"]').on('keyup', function(e) {
        // if (e.keyCode === 13) {
            withdrawTable.ajax.reload();
        // }
    });

    // 📅 Date filter
    $('[name="from_date"], [name="to_date"]').on('dp.change', function () {
        withdrawTable.ajax.reload();
    });

    // 📌 Status filter
    $('[name="status"]').change(function() {
        withdrawTable.ajax.reload();
    });

    // 🔄 Reload button (reset all filters)
    $('.relode-button').click(function() {
        $('[name="search"]').val('');
        $('[name="from_date"]').val('');
        $('[name="to_date"]').val('');
        $('[name="status"]').val('all').trigger('change');
        withdrawTable.ajax.reload();
    });


    // Use event delegation for dynamic content
    $(document).on('click', '.approve-withdraw-btn', function() {
        const withdrawId = $(this).data('id');
        const modal = $('#wallet-withdraw-modal-' + withdrawId);
        const note = modal.find('textarea[name="note"]').val();

        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to approve this withdraw request!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, approve it!'
        }).then((result) => {
            if (result.isConfirmed) {
                processWithdrawRequest(withdrawId, 'approve', note);
            }
        });
    });

    $(document).on('click', '.reject-withdraw-btn', function() {
        const withdrawId = $(this).data('id');
        const modal = $('#wallet-withdraw-modal-' + withdrawId);
        const note = modal.find('textarea[name="note"]').val();

        if (!note.trim()) {
            Swal.fire({
                title: 'Note Required',
                text: "Please provide a reason for rejecting this withdraw request.",
                icon: 'warning',
                confirmButtonColor: '#3085d6',
            });
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to reject this withdraw request!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, reject it!'
        }).then((result) => {
            if (result.isConfirmed) {
                processWithdrawRequest(withdrawId, 'reject', note);
            }
        });
    });

    function processWithdrawRequest(withdrawId, action, note) {
        $.ajax({
            url: "{{ route('withdraw-requests.process', ':id') }}".replace(':id', withdrawId),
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
                        $('#wallet-withdraw-modal-' + withdrawId).modal('hide');
                        $('#withdraw-history-datatable').DataTable().ajax.reload();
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


