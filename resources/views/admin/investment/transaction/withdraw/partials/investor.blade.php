<td>
    <div class="d-flex align-items-center">
        {{-- <div class="flex-shrink-0 me-3">
            <img src="{{ asset($row->investor?->image ? 'storage/' . $row->investor->image : 'admin/assets/img/user.jpg') }}"
                 alt="Investor Image" class="img-fluid rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
        </div> --}}
        <div class="flex-grow-1">
            @if($row->investor)
                <h6 class="mb-1">
                    <a href="{{ route('investor.details', $row->investor->id) }}" class="text-dark fw-bold">
                        {{ $row->investor->name }}
                    </a>
                </h6>
                <p class="text-muted mb-0 fs-12">
                    <span>ID: {{ $row->investor->investor_code }}</span>
                    @if($row->investor->mobile)
                        <br>
                        <span><i class='bx bxs-phone me-1'></i>{{ $row->investor->mobile }}</span>
                    @endif
                </p>
            @else
                <span class="text-danger">Investor not found</span>
            @endif
        </div>
    </div>
</td>
