<td class="text-center">
    <div class="border border-dashed bg-white rounded ps-0 p-2 m-0">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <span class="d-block border border-2 h-40 border-success rounded-5 me-2"></span>
                <div class="text-start">
                    <p class="project-semi-title-3">
                        Investment Goal</p>
                    <p class="project-semi-title-3 mt-2 ">
                        {{number_format(($row->investment_goal?? 0),2)}}<span class="fs-10"> BDT</span>
                    </p>
                    <a class="btn custom-bg-success-2 px-3 p-1 m-0 mt-2 expense-title-1 w-100 text-white">
                        <span class="fs-12 fw-300 me-2">Collected:
                        </span>{{number_format(($row?->projectInvestment?->sum('amount') ?? 0),2)}}
                        <span class="fs-10">BDT</span></a>
                </div>
            </div>
            @php
            $percentage =
            round((($row?->projectInvestment?->sum('amount')
            ?? 0) / (($row->investment_goal?? 1))) *
            100);
            @endphp


            <div role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                style="--value:{{ $percentage }}"></div>
        </div>
    </div>
</td>
