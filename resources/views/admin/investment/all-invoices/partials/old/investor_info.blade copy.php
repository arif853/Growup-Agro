<div class="d-flex align-items-center overflow-hidden w-100">
    @if ($row?->wallet?->investor?->image)
        <img src="{{ asset('storage/'.$row?->wallet?->investor?->image) }}" class="rounded border avatar avatar-md me-2" alt="img">
    @else
        <img src="{{ asset('admin/assets/img/user.jpg') }}" class="rounded border avatar avatar-md me-2" alt="img">
    @endif
    <div class="w-100">
        <a href="#" class="text-start">
            <p class="expense-title-1 mb-0">{{ $row?->wallet?->investor?->name ?? '' }}</p>
        </a>
        <div class="d-flex align-items-center justify-content-between">
            <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2"><b>ID:</b> <span class="text-dark">({{ $row?->wallet?->investor?->investor_code ?? '' }})</span></p>
            <div class="border custom-bg-primary-1 rounded custom-border-primary-1 p-0 ps-2 m-0 mb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="text-start">
                        <p class="project-semi-title-3 text-white">Wallet Balance :&nbsp;</p>
                    </div>
                    <button type="button" class="d-flex align-items-center  btn p-2 bg-white fs-10 text-black-1">
                        <p class="project-semi-title-3 ">{{ $row?->wallet?->balance ?? '' }} <span class="fs-10 text-black-1">BDT</span></p>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="border border-dashed bg-white rounded p-2 m-0 mt-2">
    <div class="d-flex align-items-center justify-content-between">
        <a href="tel:{{ $row?->wallet?->investor?->phone ?? '' }}" class="w-50 project-semi-title-3"><i class="bx bx-phone me-1"></i>{{ $row?->wallet?->investor?->phone ?? '' }}</a>
        <a href="mailto:{{ $row?->wallet?->investor?->email ?? '' }}" class="w-50 project-semi-title-3 text-end"><i class="bx bx-envelope me-1"></i>{{ $row?->wallet?->investor?->email ?? '' }}</a>
    </div>
</div>
