<td class="text-center">
    <div class="border border-dashed bg-white rounded p-2 m-0">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <span class="d-block border border-2 h-15 border-success rounded-5 me-2"></span>
                <div class="text-start">
                    <p class="project-semi-title-3">Wallet balance:</p>
                </div>
            </div>
            <button type="button" class="d-flex align-items-center custom-border-success-1 btn p-1 px-2 fs-10"
            data-bs-toggle="modal" data-bs-target="#exampleModalScrollable3" >
                <p class="project-semi-title-3">{{ number_format($row->wallet->balance ?? 0, 2) }} <span class="fs-10 text-black-1">BDT</span></p>
            </button>
        </div>
        @can('Update Investors')
        <a class="btn custom-bg-success-2 px-3 p-1 m-0 mt-2 expense-title-1 w-100 text-white fs-12" data-bs-toggle="modal" data-bs-target="#add-withdrawal-account-info-{{ $row->id }}">Add Withdrawal Account</a>
        @endcan
    </div>
    @include('admin.investment.investor.withdrawal-account-info', ['investor' => $row])
</td>
