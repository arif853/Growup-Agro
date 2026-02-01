<div id="add-project" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="card modal-dialog extra-large-modal" role="document">

        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>
                    Create New Project</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('investment.growup.projects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-padding">
                                    <label for="largeInput">Project Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="project_name"
                                        id="project_name" placeholder="Project Name" value="{{old('project_name')}}"
                                        required>
                                    @error('project_name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-padding">
                                    <label for="largeInput">Project Short Name</label>
                                    <input type="text" class="form-control custom-input" name="project_short_name"
                                        id="project_short_name" placeholder="Project Short Name"
                                        value="{{ old('project_short_name') }}">
                                    @error('project_short_name') <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            {{-- <div class="col-md-3">
                                <div class="form-group custom-padding">
                                    <label for="largeInput">Project ID</label>
                                    <input type="text" class="form-control custom-input" id="project_code"
                                        name="project_code" placeholder="Project ID" value="{{ $projectCode ?? '' }}"
                                        readonly>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="form-group custom-padding">
                                    <label for="parent_project">Parent Project</label>
                                    <select class="form-select form-control custom-input" id="parent_project"
                                        name="project_id">
                                        <option value="">-- Select Parent Project --</option>
                                        @foreach($projects as $project)
                                        <option value="{{ $project->id }}"
                                            {{ old('project_id', isset($projectData) ?
                                                    $projectData->project_id : '') == $project->id ? 'selected' : '' }}>
                                            {{ $project->project_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-padding">
                                    <label for="largeInput">Project Area /
                                        Address</label>
                                    <input type="text" class="form-control custom-input" id="project_area"
                                        name="project_area" placeholder="Project Area / Address"
                                        value="{{ old('project_area') }}">
                                    @error('project_area') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-padding">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label>Project Category<span class="text-danger"> *</span></label>
                                        {{-- <a href="#" class="add-button-small fs-10" data-bs-toggle="modal"
                                                    data-bs-target="#add_company"><i class="bx bx-plus me-1"></i>Add New</a>
                                                --}}
                                    </div>
                                    <select class="form-select form-control custom-input" id="project_category_id"
                                        name="project_category_id">
                                        <option value="">Select Project Category</option>
                                        @foreach($projectCategories as $category)
                                        <option value="{{ $category->id }}">{{ $category->project_category_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group custom-padding">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label>Business Type <span class="text-danger">*</span></label>
                                        <a href="#" class="add-button-small fs-10" data-bs-toggle="modal"
                                            data-bs-target="#addBusinessTypeModal">
                                            <i class="bx bx-plus me-1"></i>Add New
                                        </a>
                                    </div>
                                    <select class="form-select form-control custom-input" id="business_type_id"
                                        name="business_type_id">
                                        <option value="">Select Business Type</option>
                                        @foreach($businessTypes as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-padding">
                                    <label for="project_type">Investment Type</label>
                                    <select class="form-select form-control custom-input" id="investment_type_id"
                                        name="investment_type_id">
                                        <option value="">Select Investment Type</option>
                                        @foreach($investmentTypes as $investment)
                                        <option value="{{ $investment->id }}">{{ $investment->name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-md-8">
                                <div class="form-group custom-padding">
                                    <label for="defaultSelect">Projected</label>
                                    <input type="text" class="form-control custom-input" id="projected" name="projected"
                                        placeholder="Projected" value="{{ old('projected') }}">
                                    @error('projected') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div> --}}
                            <div class="col-md-4 image">
                                <div class="form-group custom-padding">
                                    <label>Image Upload</label>
                                    <input type="file" class="form-control custom-input" id="image" name="image" accept="image/*">
                                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror

                                </div>
                            </div>
                            <div class="col-md-4 image d-flex align-items-center">
                                <div class="d-flex align-items-center ms-3">
                                    <label class="form-check-label text-dark">
                                        <input class="form-check-input me-2" id="is_long_term" name="is_long_term"
                                            type="checkbox" role="switch">
                                        Is long term project?
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 ">
                                <div class="form-group custom-padding roi-cycle" style="display: none">
                                    <label>ROI Cycle</label>
                                    <select name="roi_cycle" id="roi_cycle" class="form-control custom-input" disabled>
                                        <option value="">--Select--</option>
                                        <option value="3">3 Months</option>
                                        <option value="6">6 Months</option>
                                        <option value="9">9 Months</option>
                                        <option value="12">12 Months</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 image">
                                <div class="form-group custom-padding">
                                    <img class="border" id="image_preview"
                                        src="{{ asset('admin/assets/gallery.jpg') }}" width="96px" height="72px"
                                        alt="image">
                                </div>
                            </div>
                            <div class="col-md-12 d-flex justify-content-end">
                                <div class="d-flex align-items-center ms-3">
                                    <div class="form-check form-switch me-2">
                                        <input class="form-check-input me-2" id="canInvest" name="can_invest"
                                            type="checkbox" role="switch" checked>
                                    </div>
                                    <label class="form-check-label mt-0 me-2 text-dark">
                                        Can Invest
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 investment-section">
                                <div class="form-group">
                                    <label for="project_duration_actual">Project Duration (Actual)</label>
                                    <input type="number" class="form-control custom-input" id="project_duration_actual"
                                        name="project_duration_actual" step="1" min="0"
                                        placeholder="Project Duration (In Days)"
                                        value="{{ old('project_duration_actual') }}">
                                    @error('project_duration_actual') <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-4 investment-section">
                                <div class="form-group">
                                    <label for="email2">Project Duration (for viewer)</label>
                                    <input type="text" class="form-control custom-input"
                                        id="project_duration_viewer" name="project_duration_viewer"
                                        placeholder="Project Duration (In Month)"
                                        value="{{ old('project_duration_viewer') }}">
                                    @error('project_duration_viewer') <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            {{-- <div class="col-md-4 investment-section">
                                <div class="form-group custom-padding">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label>Investment Type <span class="text-danger">*</span></label>
                                        <a href="#" class="add-button-small fs-10" data-bs-toggle="modal"
                                            data-bs-target="#addInvestmentTypeModal">
                                            <i class="bx bx-plus me-1"></i>Add New
                                        </a>
                                    </div>
                                    <select class="form-select form-control custom-input" id="investment_type_id"
                                        name="investment_type_id">
                                        <option value="">Select Investment Type</option>
                                        @foreach($investmentTypes as $investment)
                                        <option value="{{ $investment->id }}">{{ $investment->name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            <div class="col-md-4">
                                <div class="form-group custom-padding">
                                    <label for="status">Status</label>
                                    <select class="form-select custom-input" name="status" id="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row investment-section">
                            <div class="col-lg-8">
                                <div class="mt-3 custom-border-success-1 custom-bg-success-100 rounded">
                                    <div class="pt-2 pb-2 card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group custom-padding">
                                                    <label for="defaultSelect">Investment goal</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="investment_goal" name="investment_goal"
                                                        placeholder="Investment goal"
                                                        value="{{ old('investment_goal') }}">
                                                    @error('investment_goal') <span
                                                        class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group custom-padding">
                                                    <label>Min. investment
                                                        amount</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="min_investment_amount" name="min_investment_amount"
                                                        placeholder="Min. investment amount"
                                                        value="{{ old('min_investment_amount') }}">
                                                    @error('min_investment_amount') <span
                                                        class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="email2">Risk factor
                                                        (%)</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="risk_factor" name="risk_factor"
                                                        placeholder="Risk Factor (%)" step="0.01" min="0" max="100"
                                                        value="{{ old('risk_factor') }}">
                                                    @error('risk_factor') <span
                                                        class="text-danger">{{ $message }}</span>
                                                    @enderror

                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="email2">Repayment/Year</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="repayment_per_year" name="repayment_per_year"
                                                        placeholder="Repayments per Year" min="1" step="1"
                                                        value="{{ old('repayment_per_year') }}">
                                                    @error('repayment_per_year') <span
                                                        class="text-danger">{{ $message }}</span>
                                                    @enderror

                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label for="annual_roi">Annual ROI (%)</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="annual_roi" name="annual_roi" step="0.01" min="0"
                                                        placeholder="Annual ROI Percentage"
                                                        value="{{ old('annual_roi') }}">
                                                    @error('annual_roi') <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label for="investor_roi">Investor ROI (%)</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="investor_roi" name="investor_roi" readonly
                                                        placeholder="Calculated ROI">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mt-3 custom-border-info-1 custom-bg-info-100 rounded">
                                    <div class="pt-2 pb-2 card-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="email2">Project Start
                                                        date</label>
                                                    <div class="input-group date">
                                                        <input type="text" class="form-control datepicker"
                                                            name="project_start_date"
                                                            value="{{ old('project_start_date') }}">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-check"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="email2">ROI Start
                                                        date</label>
                                                    <div class="input-group date">
                                                        <input type="text" class="form-control datepicker"
                                                            name="roi_start_date" value="{{ old('roi_start_date') }}">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-check"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="email2">Investment opportunity from start date</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="investment_opportunity_days"
                                                        name="investment_opportunity_days"
                                                        placeholder="Investment opportunity from start date"
                                                        value="{{ old('investment_opportunity_days') }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <button type="button" class="cancel-button-1" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </button>
                        <button type="submit" class="submit-button-1">
                            <i class='bx bx-upload bx-flashing'></i> Save
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- /.modal-dialog -->
</div>

{{-- Add Business Type Nested Modal --}}
<div class="modal fade" id="addBusinessTypeModal" tabindex="-1" aria-labelledby="addBusinessTypeLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addBusinessTypeLabel">Add Business Type</h5>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addBusinessTypeForm">
                    @csrf
                    <div class="mb-3">
                        <label for="type_name" class="form-label">Business Type Name</label>
                        <input type="text" name="name" id="type_name" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Add Investment Type Nested Modal --}}
<div class="modal fade" id="addInvestmentTypeModal" tabindex="-1" aria-labelledby="addInvestmentTypeLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addInvestmentTypeLabel">Add Investment Type</h5>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addInvestmentTypeForm">
                    @csrf
                    <div class="mb-3">
                        <label for="investment_name" class="form-label">Investment Type Name</label>
                        <input type="text" name="name" id="investment_name" class="form-control custom-input" required>
                    </div>
                    <button type="submit" class="btn btn-success">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $('#add-project').on('shown.bs.modal', function () {
        const modal = $(this);
        modal.find(
            '#parent_project, #project_category_id, #business_type_id, #project_type, #investment_type_id, #status'
        ).select2({
            dropdownParent: modal,
        });
    });

    $(document).ready(function () {
        $('.btn-close-modal').on('click', function () {
            var modal = new bootstrap.Modal(document.getElementById('add-project'));
            modal.show();
        });

        $(document).on('change', '#is_long_term', function () {
            if ($(this).is(':checked')) {
                $('.roi-cycle').fadeIn();
                $('#roi_cycle').prop('disabled', false);
            } else {
                $('.roi-cycle').fadeOut();
                $('#roi_cycle').prop('disabled', true);
            }
        });
    });

    $(document).ready(function () {
        $('#canInvest').on('change', function () {
            if ($(this).is(':checked')) {
                $('.investment-section')
                    .show(); // or use .removeClass('d-none') if you use Bootstrap classes
            } else {
                $('.investment-section').hide(); // or use .addClass('d-none')
            }
        });

        // Optional: trigger once on page load to set initial visibility
        $('#canInvest').trigger('change');
    });
    // calculateInvestorROI

    $('#annual_roi, #project_duration_actual').on('input', calculateInvestorROI);

    function calculateInvestorROI() {
        const duration = parseFloat($('#project_duration_actual').val()) || 0;
        const annualROI = parseFloat($('#annual_roi').val()) || 0;

        if (duration > 0 && annualROI > 0) {
            // Calculate ROI: (Annual ROI / 365 days) * project duration in days
            const investorROI = (annualROI / 365) * duration;
            $('#investor_roi').val(investorROI.toFixed(2));
        } else {
            $('#investor_roi').val('');
        }
    }
    $('#addBusinessTypeForm').on('submit', function (e) {
        e.preventDefault();

        const name = $('#type_name').val();
        const token = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: "{{ route('investment.growup.business-types.quick.add') }}",
            method: "POST",
            data: {
                name,
                _token: token
            },
            success: function (response) {
                $('#business_type_id').append(
                    $('<option>', {
                        value: response.id,
                        text: response.name,
                        selected: true
                    })
                );

                const modalEl = document.getElementById('addBusinessTypeModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();

                $(modalEl).on('hidden.bs.modal', function () {
                    new bootstrap.Modal(document.getElementById('add-project')).show();
                    $(modalEl).off('hidden.bs.modal');
                });

                $('#addBusinessTypeForm')[0].reset();
            }
        });
    });
    $('#addInvestmentTypeForm').on('submit', function (e) {
        e.preventDefault();

        const name = $('#investment_name').val();
        const token = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: "{{ route('investment.growup.investment-types.quick.add') }}",
            method: "POST",
            data: {
                name: name,
                _token: token
            },
            success: function (response) {
                $('#investment_type_id').append(
                    $('<option>', {
                        value: response.id,
                        text: response.name,
                        selected: true
                    })
                );

                const modalEl = document.getElementById('addInvestmentTypeModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();

                $(modalEl).on('hidden.bs.modal', function () {
                    new bootstrap.Modal(document.getElementById('add-project')).show();
                    $(modalEl).off('hidden.bs.modal');
                });

                $('#addInvestmentTypeForm')[0].reset();
            }
        });
    });

</script>
<script>
    $(document).ready(function () {
        function calculateDays() {
            let startDate = $('input[name="project_start_date"]').val();
            let roiDate = $('input[name="roi_start_date"]').val();

            if (startDate && roiDate) {
                let start = new Date(startDate);
                let roi = new Date(roiDate);

                if (!isNaN(start) && !isNaN(roi)) {
                    let diffTime = roi.getTime() - start.getTime();
                    let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    $('#investment_opportunity_days').val(diffDays >= 0 ? diffDays : 0);
                }
            }
        }

        $('input[name="project_start_date"], input[name="roi_start_date"]').on('dp.change', function () {
            calculateDays();
        });
    });
</script>

@endpush
