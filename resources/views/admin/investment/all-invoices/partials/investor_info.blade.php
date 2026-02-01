<div class="d-flex align-items-center w-100 mb-2">
    {{-- <div class="me-3">
        @if ($row?->wallet?->investor?->image)
            <img src="{{ asset('storage/'.$row->wallet->investor->image) }}" alt="Investor Image" width="50" height="50" class="rounded border">
        @else
            <img src="{{ asset('admin/assets/img/user.jpg') }}" alt="Default Image" width="50" height="50" class="rounded border">
        @endif
    </div> --}}
    <div class="flex-grow-1">
        <strong><a href="{{ route('investor.details', $row?->wallet?->investor?->id) }}" class="text-dark fw-bold">{{ $row?->wallet?->investor?->name ?? 'N/A' }}</a></strong><br>
        <small>ID: {{ $row?->wallet?->investor?->investor_code ?? 'N/A' }}</small>
    </div>
</div>
