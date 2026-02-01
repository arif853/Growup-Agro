<div id="edit_counter_{{ $counter->id }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog-centered modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i>
                    Edit Counter</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('counter.update', $counter->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="title_1">Title 1<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control custom-input" id="title_1" name="title_1" value="{{ old('title_1', $counter->title_1) }}" required
                                        placeholder="Title 1">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="amount_1">Amount 1<span class="text-danger"> *</span></label>
                                    <input type="text" id="amount_1" name="amount_1" class="form-control custom-input" value="{{ old('amount_1', $counter->amount_1) }}" required >
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="title_2">Title 2<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control custom-input" name="title_2" id="title_2" value="{{ old('title_2', $counter->title_2) }}" required
                                        placeholder="Title 2">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="amount_2">Amount 2<span class="text-danger"> *</span></label>
                                    <input type="text" id="amount_2" name="amount_2" class="form-control custom-input" value="{{ old('amount_2', $counter->amount_2) }}" required >
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="title_3">Title 3<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control custom-input" name="title_3" id="title_3" value="{{ old('title_3', $counter->title_3) }}" required
                                        placeholder="Title 3">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="amount_3">Amount 3<span class="text-danger"> *</span></label>
                                    <input type="text" id="amount_3" name="amount_3" class="form-control custom-input" value="{{ old('amount_3', $counter->amount_3) }}" required >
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
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
