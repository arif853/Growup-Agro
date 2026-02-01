<div id="edit_project_{{ $project->id }}" class="modal fade editProjectModal " tabindex="-1" role="dialog"
    style="display: none;">
    <div class="card modal-dialog extra-large-modal" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i
                        class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Edit Project</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('investment.growup.projects.update', $project->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-padding">
                                    <label for="largeInput">Project Name<span class="text-danger">*</span></label>
                                    <input type="text" name="project_name" class="form-control"
                                        value="{{ old('project_name', $project->project_name) }}" required>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-padding">
                                    <label for="largeInput">Project Short Name</label>
                                    <input type="text" class="form-control custom-input " name="project_short_name"
                                        value="{{ old('project_short_name', $project->project_short_name) }}"
                                        id="project_short_name" placeholder="Project Short Name">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-padding">
                                    <label for="largeInput">Project ID</label>
                                    <input type="text" class="form-control custom-input" id="project_code"
                                        value="{{ old('project_code', $project->project_code) }}" name="project_code"
                                        placeholder="Project ID" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-padding">
                                    <label for="parent_project">Parent Project</label>
                                    <select class="form-select form-control custom-input" id="parent_project"
                                        name="project_id">
                                        <option value="">-- Select Parent Project --</option>
                                        @foreach($projects as $parent)
                                        @if($parent->id != $project->id)
                                        <option value="{{ $parent->id }}" {{ $project->project_id == $parent->id ?
                                            'selected' : '' }}>
                                            {{ $parent->project_name }}
                                        </option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-padding">
                                    <label for="largeInput">Project Area /Address</label>
                                    <input type="text" class="form-control custom-input" id="project_area"
                                        name="project_area" value="{{ old('project_area', $project->project_area) }}"
                                        placeholder="Project Area/Address">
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
                                        <option value="{{ $category->id }}" {{ $project->project_category_id ==
                                            $category->id ?
                                            'selected' : '' }}>
                                            {{ $category->project_category_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-padding">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label>Business Type <span class="text-danger">*</span></label>
                                    </div>
                                    <select class="form-select form-control custom-input" id="edit_business_type_id"
                                        name="business_type_id">
                                        <option value="">Select Business Type</option>
                                        @foreach($businessTypes as $type)
                                        <option value="{{ $type->id }}" {{ $project->business_type_id == $type->id ?
                                            'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 investment-section_{{ $project->id }}">
                                <div class="form-group custom-padding">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label>Investment Type <span class="text-danger">*</span></label>
                                    </div>
                                    <select class="form-select form-control custom-input" id="edit_investment_type_id"
                                        name="investment_type_id">
                                        <option value="">Select Investment Type</option>
                                        @foreach($investmentTypes as $investment)
                                        <option value="{{ $investment->id }}" {{ $project->investment_type_id ==
                                            $investment->id ?
                                            'selected' : '' }}>
                                            {{ $investment->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-md-8">
                                <div class="form-group custom-padding">
                                    <label for="defaultSelect">Projected</label>
                                    <input type="text" class="form-control custom-input"
                                        value="{{ old('projected', $project->projected) }}" id="projected"
                                        name="projected" placeholder="Projected">
                                </div>
                            </div> --}}
                            <div class="col-md-4 image">
                                <div class="form-group custom-padding">
                                    <label>Image Upload</label>
                                    <input type="file" class="form-control mb-3 edit_image" name="image"
                                        accept="image/*">
                                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror

                                </div>
                            </div>
                            <div class="col-md-4 image d-flex align-items-center">
                                <div class="d-flex align-items-center ms-3">
                                    <label class="form-check-label text-dark">
                                        <input class="form-check-input me-2" id="is_long_term" name="is_long_term"
                                            type="checkbox" role="switch" {{$project->is_long_term ? 'checked' : ''}}>
                                        Is long term project?
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 ">
                                <div class="form-group custom-padding roi-cycle" style="{{$project->is_long_term ? '' : 'display: none'}}">
                                    <label>ROI Cycle</label>
                                    <select name="roi_cycle" id="roi_cycle" class="form-control custom-input" >
                                        <option value="">--Select--</option>
                                        <option value="3" {{$project->roi_cycle == 3 ? 'selected' : ''}}>3 Months</option>
                                        <option value="6" {{$project->roi_cycle == 6 ? 'selected' : ''}}>6 Months</option>
                                        <option value="9" {{$project->roi_cycle == 9 ? 'selected' : ''}}>9 Months</option>
                                        <option value="12" {{$project->roi_cycle == 12 ? 'selected' : ''}}>12 Months</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 image">
                                <div class="form-group custom-padding">
                                    @if($project->image)
                                    <img class="edit_image_preview mt-2" id="edit_image_preview"
                                        src="{{ asset('storage/' . $project->image) }}" alt="Old Image" width="96"
                                        height="72">
                                    @else
                                    <img class="edit_image_preview d-none mt-2" src="" alt="Preview Image" width="96"
                                        height="72">
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-12 d-flex justify-content-end ">
                                <div class="d-flex align-items-center ms-3">
                                    <div class="form-check form-switch me-2">
                                        <input class="form-check-input me-2" id="canInvestEdit_{{ $project->id }}" name="can_invest" type="checkbox" role="switch" {{ $project->can_invest ? 'checked' : '' }}>
                                    </div>
                                    <label class="form-check-label mt-0 me-2 text-dark">
                                        Can Invest
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 investment-section_{{ $project->id }}">
                                <div class="form-group">
                                    <label>Project Duration (Days)</label>
                                    <input type="number" class="form-control project-duration"
                                        name="project_duration_actual" id="project_duration_actual"
                                        value="{{ old('project_duration_actual', $project->project_duration_actual) }}"
                                        step="1" min="1">
                                </div>
                            </div>
                            <div class="col-sm-4 investment-section_{{ $project->id }}">
                                <div class="form-group">
                                    <label for="email2">Project Duration (for viewer)</label>
                                    <input type="text" class="form-control custom-input" readonly
                                        value="{{ old('project_duration_viewer', $project->project_duration_viewer) }}"
                                        id="project_duration_viewer" name="project_duration_viewer"
                                        placeholder="Project Duration (In Month)">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group custom-padding">
                                    <label for="status">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="1" @if ($project->status == 1) selected @endif>Active</option>
                                        <option value="0" @if ($project->status == 0) selected @endif>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row investment-section_{{ $project->id }}">
                            <div class="col-lg-8">
                                <div class="mt-3 custom-border-success-1 custom-bg-success-100 rounded">
                                    <div class="pt-2 pb-2 card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group custom-padding">
                                                    <label for="defaultSelect">Investment goal</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="investment_goal" name="investment_goal" readonly
                                                        value="{{ old('investment_goal', $project->investment_goal) }}"
                                                        placeholder="Investment goal">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group custom-padding">
                                                    <label>Min. investment
                                                        amount</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="min_investment_amount" name="min_investment_amount" readonly
                                                        value="{{ old('min_investment_amount', $project->min_investment_amount) }}"
                                                        placeholder="Min. investment amount">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="email2">Risk factor
                                                        (%)</label>
                                                    <input type="number" class="form-control custom-input"
                                                        value="{{ old('risk_factor', $project->risk_factor) }}"
                                                        id="risk_factor" name="risk_factor"
                                                        placeholder="Risk Factor (%)" step="0.01" min="0" max="100">

                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="email2">Repayment/Year</label>
                                                    <input type="number" class="form-control custom-input"
                                                        id="repayment_per_year" name="repayment_per_year"
                                                        value="{{ old('repayment_per_year', $project->repayment_per_year) }}"
                                                        placeholder="Repayments per Year" min="1" step="1">

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Annual ROI (%)</label>
                                                    <input type="number" class="form-control annual-roi"
                                                        name="annual_roi" id="edit_annual_roi"
                                                        value="{{ old('annual_roi', $project->annual_roi) }}"
                                                        step="0.01" min="0">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Investor ROI (%)</label>
                                                    <input type="number" class="form-control investor-roi"
                                                        name="investor_roi" id="edit_investor_roi"
                                                        value="{{ old('investor_roi', $project->investor_roi) }}" readonly>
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
                                                        <input type="text" class="form-control datepicker" readonly
                                                            value="{{ old('project_start_date', $project->project_start_date) }}"
                                                            name="project_start_date">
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
                                                        <input type="text" class="form-control datepicker" readonly
                                                            value="{{ old('roi_start_date', $project->roi_start_date) }}"
                                                            name="roi_start_date">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-calendar-check"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="email2">Investment opportunity from start date</label>
                                                    <input type="number" class="form-control custom-input" readonly
                                                        value="{{ old('investment_opportunity_days', $project->investment_opportunity_days) }}"
                                                        name="investment_opportunity_days"
                                                        placeholder="Investment opportunity from start date" readonly>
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
                            <i class='bx bx-upload bx-flashing'></i> Update
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
    <!-- /.modal-dialog -->
</div>
<script>
(function () {
  const modalId = 'edit_project_{{ $project->id }}';

  document.addEventListener('shown.bs.modal', function (e) {
    if (e.target.id !== modalId) return;

    const $m = $('#' + modalId);
    const $start = $m.find('input[name="project_start_date"]');
    const $roi   = $m.find('input[name="roi_start_date"]');
    const $out   = $m.find('input[name="investment_opportunity_days"]');

    function getDate($i) {
      const dtp = $i.data('DateTimePicker');                 // Eonasdan
      if (dtp && typeof dtp.date === 'function') {
        const m = dtp.date(); return m ? (m.toDate ? m.toDate() : new Date(m)) : null;
      }
      if ($i.data('datepicker') && typeof $i.datepicker === 'function') { // bootstrap-datepicker
        return $i.datepicker('getDate') || null;
      }
      const v = $i.val();                                     // fallback
      if (!v) return null;
      let m = v.match(/^(\d{4})[\/-](\d{1,2})[\/-](\d{1,2})$/); // YYYY/MM/DD or YYYY-MM-DD
      if (m) return new Date(+m[1], +m[2]-1, +m[3]);
      m = v.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);           // MM/DD/YYYY
      if (m) return new Date(+m[3], +m[1]-1, +m[2]);
      const d = new Date(v); return isNaN(d) ? null : d;
    }

    function calc() {
      const s = getDate($start);
      const r = getDate($roi);
      if (!s || !r) return;
      s.setHours(0,0,0,0); r.setHours(0,0,0,0);
      const days = Math.max(0, Math.ceil((r - s) / 86400000));
      $out.val(days);
    }

    // bind for whatever picker you use + manual typing
    $start.on('input change dp.change changeDate', calc);
    $roi.on('input change dp.change changeDate', calc);

    calc(); // initial
  });
})();
</script>
<script>
(function () {
  const modalId = 'edit_project_{{ $project->id }}';

  document.addEventListener('shown.bs.modal', function (e) {
    if (e.target.id !== modalId) return;

    const $m   = $('#' + modalId);
    const $dur = $m.find('#project_duration_actual, .project-duration').first();
    const $ann = $m.find('#edit_annual_roi, .annual-roi').first();
    const $out = $m.find('#edit_investor_roi, .investor-roi').first();

    function calcInvestorROI() {
      const duration = parseFloat($dur.val()) || 0;
      const annual   = parseFloat($ann.val()) || 0;
      if (duration > 0 && annual > 0) {
        $out.val(((annual / 365) * duration).toFixed(2));
      } else {
        $out.val('');
      }
    }

    $dur.on('input change', calcInvestorROI);
    $ann.on('input change', calcInvestorROI);
    calcInvestorROI(); // initial fill
  });
})();
</script>


@push('scripts')
<script>
    $(document).on('change', '#is_long_term', function () {
        if ($(this).is(':checked')) {
            $('.roi-cycle').fadeIn();
            $('#roi_cycle').prop('disabled', false);
        } else {
            $('.roi-cycle').fadeOut();
            $('#roi_cycle').prop('disabled', true);
        }
    });

    $(document).ready(function() {
        $('#canInvestEdit_{{ $project->id }}').on('change', function() {
            if ($(this).is(':checked')) {
                $('.investment-section_{{ $project->id }}').show();
            } else {
                $('.investment-section_{{ $project->id }}').hide();
            }
        });

        $('#canInvestEdit_{{ $project->id }}').trigger('change');


    });

  $(document).ready(function () {
    function calculateROI(modal) {
        const duration = parseFloat(modal.find('.project-duration').val()) || 0;
        const annualROI = parseFloat(modal.find('.annual-roi').val()) || 0;

        if (duration > 0 && annualROI > 0) {
            const investorROI = (annualROI / 365) * duration;
            modal.find('.investor-roi').val(investorROI.toFixed(2));
        } else {
            modal.find('.investor-roi').val('');
        }
    }

    // Disable fields if ROI start date < today
    function checkROIStartDate(modal) {
        const roiStartDate = modal.find('input[name="roi_start_date"]').val();
        if (!roiStartDate) return;

        const today = new Date();
        const roiDate = new Date(roiStartDate);

        if (roiDate < today.setHours(0,0,0,0)) {
            // Disable all inputs except hidden + CSRF + submit/cancel buttons
            modal.find('input, select, textarea, button').each(function () {
                const type = $(this).attr('type');
                if (type !== 'hidden' && type !== 'submit' && !$(this).hasClass('btn-close')) {
                    $(this).prop('disabled', true);
                }
            });
        }
    }

    // On modal show → calculate ROI & check ROI date
    $('.editProjectModal').on('shown.bs.modal', function () {
        const modal = $(this);
        calculateROI(modal);
        checkROIStartDate(modal);
    });

    // On input change → recalc ROI
    $('.editProjectModal').on('input', '.project-duration, .annual-roi', function () {
        calculateROI($(this).closest('.modal'));
    });

    // Toggle investment section
    $('#canInvestEdit_{{ $project->id }}').on('change', function () {
        if ($(this).is(':checked')) {
            $('.investment-section_{{ $project->id }}').show();
        } else {
            $('.investment-section_{{ $project->id }}').hide();
        }
    }).trigger('change');

    // Toggle ROI cycle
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


    $(document).ready(function() {

        function calculateROI() {

            const duration = parseFloat($(this).closest('.modal').find('.project-duration').val()) || 0;
            const annualROI = parseFloat($(this).closest('.modal').find('.annual-roi').val()) || 0;
            const investorROI = (annualROI / 365) * duration;

            $(this).closest('.modal').find('.investor-roi').val(investorROI.toFixed(2));
        }

        $('.editProjectModal').on('shown.bs.modal', function() {
            calculateROI.call(this);
        });

        $('.editProjectModal').on('input', '.project-duration, .annual-roi', function() {
            calculateROI.call($(this).closest('.modal'));
        });
    });
</script>
<script>
(function ($) {
  // Init datetimepickers in a modal for both classes
  function initPickers($m){
    $m.find('input.datepicker, input.datepicker1').each(function(){
      const $i = $(this);
      if (!$i.data('DateTimePicker')) {
        $i.datetimepicker({ format: 'YYYY/MM/DD', icons: {} });
      }
    });
  }

  // Read date from plugin, not from string
  function getPickerDate($i){
    const dtp = $i.data('DateTimePicker');
    if (dtp && typeof dtp.date === 'function') {
      const m = dtp.date();
      return m ? m.toDate() : null;
    }
    return null;
  }

  // Days diff into investment_opportunity_days
  function calcDays($m){
    const $s = $m.find('input[name="project_start_date"]');
    const $r = $m.find('input[name="roi_start_date"]');
    const s = getPickerDate($s);
    const r = getPickerDate($r);
    if (!s || !r) return;
    s.setHours(0,0,0,0); r.setHours(0,0,0,0);
    const days = Math.max(0, Math.ceil((r - s)/86400000));
    $m.find('input[name="investment_opportunity_days"]').val(days);
  }

  // ROI calc supports Add (ids) and Edit (classes)
  function calcROI($m){
    const dur = parseFloat(($m.find('.project-duration').val()||$m.find('#project_duration_actual').val())||0);
    const ann = parseFloat(($m.find('.annual-roi').val()||$m.find('#annual_roi').val())||0);
    const out = $m.find('.investor-roi').length ? $m.find('.investor-roi') : $m.find('#investor_roi');
    if (dur>0 && ann>0) out.val(((ann/365)*dur).toFixed(2)); else out.val('');
  }

  // Lock edit modal when ROI start date ≤ today
  function lockIfPastROI($m){
    const $r = $m.find('input[name="roi_start_date"]');
    const r = getPickerDate($r);
    if (!r) return;
    const today = new Date(); today.setHours(0,0,0,0);
    const lock = r <= today;
    if (!lock) return;

    // make text/number readonly, disable selects and checks
    $m.find('input[type="text"],input[type="number"],input[type="email"],input[type="tel"],textarea').prop('readOnly', true);
    $m.find('select,input[type="checkbox"],input[type="radio"],input[type="file"]').prop('disabled', true);

    // keep modal controls usable
    $m.find('.btn-close,.cancel-button-1,.submit-button-1').prop('disabled', false);

    // re-enable on submit so values post
    $m.find('form').off('submit.unlock').on('submit.unlock', function(){
      $m.find('select,input[type="checkbox"],input[type="radio"],input[type="file"]').prop('disabled', false);
    });
  }

  // Investment section toggles
  function bindInvestmentToggles($m){
    // Add modal
    $m.find('#canInvest').off('change.inv').on('change.inv', function(){
      $m.find('.investment-section').toggle(this.checked);
    }).trigger('change');

    // Edit modal (class name contains project id)
    $m.find('[id^="canInvestEdit_"]').off('change.inv').on('change.inv', function(){
      $m.find('[class*="investment-section_"]').toggle(this.checked);
    }).trigger('change');
  }

  function bindLongTerm($m){
    $m.off('change.lt', '#is_long_term').on('change.lt', '#is_long_term', function(){
      const on = $(this).is(':checked');
      const $box = $m.find('.roi-cycle');
      $box.toggle(on);
      $box.find('#roi_cycle').prop('disabled', !on);
    });
  }

  // Generic date change binder
  function bindDateRecalc($m){
    const selector = 'input[name="project_start_date"], input[name="roi_start_date"]';
    // both picker event and manual changes
    $m.off('.dates')
      .on('dp.change.dates change.dates input.dates', selector, function(){
        calcDays($m);
        calcROI($m);
        if ($m.hasClass('editProjectModal')) lockIfPastROI($m);
      });
  }

  // Add modal
  $(document).on('shown.bs.modal', '#add-project', function(){
    const $m = $(this);
    initPickers($m);
    bindDateRecalc($m);
    bindInvestmentToggles($m);
    bindLongTerm($m);
    // initial compute
    calcDays($m);
    calcROI($m);
  });

  // Edit modal(s)
  $(document).on('shown.bs.modal', '.editProjectModal', function(){
    const $m = $(this);
    initPickers($m);
    bindDateRecalc($m);
    bindInvestmentToggles($m);
    bindLongTerm($m);
    // initial compute + lock
    calcDays($m);
    calcROI($m);
    lockIfPastROI($m);
  });

})(jQuery);
</script>


@endpush
