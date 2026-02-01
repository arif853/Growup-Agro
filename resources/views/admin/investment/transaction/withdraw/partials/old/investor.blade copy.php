<td>
    <div class="d-flex align-items-center overflow-hidden w-100">
        @if ($row?->investor?->image)
            <img src="{{ asset('storage/'.$row?->investor?->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
        @else
            <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
        @endif
    <div class="w-100">
        <a href="#" class="text-start">
            <p class="expense-title-1 mb-0">{{$row?->investor?->name}}</p>
        </a>
        <div class="d-flex align-items-center justify-content-between">
        <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{$row?->investor?->investor_code}})</span></p>
        <p class="project-semi-title-3 mt-2 mb-0"><i class="bx bxs-map me-1"></i>{{$row?->investor?->address}}</p>
        </div>

        </div>
    </div>

    <div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
        <div class="d-flex align-items-center justify-content-between">
        <a href="tel:9200368090" class="w-50 project-semi-title-3"><i class="bx bx-phone me-1"></i>{{$row?->investor?->phone}}</a>
        <a href="needhelp@company.com" class="w-50 project-semi-title-3 text-end"><i class="bx bx-envelope me-1"></i>{{$row?->investor?->email}}</a>
        </div>
    </div>
</td>
