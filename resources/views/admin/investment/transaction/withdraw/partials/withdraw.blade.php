<td class="text-center">
    <div class="p-2">
        <p class="expense-title-1 mb-0">{{ number_format($row->amount, 2) }} BDT</p>
        <p class="fs-12 m-0 p-0 mt-1 fw-300 client-details-title-2">
            Withdraw Request
        </p>
        <hr class="my-1 border-dashed">
        <small class="text-muted">
            Wallet: <strong>{{ number_format($row->investor?->wallet?->balance ?? 0, 2) }} BDT</strong>
        </small>
    </div>
</td>
