<div id="edit_about_{{ $about->id }}" class="modal fade"  tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog-centered modal-dialog modal-xl" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i> Edit About Us</h4>
             <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ route('about-us.update', $about->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method("PUT")
          <div class="modal-body">
             <div class="card-body">
                   <div class="row">
                     <div class="col-sm-8">
                        <div class="form-group">
                           <label for="title">Title<span class="text-danger"> *</span></label>
                           <input type="text" class="form-control" name="title" value="{{ old('title', $about->title) }}" placeholder="Enter title" required/>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="form-group">
                           <label for="year_of_experience">Year of Experience</label>
                           <input type="number" class="form-control" name="year_of_experience" min="0" value="{{ old('year_of_experience', $about->year_of_experience) }}"/>
                        </div>
                     </div>
                     <div class="col-sm-12">
                        <div class="form-group">
                           <label for="sub_title">Sub Title</label>
                            <input type="text" class="form-control" name="sub_title" value="{{ old('sub_title', $about->sub_title) }}" placeholder="Enter Sub title"/>
                        </div>
                     </div>
                     <div class="col-sm-12">
                        <div class="form-group">
                           <label for="quotes">Quotes</label>
                            <input type="text" class="form-control" name="quotes" value="{{ old('quotes', $about->quotes) }}" placeholder="Enter Quotes"/>
                        </div>
                     </div>
                     <div class="col-sm-12">
                        <div class="form-group">
                           <label for="description">Description<span class="text-danger"> *</span></label>
                           <textarea type="text" class="form-control summernote" id="description1" name="description" value="{{ old('description', $about->description) }}" required placeholder="Write Here">{{$about->description}}</textarea>
                        </div>
                     </div>
                   </div>
                   <div class="col-sm-6 image ">
                    <div class="form-group">
                       <label for="image">Image<span class="text-danger"> *</span></label>
                       <input type="file" class="form-control mb-3 edit_image" name="image" accept="image/*" >
                       @if($about->image)
                       <img class="edit_image_preview mt-2" id="edit_image_preview" src="{{ asset('storage/' . $about->image) }}" alt="Old Image" width="96" height="72">
                       @else
                       <img class="edit_image_preview d-none mt-2" src="" alt="Preview Image" width="96" height="72">
                       @endif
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
@push('script')
<script>
    // It's recommended to wrap your modal logic in a document ready function
    $(document).ready(function() {

    
    });
</script>
@endpush
