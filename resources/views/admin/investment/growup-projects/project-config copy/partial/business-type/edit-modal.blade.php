<div class="modal fade" id="editRowModal-business-{{$businesstype->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="card card-round mb-0">
                <div class="card-header project-details-card-header text-center">
                    <h4 class="project-details-card-header-title">
                        <i class="bx bx-edit bx-tada"></i> Create New Business Type
                    </h4>
                </div>
                <form action="{{ route('investment.growup.business-types.update',$businesstype->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="name">Business Type Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" id="name" name="name" value="{{$businesstype->name}}"
                                        placeholder="Business Type Name" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="code">Business Type ID</label>
                                    <input type="text" class="form-control custom-input" id="code" name="code"
                                        placeholder="Business Type ID" value="{{$businesstype->code}}">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="create_date">Create Date</label>
                                    <input type="date" class="form-control custom-input" id="create_date" name="create_date" value="{{$businesstype->create_date}}">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-select form-control custom-input" id="status" name="status">
                                        <option value="1" {{ $businesstype->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $businesstype->status == 0 ? 'selected' : '' }}>Inactive</option>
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
