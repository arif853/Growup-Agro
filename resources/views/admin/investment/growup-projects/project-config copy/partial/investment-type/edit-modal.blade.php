<div class="modal fade" id="editRowModal-investment-{{$investmenttype->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="card card-round mb-0">
                <div class="card-header project-details-card-header d-flex justify-content-between">
                    <h4 class="project-details-card-header-title">
                        <i class="bx bx-edit bx-tada"></i> Create New Investment Type
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>
                <form action="{{ route('investment.growup.investment-types.update',$investmenttype->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="parent_type">Investment Type Parent</label>
                                    <select name="parent_type" id="parent_type" class="form-select form-control custom-input">
                                        <option value="">Select Investment Type</option>
                                        @foreach ($investmenttypes as $type)
                                        @if ($type->name == 'Shariah')
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                    {{-- <input type="text" class="form-control custom-input" id="parent_type" name="parent_type"
                                        placeholder="Investment Type Name Parent"> --}}
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="name">Investment Type Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" id="name" name="name" value="{{$investmenttype->name}}"
                                        placeholder="Investment Type Name" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="code">Investment Type ID</label>
                                    <input type="text" class="form-control custom-input" id="code" name="code"
                                        placeholder="Investment Type ID" value="{{$investmenttype->code}}">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="create_date">Create Date</label>
                                    <input type="date" class="form-control custom-input" id="create_date" name="create_date" value="{{$investmenttype->create_date}}">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-select form-control custom-input" id="status" name="status">
                                        <option value="1" {{ $investmenttype->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $investmenttype->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer p-0">
                        <div class="hstack gap-2 justify-content-center p-3">
                                <a href="#" class="w-25 cancel-button-1 p-1" data-bs-dismiss="modal"><i class="bx bx-refresh fs-23"></i></a>
                                <button type="submit" class="w-75 submit-button-1"><i class="bx bx-upload bx-flashing"></i> Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
