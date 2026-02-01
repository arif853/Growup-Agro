<div id="add-mobile-banking-withdrawal-account-info" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title">
                    <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Mobile Banking Account
                </h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form
                action="{{ isset($bankinginformation) ? route('investor.bankinginformation.update', $bankinginformation->id) : route('investor.bankinginformation.store') }}"
                method="POST">
                @csrf
                @if(isset($bankinginformation))
                @method('PUT')
                @endif
                <input type="text" name="bank_account_name" value="{{$bankinginformation->bank_account_name?? ''}}" style="display: none;">
                <input type="text" name="bank_name" value="{{$bankinginformation->bank_name?? ''}}" style="display: none;">
                <input type="text" name="branch_name" value="{{$bankinginformation->branch_name?? ''}}" style="display: none;">
                <input type="text" name="account_number" value="{{$bankinginformation->account_number?? ''}}" style="display: none;">
                <input type="text" name="routing_no" value="{{$bankinginformation->routing_no?? ''}}" style="display: none;">
                <div class="modal-body">
                    <input type="text" name="account_type" value="mobilebanking" style="display: none;">
                    <!-- bKash Number -->
                    <div class="mb-3">
                        <label for="bkash_number" class="form-label">bKash Number</label>
                        <input type="text" class="form-control" id="bkash_number" name="bkash_number"
                            placeholder="Enter bKash Number" value="{{ $bankinginformation->bkash_number ?? '' }}">
                    </div>

                    <!-- Nagad Number -->
                    <div class="mb-3">
                        <label for="nagad_number" class="form-label">Nagad Number</label>
                        <input type="text" class="form-control" id="nagad_number" name="nagad_number"
                            placeholder="Enter Nagad Number" value="{{ $bankinginformation->nagad_number ?? '' }}">
                    </div>

                    <!-- Rocket Number -->
                    <div class="mb-3">
                        <label for="rocket_number" class="form-label">Rocket Number</label>
                        <input type="text" class="form-control" id="rocket_number" name="rocket_number"
                            placeholder="Enter Rocket Number" value="{{ $bankinginformation->rocket_number ?? '' }}">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="create-btn-danger" data-bs-dismiss="modal">
                            <i class='bx bx-x bx-flashing'></i> Cancel
                        </a>
                        <button class="create-btn-success">
                            <i class='bx bx-upload bx-flashing'></i> Save
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
