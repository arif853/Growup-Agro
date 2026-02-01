<td class="text-center">
    <div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
        <div class="d-flex align-items-center justify-content-between">
            <div class="text-start">
                <p class="project-semi-title-3 text-white">Wallet balance:</p>
            </div>
            <button type="button" class="d-flex align-items-center btn p-2 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#exampleModalgrid-project-description">
                <p class="project-semi-title-3">{{ number_format($row->wallet->balance ?? 0, 2) }} <span class="fs-10 text-black-1">BDT</span></p>
            </button>
        </div>
    </div>
    <div class="d-flex align-items-center justify-content-between">
        @can('Recharge Investors')
        <div class="border custom-bg-success-2 rounded custom-border-success-2 p-0 ps-2 w-48">
            <div class="d-flex align-items-center justify-content-between">
                <div class="text-start">
                    <p class="project-semi-title-3 text-white">Wallet Recharge</p>
                </div>
                <button type="button" class="d-flex align-items-center btn p-0 px-1 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#wallet-recharge-modal-{{ $row->id }}">
                    <span class="me-2 project-semi-title-3 fs-23"><i class='bx bx-link-external text-success-2'></i></span>
                </button>
            </div>
        </div>
        @endcan
        <div class="border custom-bg-warning-1 rounded custom-border-warning-1 p-0 ps-2 w-48">
            <div class="d-flex align-items-center justify-content-between">
                <div class="text-start">
                    <p class="project-semi-title-3 text-white">All Transaction</p>
                </div>
                <button type="button" class="d-flex align-items-center btn p-0 px-1 bg-white fs-10 text-black-1" data-bs-toggle="modal" data-bs-target="#Wallet-history-modal-{{ $row->id }}">
                    <span class="me-2 project-semi-title-3 fs-23"><i class='bx bx-repost bx-flashing text-warning-1'></i></span>
                </button>
            </div>
            @include('admin.investment.investor.wallet-recharge-modal', ['investor' => $row])
            @include('admin.investment.investor.wallet-history-modal', ['investor' => $row])
        </div>
    </div>
</td>
