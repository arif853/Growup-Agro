<div id="wallet-deposit-modal-{{ $transaction->depositRequest?->id ?? 'null' }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Add To Wallet</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    @if($transaction->depositRequest)
                        <form>
                            <div class="row">
                                @if ($transaction->depositRequest->payment_method == 'bank' && $transaction->depositRequest->bank_payment_slip)
                                    <div class="col-lg-12">
                                        <div class="mt-3 custom-border-success-1 custom-bg-success-100 rounded">
                                            <div class="pt-2 pb-2 card-body">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label for="slip_file">Bank Payment Slip</label>
                                                        </div>
                                                        <div class="form-group">
                                                            @php
                                                                $filePath = 'storage/'.$transaction->depositRequest->bank_payment_slip;
                                                                $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
                                                            @endphp

                                                            @if(in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
                                                                <img class="border" id="slip_image" src="{{ asset($filePath) }}" width="100%" height="250px" alt="Bank Slip Image" style="object-fit: contain;">
                                                            @elseif(strtolower($fileExtension) === 'pdf')
                                                                <div class="embed-responsive embed-responsive-16by9">
                                                                    <iframe class="embed-responsive-item border" src="{{ asset($filePath) }}" width="100%" height="400px" style="border: 1px solid #ddd;"></iframe>
                                                                </div>
                                                                <div class="mt-2">
                                                                    <a href="{{ asset($filePath) }}" target="_blank" class="btn btn-sm btn-primary">Open PDF in new tab</a>
                                                                </div>
                                                            @else
                                                                <div class="alert alert-info">
                                                                    <p>Unsupported file type. Please download the file to view it.</p>
                                                                    <a href="{{ asset($filePath) }}" class="btn btn-sm btn-primary" download>Download File</a>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-lg-12">
                                    <div class="mt-3 custom-border-info-1 custom-bg-info-100 rounded">
                                        <div class="pt-2 pb-2 card-body">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="deposit_amount">Deposit Amount</label>
                                                        <input type="text" class="form-control custom-input" name="deposit_amount" value="{{ $transaction->depositRequest->amount ?? '' }}" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="balance">Payment Method</label>
                                                        <input type="text" class="form-control custom-input" name="balance" value="{{ $transaction->depositRequest->payment_method ?? '' }}" disabled>
                                                    </div>
                                                </div>
                                                @if($transaction->depositRequest->payment_method == 'bank')
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="deposit_amount">Bank Name</label>
                                                            <input type="text" class="form-control custom-input" value="{{ $transaction->depositRequest->bank_name ?? '' }}" name="deposit_amount" disabled>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="balance">Mobile Transaction Id</label>
                                                            <input type="text" class="form-control custom-input" name="balance" value="{{ $transaction->depositRequest->mobile_transaction_id ?? '' }}" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="balance">Mobile Number</label>
                                                            <input type="text" class="form-control custom-input" name="balance" value="{{ $transaction->depositRequest->mobile_number ?? '' }}" disabled>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="note">Note <span class="text-danger">*</span></label>
                                                        <textarea type="text" class="form-control custom-input" name="note" placeholder="Note"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-danger">
                            No deposit request found for this transaction.
                        </div>
                    @endif
                </div>
            </div>
            @if($transaction->depositRequest)
                <div class="modal-footer border-0 d-flex justify-content-center">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1 bg-body-secondary" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </a>
                        <button type="button" class="success-button-2 approve-btn border-0" data-id="{{ $transaction->depositRequest->id }}">
                            <i class='bx bx-upload bx-flashing'></i> Approve
                        </button>
                        <button type="button" class="cancel-button-2 reject-btn border-0" data-id="{{ $transaction->depositRequest->id }}">
                            <i class='bx bx-upload bx-flashing'></i> Reject
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Handle approve button click
    $('.approve-btn').click(function() {
        const depositId = $(this).data('id');
        const note = $('#wallet-deposit-modal-' + depositId).find('textarea[name="note"]').val();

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

    // Handle reject button click
    $('.reject-btn').click(function() {
        const depositId = $(this).data('id');
        const note = $('#wallet-deposit-modal-' + depositId).find('textarea[name="note"]').val();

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

    // Function to process deposit request via AJAX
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

    // Show session flash messages
    @if(Session::has('success'))
        Swal.fire({
            title: 'Success!',
            text: "{{ Session::get('success') }}",
            icon: 'success',
            confirmButtonText: 'OK'
        });
    @endif

    @if(Session::has('error'))
        Swal.fire({
            title: 'Error!',
            text: "{{ Session::get('error') }}",
            icon: 'error',
            confirmButtonText: 'OK'
        });
    @endif
});
</script>
@endpush
