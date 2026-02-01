@extends('layouts.admin')
@section('title','Product Brand')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-round">
                     <div class="card-header project-details-card-header text-center">
                        <h4 class="project-details-card-header-title"><i class='bx bx-cube-alt bx-tada'></i>Brand
                        </h4>
                    </div>
                    <div class="card-body">
                        <form id="brandForm"
                            action="{{ isset($brand) ? route('ecommerce.product.brand.update', $brand->id) : route('ecommerce.product.brand.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if(isset($brand))
                            @method("PUT")
                            @endif
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="brand_name">Brand Name<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control custom-input" name="brand_name" required
                                                id="brand_name" value="{{ $brand->brand_name ?? '' }}"
                                                placeholder="Brand Name">
                                            @error('brand_name') <span class="text-danger">{{ $message
                                                }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="brand_id">Brand ID<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control custom-input" required
                                                name="brand_id" id="brand_id"
                                                value="{{ $brand->brand_id ?? '' }}" placeholder="Brand ID">
                                            @error('brand_id') <span class="text-danger">{{ $message
                                                }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="image">Image</label>
                                            <input type="file" class="form-control custom-input mb-3" id="image_input"
                                                name="image" onchange="previewImage(this, '#image_preview')">

                                            <img class="border" id="image_preview"
                                                src="{{ isset($brand) && $brand->image ? asset('storage/' . $brand->image) : asset('admin/assets/gallery.jpg') }}"
                                                width="90px" height="90px" alt="image">

                                            @error('image') <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select class="form-select" name="status" id="status">
                                                <option value="1" {{ (isset($brand) ? $brand->status == 1 : true)
                                                    ?
                                                    'selected' : '' }}>Active</option>
                                                <option value="0" {{ (isset($brand) && $brand->status == 0) ?
                                                    'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>


                                </div>
                            </div>
                            <div class="card-footer p-0">
                                <div class="hstack gap-2 justify-content-center p-3">
                                    <button type="button" class="w-25 cancel-button-1 p-1" id="brandResetFormBtn"
                                        data-bs-dismiss="modal">
                                        <i class='bx bx-refresh fs-23'></i>
                                    </button>

                                    <button type="submit" id="brandSubmitBtn" class="w-75 submit-button-1">
                                        <i class="bx bx-upload bx-flashing"></i>{{ isset($brand) ? 'Update' : 'Save'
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
                        <div class="text-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-cube-alt bx-tada'></i>Brand list</h4>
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
                                                    <th>Brand Name</th>
                                                    <th class="text-center">Image</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($brands as $brand)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{ $loop->iteration }}</td>
                                                    <td>
                                                        <p class="expense-title-1 mb-0">
                                                            {{$brand->brand_name}}</p>
                                                        <p class="fs-12 m-0 p-0 mt-1 fw-300 client-details-title-2">
                                                            <b>Project ID:</b> <span
                                                                class="text-dark">({{$brand->brand_id}})</span>
                                                        </p>
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($brand->image)
                                                      <img class="border border-1 border-black rounded"
                                                            src="{{ asset('storage/' . $brand->image) }}"
                                                            width="120px" height="85px">
                                                        @endif
                                                    </td>

                                                     <td class="text-center">

                                                        <form
                                                            action="{{ route('ecommerce.product.brand.toggle-status', $brand->id) }}"
                                                            method="GET" class="d-inline p-0 m-0">
                                                            <div class="button r" id="button-1">
                                                                <input type="checkbox" class="checkbox"
                                                                    id="statusSwitch{{ $brand->id }}"
                                                                    onchange="this.form.submit()" {{
                                                                    $brand->status == 0 ? 'checked' : '' }}>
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
                                                                class="brandedit btn btn-primary btn-link btn-md"
                                                                data-id="{{ $brand->id }}"
                                                                data-name="{{ $brand->brand_name }}"
                                                                data-code="{{ $brand->brand_id }}"
                                                                data-status="{{ $brand->status }}"
                                                                data-image="{{ asset('storage/' . $brand->image) }}">
                                                                <i class="bx bxs-edit bx-tada"></i>
                                                            </a>

                                                            <a href="#" id="delete-brand-link"
                                                                data-brand-id="{{ $brand->id }}"
                                                                title="delete" class="btn btn-warning btn-link btn-md"
                                                                data-original-title="Remove">
                                                                <i class="bx bx-trash-alt"></i></a>
                                                                <form
                                                                    id="delete-brand-form-{{ $brand->id }}"
                                                                    action="{{ route('ecommerce.product.brand.destroy', $brand->id) }}"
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


$(".brandedit").click(function () {

    let id = $(this).data("id");
    let name = $(this).data("name");
    let code = $(this).data("code");
    let status = $(this).data("status");
    let image = $(this).data("image");

    // Set update action URL
    $("#brandForm").attr("action", `/dashboard/ecommerce/product/brand/update/${id}`);
    $("input[name='_method']").remove();
    $("#brandForm").append('<input type="hidden" name="_method" value="PUT">');

    // Fill form inputs
    $("#brand_name").val(name || "");
    $("#brand_id").val(code || "");
    $("#status").val(status || 0);
// console.log(status);

    // Image previews
    $("#image_preview").attr("src", image || "{{ asset('admin/assets/gallery.jpg') }}");

    // Update UI
    $("#brandSubmitBtn").text("Update");
    $("#brandResetFormBtn").show();
});

    // Reset Button Click Handler
    $(document).ready(function () {
        $("#brandResetFormBtn").click(function (e) {
            e.preventDefault();

            $("#brandForm").attr("action", "{{ route('ecommerce.product.brand.store') }}");
            $("input[name='_method']").remove();
            $("#brand_name").val("");
            $("#brand_id").val("");
            $("#image_input").val("");
            $("#status").val("1");
            $("#image_preview").attr("src", "{{ asset('admin/assets/gallery.jpg') }}");
            $("#brandSubmitBtn").text("Save");
        });
    });

</script>
<script>
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-brand-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const brandId = this.getAttribute('data-brand-id');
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
                        document.getElementById('delete-brand-form-' + brandId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
