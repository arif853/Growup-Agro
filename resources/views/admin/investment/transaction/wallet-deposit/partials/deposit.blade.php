<td class="text-center">
    <div class="text-center p-2">

        {{-- Deposit Slip Modal --}}
        {{-- @include('admin.investment.transaction.wallet-deposit.deposit-slip') --}}
        @if ($row->depositRequest &&$row->depositRequest->payment_method == 'bank' && $row->depositRequest->bank_payment_slip)
            @php
                $fileExtension = pathinfo($row->depositRequest->bank_payment_slip, PATHINFO_EXTENSION);
                $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']);
            @endphp

            @if($isImage)
                <a href="{{ asset('storage/'.$row->depositRequest->bank_payment_slip) }}" target="_blank">
                    <img src="{{ asset('storage/'.$row->depositRequest->bank_payment_slip) }}"
                        alt="Payment receipt"
                        class="img-thumbnail img-fluid"
                        style="width: 120px; height: 70px;">
                </a>
            @else
                <a href="{{ asset('storage/'.$row->depositRequest->bank_payment_slip) }}"
                target="_blank"
                class="btn btn-sm btn-outline-primary">
                    <i class="bx bx-file"></i> View Document
                </a>
            @endif
        @elseif($row?->depositRequest && $row?->depositRequest?->mobile_transaction_id)
            <span class="badge bg-light text-dark">
                {{ $row->depositRequest->mobile_transaction_id }}
            </span>
        @else
            <span class="text-muted">No document</span>
        @endif
    </div>
</td>
