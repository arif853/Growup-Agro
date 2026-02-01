<td class="text-center">
    @can('Update WalletDeposit')
    @if (($row->depositRequest?->status ?? '') == 'pending' && $row->depositRequest)
        <button type="button" class="d-flex align-items-center btn fs-10 px-2 py-1 text-black-1 custom-bg-success-2 rounded custom-border-success-2"
            data-bs-toggle="modal"
            data-bs-target="#wallet-deposit-modal-{{ $row->depositRequest->id }}">
            <div class="d-flex align-items-center justify-content-between">
                <span class="me-2 project-semi-title-3 fs-18"><i class="bx bx-like text-white "></i></span>
                <div class="text-start">
                    <p class="project-semi-title-3 text-white">
                        {{ ($row->depositRequest->status ?? '') == 'pending' ? 'Deposit' : '' }}
                    </p>
                </div>
            </div>
        </button>
    @endif

    @endcan
    <div class="mt-2 form-button-action align-items-center">
        @can('Pdf WalletDeposit')
        <a href="{{ route('invoice.pdf', $row->invoice_no??0) }}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
        <a href="{{ route('invoice.pdf', $row->invoice_no??0) }}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
        @endcan
    </div>
    @if($row->depositRequest)
        @include('admin.investment.transaction.wallet-deposit.wallet-deposit-modal', ['transaction' => $row])
    @endif
</td>
