<div class="modal fade bs-example-modal-center" id="Modal-project-security-information" tabindex="-1" style="display: none;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
       <div class="modal-content shadow-lg">
          <div class="modal-header">
             <h4 class="warranty-details-card-header-title"><i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i>Add Project Security Information</h4>
             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body px-5">
            <form action="{{ route('investment.growup.project-description.quick-add-securityinfo') }}" method="POST">
                @csrf
                <div class="row">
                   <div class="col-lg-12">
                      <div class="form-group">
                         <label for="name">Name</label>
                         <input type="text" name="name" class="form-control custom-input" id="name" placeholder="Name" required>
                         @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                   </div>
                   <div class="col-lg-12">
                      <div class="hstack gap-2 justify-content-center pt-4 pb-3">
                         <a href="#" class="cancel-button-1" data-bs-dismiss="modal"><i class='bx bx-x bx-flashing' ></i> Cancel</a>
                         <button type="submit" class="submit-button-1"><i class='bx bx-upload bx-flashing' ></i> Submit</button>
                      </div>
                   </div>
                   <!--end col-->
                </div>
                <!--end row-->
            </form>
          </div>
       </div>
    </div>
 </div>
@push('scripts')
<script>
    let currentProjectId = null;

$(document).on('click', '.add-earnings', function (e) {
    e.preventDefault();

    currentProjectId = $(this).data('project-main-id');

    console.log("Current Project ID:", currentProjectId);

});
$(document).ready(function(){
    // Handle the security information form submission
    $('#Modal-project-security-information form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        var formData = form.serialize();

        // Log the form data being sent
        console.log("Form data being sent:", formData);

        $.ajax({
            type: "POST",
            url: url,
            data: formData,
            success: function(response) {
    console.log("Success response:", response);

    // Close the modal
    $('#Modal-project-security-information').modal('hide');

    // Get the data
    var data = response.data;

    // Example: You may have project ID accessible via a variable

    // Append the new element into the container after the last .col-sm-4
    var html = `
        <div class="col-sm-4">
            <div class="d-flex align-items-center ms-3">
                <div class="form-check form-switch me-2">
                    <input type="text"
                        name="project_security_informations_id[]"
                        value="${data.id}"
                        style="display: none;"
                        class="hidden-security-id-${data.id}_${currentProjectId}">
                    <input class="form-check-input me-2"
                        id="project_security_informations_status_${data.id}_${currentProjectId}"
                        type="checkbox" role="switch"
                        name="security_information[]"
                        data-id="${data.id}_${currentProjectId}">
                </div>
                <label class="form-check-label mt-0 me-2 text-dark"
                    for="project_security_informations_status_${data.id}_${currentProjectId}">
                    ${data.name}
                </label>
            </div>
        </div>
    `;

    // Append inside the .row container under #project-head
    $('#project-head .row').append(html);
},
            error: function(xhr) {
                // Log the error response
                console.log("Error response:", xhr.responseJSON);

                // Handle errors
                var errors = xhr.responseJSON.errors;
                $.each(errors, function(key, value) {
                    toastr.error(value[0]);
                });
            }
        });
    });
});
</script>
@endpush
