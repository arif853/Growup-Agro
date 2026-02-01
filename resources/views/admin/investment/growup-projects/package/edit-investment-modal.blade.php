<div id="edit-investment-{{$package->id}}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="package-details-card-header-title"><i
                        class="bx bx-dollar bx-tada bx-flip-horizontal"></i>Investment Information</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('package.investment') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="card-body">
                        <input type="hidden" name="package_id" value="{{$package->id}}">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="business_type">Business Type</label>
                                    <input type="text" class="form-control custom-input" name="business_type"
                                        placeholder="Business Type" value="{{ $package?->investment?->business_type ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="investment_goal">Investment Goal</label>
                                    <input type="text" class="form-control custom-input" name="investment_goal"
                                        placeholder="Investment Goal" value="{{ $package?->investment?->investment_goal ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="risk_factor">Risk Factor</label>
                                    <input type="text" class="form-control custom-input" name="risk_factor"
                                        placeholder="Risk Factor" value="{{ $package?->investment?->risk_factor ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="repayment_year">Repayment/Year:</label>
                                    <input type="text" class="form-control custom-input" name="repayment_year"
                                        placeholder="Repayment/Year:" value="{{ $package?->investment?->repayment_year ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="annually_roi">Annually ROI(%)</label>
                                    <input type="number" min="0" class="form-control custom-input" name="annually_roi"
                                        placeholder="Annually ROI(%)" value="{{ $package?->investment?->annually_roi ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="investor_to_get_roi">Investor To Get ROI(%)</label>
                                    <input type="number" min="0" class="form-control custom-input"
                                        name="investor_to_get_roi" placeholder="Investor To Get ROI(%)" value="{{ $package?->investment?->investor_to_get_roi ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" class="form-control custom-input" name="start_date"
                                        placeholder="Start Date"  value="{{ $package?->investment?->start_date ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="min_invest_amount">Min. Investment Amount</label>
                                    <input type="number" min="0" class="form-control custom-input"
                                        name="min_invest_amount" placeholder="Min. Investment Amount"  value="{{ $package?->investment?->min_invest_amount ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="roi_start_date">ROI Start Date</label>
                                    <input type="date" class="form-control custom-input" name="roi_start_date"
                                        placeholder="ROI Start Date"  value="{{ $package?->investment?->roi_start_date ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="project_duration_days">Project Duration (Days)</label>
                                    <input type="number" min="0" class="form-control custom-input"
                                        name="project_duration_days" placeholder="Project Duration (Days)"  value="{{ $package?->investment?->project_duration_days ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="projected">Projected</label>
                                    <input type="text" class="form-control custom-input" name="projected"
                                        placeholder="Projected" value="{{ $package?->investment?->projected ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="project_duration">Project Duration (For Viewer)</label>
                                    <input type="text" class="form-control custom-input" name="project_duration"
                                        placeholder="Project Duration (For Viewer)" value="{{ $package?->investment?->project_duration ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="finally_closed">Finally Closed</label>
                                    <select class="form-select select2" id="finally_closed" name="finally_closed">
                                        <option value="1" {{ $package?->investment?->finally_closed == 1 ? 'selected' : '' }}>Yes</option>
                                        <option value="0" {{ $package?->investment?->finally_closed == 0 ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="days_from_start_date">Days of Investment Oppertunity from Start
                                        Date</label>
                                    <input type="number" min="0" class="form-control custom-input"
                                        name="days_from_start_date"
                                        placeholder="Days of Investment Oppertunity from Start Date" value="{{ $package?->investment?->days_from_start_date ?? '' }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>
                            Cancel</a>
                        <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i>
                            Save</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


@push('scripts')
<script>
    $(document).ready(function () {
        // Initialize Select2 after the modal is shown

        $('#add-package').on('shown.bs.modal', function () {
            const modal = $(this);
            modal.find('#mother_project, #project_type, #status, #finally_closed').select2({
                dropdownParent: modal,
                dropdownAutoWidth: true,
                width: '100%'
            });
        });
    });

</script>
@endpush
