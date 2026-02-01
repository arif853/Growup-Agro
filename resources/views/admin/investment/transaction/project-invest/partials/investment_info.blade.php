<div class="d-flex flex-column text-center">
    <strong>{{ number_format($totalInvestment, 2) }} BDT</strong>
    @if($row->projectInvestment->isNotEmpty())
    <small class="text-muted">
        {{ \Carbon\Carbon::parse($row->projectInvestment->first()->investment_date)->format('d M Y') }}
    </small>
    @endif
    <div>
        <a href="{{ route('investment.transaction.project-invest.details', ['project' => $row->id]) }}"
           class="btn custom-bg-purple-2 p-1 px-3 m-0 mt-2 expense-title-1 text-white fs-12">
           View All
        </a>
    </div>
</div>
