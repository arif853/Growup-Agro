<td class="text-center">
    @can('Update Withdraws')
    @if (($row->status == 'pending'))
        <button type="button" class="d-flex align-items-center btn fs-10 px-2 py-1 text-black-1 custom-bg-success-2 rounded custom-border-success-2"
            data-bs-toggle="modal"
            data-bs-target="#wallet-withdraw-modal-{{ $row->id }}">
            <div class="d-flex align-items-center justify-content-between">
                <span class="me-2 project-semi-title-3 fs-18"><i class="bx bx-like text-white "></i></span>
                <div class="text-start">
                    <p class="project-semi-title-3 text-white">
                        {{ $row->status == 'pending' ? 'Approve' : '' }}
                    </p>
                </div>
            </div>
        </button>
    @endif
    @endcan
    <div class="mt-2 form-button-action align-items-center">
        @can('Pdf Withdraws')
        <a href="{{ $row->walletTransaction ? route('invoice.pdf', $row->walletTransaction->invoice_no) : 'javascript:void(0);' }}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
        <a href="{{ $row->walletTransaction ? route('invoice.pdf', $row->walletTransaction->invoice_no) : 'javascript:void(0);' }}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
        @endcan
    @include('admin.investment.transaction.withdraw.wallet-withdraw-modal', ['withdraw' => $row])
    </div>
</td>
