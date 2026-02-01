<div class="border border-dashed bg-white rounded p-2 m-0">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center">
            <span class="d-block border border-2 h-15 border-primary rounded-5 me-2"></span>
            <div class="text-start">
                <p class="project-semi-title-3">Transaction ID:</p>
            </div>
        </div>
        <button type="button" class="d-flex align-items-center custom-border-primary-1 btn p-1 px-2 fs-10">
            <p class="project-semi-title-3">{{ $row->trx_id }}</p>
        </button>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center">
            <span class="d-block border border-2 h-15 border-info rounded-5 me-2"></span>
            <div class="text-start">
                <p class="project-semi-title-3">Transaction Type:</p>
            </div>
        </div>
        @php
            $typeLabels = [
                'recharge' => 'Recharge',
                'deposit' => 'Deposit',
                'withdraw' => 'Withdraw',
                'investment' => 'Investment',
                'project_roi' => 'ROI',
                'project_capital_back_to_wallet' => 'Capital back',
            ];
        @endphp

        <button type="button" class="d-flex align-items-center custom-border-info-1 btn p-1 px-2 fs-10">
            <p class="project-semi-title-3 text-capitalize">
                {{ $typeLabels[$row->type] ?? ucfirst($row->type) }}
            </p>
        </button>

    </div>

    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center">
            <span class="d-block border border-2 h-15 border-warning rounded-5 me-2"></span>
            <div class="text-start">
                <p class="project-semi-title-3">Date & Time:</p>
            </div>
        </div>
        <button type="button" class="d-flex align-items-center custom-border-warning-1 btn p-1 px-2 fs-10">
            <p class="project-semi-title-3">{{ $row->created_at->format('d M Y h:i A') }}</p>
        </button>
    </div>
</div>
