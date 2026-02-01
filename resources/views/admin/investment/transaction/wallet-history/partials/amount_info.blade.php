<div style="font-size: 12px; line-height: 1.4;">

    {{-- Status Badge --}}
    <div class="mb-1">
        <span class="badge bg-primary text-white d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill">
            <span class="text-capitalize">{{ number_format($row->amount, 2) }} BDT</span>
        </span>
    </div>
    <div>
        <span>Invoice: {{$row->invoice_no??'N/A'}}</span>
    </div>
</div>


