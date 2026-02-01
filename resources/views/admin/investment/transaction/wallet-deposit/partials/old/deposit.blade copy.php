<td class="text-center">
    <div class="border border-dashed bg-white rounded p-2 m-0">
        <div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
            <div class="d-flex align-items-center justify-content-between">
                <div class="text-start">
                    <p class="project-semi-title-3 text-white">Wallet Balance:</p>
                </div>
                <button type="button" class="d-flex align-items-center btn p-2 bg-white fs-10 text-black-1">
                    <p class="project-semi-title-3">{{ $row?->wallet?->balance ?? '' }} <span class="fs-10 text-black-1">BDT</span></p>
                </button>
            </div>
        </div>
        <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="d-flex align-items-center">
                <span class="d-block border border-2 h-15 border-success rounded-5 me-2"></span>
                <div class="text-start">
                    <p class="project-semi-title-3">Deposit Amount:</p>
                </div>
            </div>
            <div class="d-flex justify-content-end w-20">
                <i class='fs-20 bx bx-file text-success-2' style="cursor: pointer;" data-bs-toggle="modal"
                    data-bs-target="#wallet-slip-modal-{{ $row->depositRequest?->id ?? 'null' }}"></i>
            </div>

            <button type="button" class="d-flex align-items-center custom-border-success-1 btn p-1 px-2 fs-10">
                <p class="project-semi-title-3">{{ $row->amount ?? '' }} <span class="fs-10 text-black-1">BDT</span></p>
            </button>
        </div>
        @include('admin.investment.transaction.wallet-deposit.deposit-slip')
    </div>
</td>
