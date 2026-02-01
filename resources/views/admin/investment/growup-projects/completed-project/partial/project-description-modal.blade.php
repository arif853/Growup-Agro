<div class="modal fade bs-example-modal-center" id="project-description_{{ $project->id }}" tabindex="-1"
    aria-labelledby="exampleModalgridLabel" style="display: none;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable large-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>
                    Project Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('investment.growup.project-description.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <input type="text" name="project_id" value="{{ $project->id }}" hidden>
                        <div class="col-lg-12">
                            <div class="mt-3 custom-border-success-1 rounded">
                                <div class="card-body p-2 px-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                                        <a class="align-items-center"
                                            role="button" aria-expanded="true">
                                            <h5
                                                class="p-0 m-0 d-flex align-items-center justify-content-center client-main-title">
                                                Project Description<i class="bx bx-badge-check text-success ms-1"></i>
                                            </h5>
                                        </a>
                                        <div class="d-flex align-items-center justify-content-end">
                                            <div class="form-check form-check-md form-switch p-0 m-0">
                                                <input class="form-check-input me-2" type="checkbox" role="switch" data-bs-toggle="collapse" href="#project-overview-{{ $project->id }}" name="project_overview_check" {{ !$project->projectDetail || $project->projectDetail?->project_overview_check? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="collapse {{ $project->projectDetail?->project_overview || !$project->projectDetail || $project->projectDetail?->project_overview_check? 'show' : '' }}" id="project-overview-{{ $project->id }}" style="">
                                    <div class="p-3 pb-2 card-body client-details-inner">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <textarea class="form-control custom-input-s tinyTextarea" id="editor_{{ $project->id }}" name="project_overview"
                                                        rows="5">{{ $project->projectDetail?->project_overview }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-5" id="project-keys-{{ $project->id }}">
                        @if($project->keyPoints->isNotEmpty())
                            @foreach($project->keyPoints as $keyPoint)
                            <div class="col-lg-12 mb-3">
                                <div class="custom-border-success-1 rounded h-100">
                                    <div class="card-body p-2 px-3">
                                        <div class="d-flex align-items-center justify-content-between">
                                            {{-- Hidden input for the ID, crucial for updates --}}
                                            <input type="hidden" name="key_point_id[]" value="{{ $keyPoint->id }}">
                                            <h5 class="p-0 m-0 client-main-title">Project Key Point</h5>
                                            <div>
                                                <button type="button" class="action-btn-info p-2 h-10 w-auto fs-10 add-key-button me-2">
                                                    <i class="bx bx-plus me-1"></i> Add key
                                                </button>
                                                <button type="button" class="action-btn-danger p-2 h-10 w-auto fs-10 remove-key-col-button">
                                                    <i class='bx bx-x'></i> Remove
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="p-3 pt-2 pb-2 card-body client-details-inner">
                                        <div class="row">
                                            <div class="col-md-5 mb-2">
                                                <input type="text" class="form-control custom-input" name="key_title[]" placeholder="Key Title" value="{{ $keyPoint->title }}">
                                            </div>
                                            <div class="col-md-7">
                                                <textarea class="form-control custom-input-s" id="mytextEditor" name="key_description[]" rows="4" placeholder="Key Description">{{ $keyPoint->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            {{-- Show one empty block if there are no saved key points --}}
                            <div class="col-lg-12 mb-3">
                                <div class="custom-border-success-1 rounded h-100">
                                    <div class="card-body p-2 px-3">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <input type="hidden" name="key_point_id[]" value=""> {{-- Empty value for new items --}}
                                            <h5 class="p-0 m-0 client-main-title">Project Key Points</h5>
                                            <button type="button" class="action-btn-info p-2 h-10 w-auto fs-10 add-key-button">
                                            <i class="bx bx-plus me-1"></i> Add key
                                            </button>
                                            <button type="button" class="btn btn-icon btn-sm btn-outline-danger rounded-pill remove-key-col-button" style="display: none;">
                                                <i class='bx bx-x'></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="p-3 pt-2 pb-2 card-body client-details-inner">
                                        <div class="row">
                                            <div class="col-md-5 mb-2">
                                                <input type="text" class="form-control custom-input" name="key_title[]" placeholder="key Title" >
                                            </div>
                                            <div class="col-md-7">
                                                <textarea class="form-control custom-input-s" name="key_description[]" rows="4" placeholder="key Description"></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                    <div class="col-lg-12">
                        <div class="mt-4 custom-border-success-1 custom-bg-purple-100 rounded">
                            <div class="card-body p-3 pt-2">
                                <a class="align-items-center"
                                    role="button" aria-expanded="true" aria-controls="project-head">
                                    <h5
                                        class="pb-1 pt-2 m-0 d-flex align-items-center justify-content-center client-main-title">
                                        Security Information<i class="bx bx-badge-check text-success ms-1"></i>
                                    </h5>
                                </a>
                                <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                                    <h6 class="fs-12 fw-400 text-dark">Grow Up provides
                                        the following documents to investors:</h6>
                                    <div class="d-flex align-items-center justify-content-end">
                                        <div class="form-check form-check-md form-switch me-2">
                                            <label class="form-check-label mt-0">
                                                <input class="form-check-input me-2 enable-all-modules"
                                                    type="checkbox"
                                                    role="switch"
                                                    id="enable_all_module_{{ $project->id }}"
                                                    data-project-id="{{ $project->id }}">
                                                Enable all Module
                                            </label>

                                        </div>
                                        {{-- <a href="#" class="add-earnings text-primary mb-2" data-project-main-id="{{ $project->id }}"><i
                                                class="ti ti-plus me-2"></i>Add New</a> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="collapse show" id="project-head" style="">
                                <div class="pt-2 pb-2 card-body client-details-inner">
                                    <div class="row">
                                        @foreach ($projectSecurityInformations as $projectSecurityInformation)
                                            <div class="col-sm-4">
                                                <div class="d-flex align-items-center ms-3">
                                                    <div class="form-check form-switch me-2">
                                                        <input type="text"
                                                            name="project_security_informations_id[]"
                                                            value="{{ $projectSecurityInformation->id }}"
                                                            style="display: none;"
                                                            class="hidden-security-id-{{ $projectSecurityInformation->id }}_{{$project->id}}">
                                                        <input class="form-check-input me-2"
                                                            id="project_security_informations_status_{{ $projectSecurityInformation->id }}_{{ $project->id }}"
                                                            type="checkbox" role="switch"
                                                            name="security_information[]"
                                                            data-id="{{ $projectSecurityInformation->id }}_{{ $project->id }}"

                                                            {{ $projectDescSecurInfos->contains(function ($item) use ($projectSecurityInformation, $project) {
                                                                return $item->project_security_information_id == $projectSecurityInformation->id &&
                                                                    $item->project_description_id == $project->projectDetail?->id;
                                                            }) ? 'checked' : '' }}>
                                                    </div>
                                                    <label class="form-check-label mt-0 me-2 text-dark" for="project_security_informations_status_{{ $projectSecurityInformation->id }}">
                                                        {{ $projectSecurityInformation->name }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="hstack gap-2 justify-content-center pt-4 pb-3">
                            <a href="#" class="cancel-button-1" data-bs-dismiss="modal">
                                <i class='bx bx-x bx-flashing'></i> Cancel
                            </a>
                            <button type="submit" class="submit-button-1">
                                <i class='bx bx-upload bx-flashing'></i> Submit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
