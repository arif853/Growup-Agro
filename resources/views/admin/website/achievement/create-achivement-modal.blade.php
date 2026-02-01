<div id="create-achievement-modal" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class=" modal-dialog modal-dialog-centered" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Create Counter</h4>
             <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ route('achievement.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
          <div class="modal-body">
             <div class="card-body">
                    @csrf
                   <div class="row">
                      <div class="col-sm-12">
                         <div class="form-group">
                            <label for="title">Title<span class="text-danger">*</span></label>
                            <input type="text" class="form-control custom-input" id="title" name="title" placeholder="Title" required>
                         </div>
                      </div>
                      <div class="col-sm-12">
                         <div class="form-group">
                            <label for="amount">Amount<span class="text-danger">*</span></label>
                            <input type="text" id="amount" name="amount" class="form-control custom-input"  pattern="^(\d{1,3}(,\d{3})*|\d+)$" required placeholder="Enter amount">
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
       <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
 </div>
