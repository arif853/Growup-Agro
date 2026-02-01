<div id="add-income" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <form action="{{ route('investor.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Create Investor</h4>
                    <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <input type="hidden" name="modal_id" value="#add-investor">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="name">Debit<span class="text-danger">*</span></label>
                                     <select class="form-select form-control custom-input select2" name="debit_id" id="debitId" required>
                                        <option value="" disabled selected>--Select Debitor--</option>

                                    </select>
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="phone">Credit<span class="text-danger">*</span></label>
                                    <select class="form-select form-control custom-input select2" name="credit_id" id="creditId" required>
                                        <option value="" disabled selected>--Select Creditor--</option>
                                    </select>
                                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">Description<span class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control custom-input" id="description" cols="5" rows="4"></textarea>
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="nid">Nid Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="nid" placeholder="Enter NID Number" value="{{ old('nid') }}" required>
                                    @error('nid') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control custom-input" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <div class="modal-button-box">
                        <button type="button" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing'></i> Cancel</button>
                        <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing'></i> Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<style>
    .select2-dropdown {
        z-index: 99999 !important;
    }
    .select2-container--bootstrap {
        z-index: 9999 !important;
    }
</style>
@endpush
