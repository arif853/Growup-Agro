<td class="text-center">
    <div class="border border-dashed bg-white rounded p-2 m-0">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <span class="d-block border border-2 h-15 border-success rounded-5 me-2"></span>
                <div class="text-start">
                    <p class="project-semi-title-3">Total Investor</p>
                </div>
            </div>
            <button type="button"
                class="d-flex align-items-center custom-border-success-1 btn p-1 px-2 custom-bg-success-100 fs-10 text-black-1"
                data-bs-toggle="modal" data-bs-target="#exampleModalScrollable3">
                <span class="me-2 project-semi-title-3">{{$row?->projectInvestment()?->distinct('investor_id')?->count('investor_id')}}</span>Persons
            </button>
        </div>
    </div>
</td>
