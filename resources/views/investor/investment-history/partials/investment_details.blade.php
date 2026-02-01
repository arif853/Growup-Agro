<div class="d-flex flex-column text-center">
    <strong>{{ number_format($row->total_investment, 2) }} BDT</strong>
    <small class="text-muted">
        {{ \Carbon\Carbon::parse($row->first_investment_date)->format('d M Y') }}
    </small>
</div>
