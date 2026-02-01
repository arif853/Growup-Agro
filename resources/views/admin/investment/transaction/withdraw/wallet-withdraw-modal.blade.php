<div id="wallet-withdraw-modal-{{ $withdraw->id }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i
                        class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Withdraw</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <form>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mt-3 custom-border-success-1 custom-bg-success-100 rounded">
                                    <div class="pt-2 pb-2 card-body">
                                        @if ($withdraw->send_money_mobile_media == 'bank')
                                                @php
                                                    $bankInfoString = $withdraw->send_money_bank_info;

                                                    $accountName = '';
                                                    $bankName = '';
                                                    $accountNumber = '';
                                                    $branchName = '';
                                                    $routingNumber = '';

                                                    preg_match('/Account Name:\s*(.*?)\s*Bank Name:/', $bankInfoString, $matches);
                                                    $accountName = rtrim(($matches[1] ?? ''),',');

                                                    preg_match('/Bank Name:\s*(.*?)\s*Account Number:/', $bankInfoString, $matches);
                                                    $bankName = rtrim(($matches[1] ?? ''),',');

                                                    preg_match('/Account Number:\s*(.*?)\s*Branch Name:/', $bankInfoString, $matches);
                                                    $accountNumber = rtrim(($matches[1] ?? ''),',');

                                                    preg_match('/Branch Name:\s*(.*?)\s*Routing Number:/', $bankInfoString, $matches);
                                                    $branchName = rtrim(($matches[1] ?? ''),',');

                                                    preg_match('/Routing Number:\s*(.*)/', $bankInfoString, $matches);
                                                    $routingNumber = rtrim(($matches[1] ?? ''),',');
                                                @endphp
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <h5 class="project-details-card-header-title"><b>Bank Information</b></h5>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group ">
                                                    <label>Bank Name:</label>
                                                    <p class="mb-0 "><b>{{$bankName}}</b></p>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                    <label>Branch Name:</label>
                                                    <p class="mb-0"><b>{{$branchName}}</b></p>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                    <label>Account Name:</label>
                                                    <p class="mb-0"><b>{{$accountName}}</b></p>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                    <label>Account Number:</label>
                                                    <p class="mb-0"><b>{{$accountNumber}}</b></p>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                    <label>Routing Number:</label>
                                                    <p class="mb-0"><b>{{$routingNumber}}</b></p>
                                                    </div>
                                                </div>

                                            </div>

                                        @elseif ($withdraw->send_money_mobile_media == 'bkash' || $withdraw->send_money_mobile_media == 'nagad' || $withdraw->send_money_mobile_media == 'rocket')
                                        <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <h5 class="project-details-card-header-title"><b>Mobile Banking Information</b></h5>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group ">
                                                    <label>Media:</label>
                                                    <p class="mb-0 "><b>{{ ucfirst($withdraw->send_money_mobile_media) }}</b></p>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                    <label>Mobile No:</label>
                                                    <p class="mb-0"><b>{{$withdraw->send_money_mob_number}}</b></p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mt-3 custom-border-info-1 custom-bg-info-100 rounded">
                                    <div class="pt-2 pb-2 card-body">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="withdraw_amount">Withdraw Amount <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" class="form-control custom-input" name="withdraw_amount"
                                                        placeholder="Withdraw Amount" value="{{$withdraw->amount}}" readonly>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="balance">Balance <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" class="form-control custom-input" name="balance"
                                                        placeholder="Balance" value="{{$withdraw?->investor?->wallet?->balance}}" readonly>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="note">Note <span
                                                            class="text-danger">*</span></label>
                                                    <textarea type="text" class="form-control custom-input" name="note"
                                                        placeholder="Note"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer border-0 d-flex justify-content-center">
                <div class="modal-button-box">
                    <a href="#" class="cancel-button-1 bg-body-secondary" data-bs-dismiss="modal">
                        <i class='bx bx-x bx-flashing'></i> Cancel
                    </a>
                    <button type="button" class="success-button-2 approve-withdraw-btn" data-id="{{ $withdraw->id }}">
                        <i class='bx bx-upload bx-flashing'></i> Approve
                    </button>
                    <button type="button" class="cancel-button-2 reject-withdraw-btn" data-id="{{ $withdraw->id }}">
                        <i class='bx bx-upload bx-flashing'></i> Reject
                    </button>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


@push('scripts')
<script>
$(document).ready(function() {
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
                         location.reload();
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
