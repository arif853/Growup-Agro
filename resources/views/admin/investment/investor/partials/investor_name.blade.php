<td>
    <div class="d-flex align-items-center overflow-hidden w-100">
        @if ($row->image)
            <img src="{{ asset('storage/'.$row->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
        @else
            <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
        @endif
        <div class="w-100">
            <a href="{{ route('investor.details', $row->id) }}" class="text-start">
                <p class="expense-title-1 mb-0">{{ $row->name }}</p>
            </a>
            <div class="d-flex align-items-center justify-content-between">
                <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
                    <b>ID:</b> <span class="text-dark">({{ $row->investor_code ?? '' }})</span>
                </p>
                @if ($row->address)
                <p class="project-semi-title-3 mt-2 mb-0"><i class="bx bxs-map me-1"></i>{{ $row->address ?? '' }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
        <div class="d-flex align-items-center justify-content-between">
            @if ($row->phone)
            <a href="tel:{{ $row->phone ?? '' }}" class="w-50 project-semi-title-3">
                <i class="bx bx-phone me-1"></i>{{ $row->phone ?? '-' }}
            </a>
            @endif
            @if ($row->email)
            <a href="mailto:{{ $row->email ?? '' }}" class="w-50 project-semi-title-3 text-end">
                <i class="bx bx-envelope me-1"></i>{{ $row->email ?? '-' }}
            </a>
            @endif

        </div>
    </div>
</td>
