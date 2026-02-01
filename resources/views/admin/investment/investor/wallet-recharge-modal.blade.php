<div id="wallet-recharge-modal-{{ $investor->id }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="{{ route('wallet.recharge') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Recharge</h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <strong>{{ $investor->name }}</strong>'s wallet balance:
                        <span class="fw-bold">৳ {{ number_format($investor->wallet->balance ?? 0, 2) }}</span>
                    </div>
                    <input type="hidden" name="investor_id" value="{{ $investor->id }}">
                    <input type="hidden" name="modal_id" value="#wallet-recharge-modal-{{ $investor->id }}">
                    <div class="mb-3">
                        <label for="recharge_type" class="form-label">
                            Recharge Type <span class="text-danger">*</span>
                        </label>
                        <select class="form-control custom-input" id="recharge_type" name="recharge_type" required>
                            <option value="" disabled selected>--- Select --</option>
                            <option value="cash">Cash</option>
                            <option value="bank">Bank</option>
                            <option value="bkash">bKash</option>
                            <option value="nagad">Nagad</option>
                            <option value="rocket">Rocket</option>
                        </select>
                        @error('recharge_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" class="form-control custom-input" id="amount" min="0" step="0.01" name="amount" placeholder="Enter amount" required>
                        @error('amount') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Note/Remark</label>
                        <textarea name="note" class="form-control custom-input" cols="20" rows="5"></textarea>
                        @error('note') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i>Cancel</a>
                        <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    $(document).ready(function() {
        @if(session('show_modal'))
            $("{{ session('show_modal') }}").modal('show');
        @endif
    });
</script>
@endpush
