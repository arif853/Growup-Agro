@php
    $img = asset('/storage/' . $row->image);
@endphp

<div class="d-flex align-items-center overflow-hidden w-100">
    <img src="{{ $img }}" class="rounded border avatar avatar-md me-2" alt="img">
    <div class="d-grid">
        <a href="#" class="text-start">
            <p class="expense-title-1 mb-0">{{ $row->name }}</p>
        </a>
        <p class="pt-1 fs-12 m-0 p-0 fw-300 client-details-title-2">
            <b>Farmer ID:</b> <span class="text-dark">FRM-{{ $row->id }}</span>
        </p>
    </div>
</div>
