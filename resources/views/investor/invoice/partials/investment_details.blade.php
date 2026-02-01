<div class="d-flex flex-column text-center">
    <strong>{{ number_format($row->amount, 2) }} BDT</strong>
    <small class="text-muted">
        {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}
    </small>
</div>
