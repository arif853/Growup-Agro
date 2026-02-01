<div id="assign-farmer" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-dialog-centered" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h4 class="project-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Add New Project</h4>
             <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
             <div class="card-body">
                <form>
                   <div class="row">
                      <div class="col-sm-12">
                         <div class="form-group">
                            <label for="farmer_name">Farmer Name</label>
                            <select class="form-select select2" id="farmer_name">
                                <option value="goat">Arif</option>
                                <option value="chicken">Amit</option>
                                <option value="cow">Mizan</option>
                              </select>
                         </div>
                      </div>
                   </div>
                </form>
             </div>
          </div>
          <div class="modal-footer border-0">
             <div class="modal-button-box">
                 <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing' ></i> Cancel</a>
                <a href="#" class="submit-button-1"><i class='bx bx-upload bx-flashing' ></i> Save</a>
             </div>
          </div>
       </div>
       <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
 </div>


 @push('scripts')
 <script>
     $(document).ready(function () {
         // Initialize Select2 after the modal is shown

         $('#assign-farmer').on('shown.bs.modal', function () {
             const modal = $(this);
             modal.find('#farmer_name').select2({
                 dropdownParent: modal,
                 dropdownAutoWidth: true,
                 width: '100%'
             });
         });
     });
 </script>
 @endpush
