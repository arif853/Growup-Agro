<div class="border border-dashed bg-white rounded p-2 m-0">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center">
            <span class="d-block border border-2 h-15 border-{{ $row->direction == 'in' ? 'success' : 'danger' }} rounded-5 me-2"></span>
            <div class="text-start">
                <p class="project-semi-title-3">Direction:</p>
            </div>
        </div>
        <button type="button" class="d-flex align-items-center custom-border-{{ $row->direction == 'in' ? 'success' : 'danger' }}-1 btn p-1 px-2 fs-10">
            <p class="project-semi-title-3 text-capitalize">{{ $row->direction == 'in' ? 'Credit' : 'Debit' }}</p>
        </button>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center">
            <span class="d-block border border-2 h-15 border-secondary rounded-5 me-2"></span>
            <div class="text-start">
                <p class="project-semi-title-3">Amount:</p>
            </div>
        </div>
        <button type="button" class="d-flex align-items-center custom-border-secondary-1 btn p-1 px-2 fs-10">
            <p class="project-semi-title-3">{{ number_format($row->amount, 2) }} <span class="fs-10 text-black-1">BDT</span></p>
        </button>
    </div>
</div>
