@extends('layouts.admin')
@section('title','Photo Gallery')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx  bx-image-alt bx-tada'></i>Create
                                Photo Gallery</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="galleryForm"
                            action="{{ isset($gallery) ? route('plastic-gallery.update', $gallery->id) : route('plastic-gallery.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if(isset($gallery))
                            @method("PUT")
                            @endif
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Album <span class="text-danger">*</span></label>
                                            <select class="form-select" name="plastic_album_id" id="plastic_album_id" {{
                                                $albums->isEmpty() ? 'disabled' : '' }} required>
                                                @if($albums->isEmpty())
                                                <option value="">First create an album</option>
                                                @else
                                                <option value="">--Select--</option>
                                                @foreach ($albums as $album)
                                                <option value="{{ $album->id }}">{{ $album->album_name }}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                            @error('plastic_album_id') <span class="text-danger">{{ $message }}</span> @enderror

                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="gallery_image">Gallery Image<span
                                                    class="text-danger">*</span></label>
                                            <input type="file" class="form-control custom-input mb-3"
                                                id="gallery_image_input" name="gallery_image"
                                                onchange="previewImage(this, '#gallery_image_preview')" required>

                                            <img class="border" id="gallery_image_preview"
                                                src="{{ isset($gallery) && $gallery->gallery_image ? asset('storage/' . $gallery->gallery_image) : asset('admin/assets/gallery.jpg') }}"
                                                width="90px" height="90px" alt="gallery_image">

                                            @error('gallery_image') <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select class="form-select" name="status" id="status">
                                                <option value="1" {{ (isset($gallery) ? $gallery->status == 1 : true)
                                                    ?
                                                    'selected' : '' }}>Active</option>
                                                <option value="0" {{ (isset($gallery) && $gallery->status == 0) ?
                                                    'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>


                                </div>
                            </div>
                            <div class="card-footer p-0">
                                <div class="hstack gap-2 justify-content-center p-3">
                                    <button type="button" class="w-25 cancel-button-1 p-1" id="galleryResetFormBtn"
                                        data-bs-dismiss="modal">
                                        <i class='bx bx-refresh fs-23'></i>
                                    </button>

                                    <button type="submit" id="gallerySubmitBtn" class="w-75 submit-button-1">
                                        <i class="bx bx-upload bx-flashing"></i>{{ isset($gallery) ? 'Update' : 'Save'
                                        }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-gallery bx-tada'></i>Gallery
                                Lists</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="add-row"
                                            class="display table table-striped table-hover basic-datatables" role="grid"
                                            aria-describedby="add-row_info">
                                            <thead class="">
                                                <tr role="row">
                                                    <th>Sl</th>
                                                    <th>Album Name</th>
                                                    <th class="text-center">Icon</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($galleries as $gallery)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{ $loop->iteration }}</td>
                                                    <td>
                                                        <p class="expense-title-1 mb-0">
                                                            {{$gallery->plasticAlbum->album_name}}</p>

                                                    </td>

                                                    <td class="text-center">
                                                        @if ($gallery->gallery_image)
                                                        <img class="border border-1 border-black rounded"
                                                            src="{{ asset('storage/' . $gallery->gallery_image) }}"
                                                            width="120px" height="85px">
                                                        @endif
                                                    </td>

                                                    <td class="text-center">

                                                        <form
                                                            action="{{ route('plastic-gallery.toggle-status', $gallery->id) }}"
                                                            method="GET" class="d-inline p-0 m-0">
                                                            <div class="button r" id="button-1">
                                                                <input type="checkbox" class="checkbox"
                                                                    id="statusSwitch{{ $gallery->id }}"
                                                                    onchange="this.form.submit()" {{ $gallery->status
                                                                == 0 ? 'checked' : '' }}>
                                                                <div class="knobs"></div>
                                                                <div class="layer"></div>
                                                            </div>
                                                        </form>


                                                        <div class="mt-2 form-button-action align-items-center">

                                                            <button class="btn btn-secondary btn-link btn-md"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#addRowModal-create-project">
                                                                <i class='bx bx-show'></i> </button>

                                                            <a href="#"
                                                                class="galleryedit btn btn-primary btn-link btn-md"
                                                                data-id="{{ $gallery->id }}"
                                                                data-name="{{ $gallery->gallery_name }}"
                                                                data-status="{{ $gallery->status }}"
                                                                data-plastic_album_id="{{ $gallery->plastic_album_id }}"
                                                                data-gallery_image="{{ asset('storage/' . $gallery->gallery_image) }}">
                                                                <i class="bx bxs-edit bx-tada"></i>
                                                            </a>

                                                            <a href="#" id="delete-gallery-link"
                                                                data-gallery-id="{{ $gallery->id }}" title="delete"
                                                                class="btn btn-warning btn-link btn-md"
                                                                data-original-title="Remove">
                                                                <i class="bx bx-trash-alt"></i></a>
                                                            <form id="delete-gallery-form-{{ $gallery->id }}"
                                                                action="{{ route('plastic-gallery.destroy', $gallery->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('script')
<script>
    function previewImage(input, targetSelector) {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.querySelector(targetSelector).src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}


$(".galleryedit").click(function () {

    let id = $(this).data("id");
    let name = $(this).data("name");
    let code = $(this).data("code");
    let status = $(this).data("status");
    let gallery_image = $(this).data("gallery_image");
    let plastic_album_id = $(this).data("plastic_album_id");
  let children_count = $(this).data("children_count");

    // Set update action URL
    $("#galleryForm").attr("action", `/dashboard/website/plastic-gallery/update/${id}`);
    $("input[name='_method']").remove();
    $("#galleryForm").append('<input type="hidden" name="_method" value="PUT">');

    // Fill form inputs
    $("#gallery_name").val(name || "");
    $("#status").val(status || 0);
    $("#plastic_album_id").val(plastic_album_id || "");

// console.log(status);

    // Image previews
    $("#gallery_image_preview").attr("src", gallery_image || "{{ asset('admin/assets/gallery.jpg') }}");
  // Reset dropdown - show all options first
    $('#gallery_id option').show();

    // Hide self gallery from dropdown
    $('#gallery_id option[value="' + id + '"]').hide();


    // Update UI
    $("#gallerySubmitBtn").text("Update");
    $("#galleryResetFormBtn").show();
});

    // Reset Button Click Handler
    $(document).ready(function () {
        $("#galleryResetFormBtn").click(function (e) {
            e.preventDefault();

            $("#galleryForm").attr("action", "{{ route('plastic-gallery.store') }}");
            $("input[name='_method']").remove();
            $("#plastic_album_id").prop('disabled', false).val("");
            $("#gallery_image_input").val("");
            $("#status").val("1");
            $("#gallery_image_preview").attr("src", "{{ asset('admin/assets/gallery.jpg') }}");
            $("#gallerySubmitBtn").text("Save");
        });
    });

</script>
<script>
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-gallery-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const galleryId = this.getAttribute('data-gallery-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this action!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // If confirmed, find the form and submit it
                        document.getElementById('delete-gallery-form-' + galleryId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
