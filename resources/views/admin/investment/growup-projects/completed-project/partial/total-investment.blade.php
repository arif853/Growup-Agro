<div class="border border-dashed bg-white rounded ps-0 p-2 m-0">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <span class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
            <div class="text-start">
                <p class="project-semi-title-3">Investment Goal</p>
                <p class="project-semi-title-3 mt-2 ">{{ number_format(($row->investment_goal ?? 0), 2) }}<span class="fs-10"> BDT</span></p>
                <a class="btn custom-bg-success-2 px-3 p-1 m-0 mt-2 expense-title-1 w-100 text-white show-investment-list" data-id="{{ $row->id }}"  data-bs-toggle="modal" data-bs-target="#investmentListModal">
                    <span class="fs-12 fw-300 me-2">Collected: </span>{{ number_format(($row?->projectInvestment?->sum('amount') ?? 0), 2) }} <span class="fs-10">BDT</span>
                </a>
            </div>
        </div>
        @php
            $collected = $row?->projectInvestment?->sum('amount') ?? 0;
            $goal = $row->investment_goal ?? 0;
            $percentage = ($goal > 0) ? round(($collected / $goal) * 100) : 0;
        @endphp
        <div role="progressbar" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100" style="--value:{{ $percentage }}"></div>
    </div>
</div>
