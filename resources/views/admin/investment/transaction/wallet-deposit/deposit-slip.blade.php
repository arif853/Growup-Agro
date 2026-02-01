<div id="wallet-slip-modal-{{ $row->depositRequest?->id ?? 'null' }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Payment Slip/Info</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    @if($row->depositRequest)
                        <form>
                            <div class="row">
                                @if ($row->depositRequest->payment_method == 'bank' && $row->depositRequest->bank_payment_slip)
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
                                                                $filePath = 'storage/'.$row->depositRequest->bank_payment_slip;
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
                                                        <input type="text" class="form-control custom-input" name="deposit_amount" value="{{ $row->depositRequest->amount ?? '' }}" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="balance">Payment Method</label>
                                                        <input type="text" class="form-control custom-input" name="balance" value="{{ $row->depositRequest->payment_method ?? '' }}" disabled>
                                                    </div>
                                                </div>
                                                {{-- @if($row->depositRequest->payment_method == 'bank')
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="deposit_amount">Bank Name</label>
                                                            <input type="text" class="form-control custom-input" value="{{ $row->depositRequest->bank_name ?? '' }}" name="deposit_amount" disabled>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="balance">Mobile Transaction Id</label>
                                                            <input type="text" class="form-control custom-input" name="balance" value="{{ $row->depositRequest->mobile_transaction_id ?? '' }}" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="balance">Mobile Number</label>
                                                            <input type="text" class="form-control custom-input" name="balance" value="{{ $row->depositRequest->mobile_number ?? '' }}" disabled>
                                                        </div>
                                                    </div>
                                                @endif --}}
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
        </div>
    </div>
</div>
