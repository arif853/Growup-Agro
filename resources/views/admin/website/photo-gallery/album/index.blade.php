@extends('layouts.admin')
@section('title','Photo Album')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx  bx-image-alt bx-tada'></i>Create
                                Photo Album</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="albumForm"
                            action="{{ isset($album) ? route('album.update', $album->id) : route('album.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if(isset($album))
                            @method("PUT")
                            @endif
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="album_name">Album Name<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control custom-input" name="album_name" required
                                                id="album_name" value="{{ $album->album_name ?? '' }}"
                                                placeholder="Album Name">
                                            @error('album_name') <span class="text-danger">{{ $message
                                                }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="album_image">Album Image</label>
                                            <input type="file" class="form-control custom-input mb-3" id="album_image_input"
                                                name="album_image" onchange="previewImage(this, '#album_image_preview')">

                                            <img class="border" id="album_image_preview"
                                                src="{{ isset($album) && $album->album_image ? asset('storage/' . $album->album_image) : asset('admin/assets/gallery.jpg') }}"
                                                width="90px" height="90px" alt="album_image">

                                            @error('album_image') <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select class="form-select" name="status" id="status">
                                                <option value="1" {{ (isset($album) ? $album->status == 1 : true)
                                                    ?
                                                    'selected' : '' }}>Active</option>
                                                <option value="0" {{ (isset($album) && $album->status == 0) ?
                                                    'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>


                                </div>
                            </div>
                            <div class="card-footer p-0">
                                <div class="hstack gap-2 justify-content-center p-3">
                                    <button type="button" class="w-25 cancel-button-1 p-1" id="albumResetFormBtn"
                                        data-bs-dismiss="modal">
                                        <i class='bx bx-refresh fs-23'></i>
                                    </button>

                                    <button type="submit" id="albumSubmitBtn" class="w-75 submit-button-1">
                                        <i class="bx bx-upload bx-flashing"></i>{{ isset($album) ? 'Update' : 'Save'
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
                            <h4 class="project-details-card-header-title"><i class='bx bx-album bx-tada'></i>Album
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
                                                @foreach ($albums as $album)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{ $loop->iteration }}</td>
                                                    <td>
                                                        <p class="expense-title-1 mb-0">
                                                            {{$album->album_name}}</p>
                                                      
                                                    </td>

                                                    <td class="text-center">
                                                        @if ($album->album_image)
                                                        <img class="border border-1 border-black rounded"
                                                            src="{{ asset('storage/' . $album->album_image) }}"
                                                            width="120px" height="85px">
                                                        @endif
                                                    </td>

                                                    <td class="text-center">

                                                        <form
                                                            action="{{ route('album.toggle-status', $album->id) }}"
                                                            method="GET" class="d-inline p-0 m-0">
                                                            <div class="button r" id="button-1">
                                                                <input type="checkbox" class="checkbox"
                                                                    id="statusSwitch{{ $album->id }}"
                                                                    onchange="this.form.submit()" {{ $album->status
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
                                                                class="albumedit btn btn-primary btn-link btn-md"
                                                                data-id="{{ $album->id }}"
                                                                data-name="{{ $album->album_name }}"
                                                                data-status="{{ $album->status }}"
                                                                data-album_image="{{ asset('storage/' . $album->album_image) }}">
                                                                <i class="bx bxs-edit bx-tada"></i>
                                                            </a>

                                                            <a href="#" id="delete-album-link"
                                                                data-album-id="{{ $album->id }}" title="delete"
                                                                class="btn btn-warning btn-link btn-md"
                                                                data-original-title="Remove">
                                                                <i class="bx bx-trash-alt"></i></a>
                                                            <form id="delete-album-form-{{ $album->id }}"
                                                                action="{{ route('album.destroy', $album->id) }}"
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


$(".albumedit").click(function () {

    let id = $(this).data("id");
    let name = $(this).data("name");
    let status = $(this).data("status");
    let album_image = $(this).data("album_image");

    // Set update action URL
    $("#albumForm").attr("action", `/dashboard/website/album/update/${id}`);
    $("input[name='_method']").remove();
    $("#albumForm").append('<input type="hidden" name="_method" value="PUT">');

    // Fill form inputs
    $("#album_name").val(name || "");
    $("#status").val(status || 0);
// console.log(status);

    // Image previews
    $("#album_image_preview").attr("src", album_image || "{{ asset('admin/assets/gallery.jpg') }}");
  // Reset dropdown - show all options first
    $('#album_id option').show();

    // Hide self album from dropdown
    $('#album_id option[value="' + id + '"]').hide();


    // Update UI
    $("#albumSubmitBtn").text("Update");
    $("#albumResetFormBtn").show();
});

    // Reset Button Click Handler
    $(document).ready(function () {
        $("#albumResetFormBtn").click(function (e) {
            e.preventDefault();

            $("#albumForm").attr("action", "{{ route('album.store') }}");
            $("input[name='_method']").remove();
            $("#album_name").val("");
            $("#album_image_input").val("");
            $("#status").val("1");
            $("#album_image_preview").attr("src", "{{ asset('admin/assets/gallery.jpg') }}");
            $("#albumSubmitBtn").text("Save");
        });
    });

</script>
<script>
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-album-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const albumId = this.getAttribute('data-album-id');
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
                        document.getElementById('delete-album-form-' + albumId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
