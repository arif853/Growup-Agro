@extends('layouts.admin')
@section('title','Product Category')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-cube-alt bx-tada'></i>Create
                                Category</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="categoryForm"
                            action="{{ isset($category) ? route('ecommerce.product.category.update', $category->id) : route('ecommerce.product.category.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if(isset($category))
                            @method("PUT")
                            @endif
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="category_name">Category Name<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control custom-input" name="category_name" required
                                                id="category_name" value="{{ $category->category_name ?? '' }}"
                                                placeholder="Category Name">
                                            @error('category_name') <span class="text-danger">{{ $message
                                                }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="product_category_id">Category ID<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control custom-input" required
                                                name="product_category_id" id="product_category_id"
                                                value="{{ $category->product_category_id ?? '' }}"
                                                placeholder="Category ID">
                                            @error('product_category_id') <span class="text-danger">{{ $message
                                                }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Parent Category</label>
                                            <select class="form-select" name="category_id" id="category_id">
                                                <option value="">--Select--</option>
                                                @foreach ($allCategories as $parentCategory)
                                                <option value="{{ $parentCategory->id }}">
                                                    {{ $parentCategory->category_name }}
                                                </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="icon">Icon</label>
                                            <input type="file" class="form-control custom-input mb-3" id="icon_input"
                                                name="icon" onchange="previewImage(this, '#icon_preview')">

                                            <img class="border" id="icon_preview"
                                                src="{{ isset($category) && $category->icon ? asset('storage/' . $category->icon) : asset('admin/assets/gallery.jpg') }}"
                                                width="90px" height="90px" alt="icon">

                                            @error('icon') <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select class="form-select" name="status" id="status">
                                                <option value="1" {{ (isset($category) ? $category->status == 1 : true)
                                                    ?
                                                    'selected' : '' }}>Active</option>
                                                <option value="0" {{ (isset($category) && $category->status == 0) ?
                                                    'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>


                                </div>
                            </div>
                            <div class="card-footer p-0">
                                <div class="hstack gap-2 justify-content-center p-3">
                                    <button type="button" class="w-25 cancel-button-1 p-1" id="categoryResetFormBtn"
                                        data-bs-dismiss="modal">
                                        <i class='bx bx-refresh fs-23'></i>
                                    </button>

                                    <button type="submit" id="categorySubmitBtn" class="w-75 submit-button-1">
                                        <i class="bx bx-upload bx-flashing"></i>{{ isset($category) ? 'Update' : 'Save'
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
                            <h4 class="project-details-card-header-title"><i class='bx bx-category bx-tada'></i>Category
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
                                                    <th>Category Name</th>
                                                    <th>Parent Category</th>
                                                    <th class="text-center">Icon</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($categories as $category)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{ $loop->iteration }}</td>
                                                    <td>
                                                        <p class="expense-title-1 mb-0">
                                                            {{$category->category_name}}</p>
                                                        <p class="fs-12 m-0 p-0 mt-1 fw-300 client-details-title-2">
                                                            <b>Project ID:</b> <span
                                                                class="text-dark">({{$category->product_category_id}})</span>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <a href="#" class="text-start">
                                                            <p
                                                                class="expense-title-1 mb-0 {{ is_null($category->parent?->category_name) ? 'text-danger' : '' }}">
                                                                {{ $category->parent->category_name ?? 'Parent Category'
                                                                }}
                                                            </p>
                                                        </a>

                                                    </td>
                                                    <td class="text-center">
                                                        @if ($category->icon)
                                                        <img class="border border-1 border-black rounded"
                                                            src="{{ asset('storage/' . $category->icon) }}"
                                                            width="120px" height="85px">
                                                        @endif
                                                    </td>

                                                    <td class="text-center">

                                                        <form
                                                            action="{{ route('ecommerce.product.category.toggle-status', $category->id) }}"
                                                            method="GET" class="d-inline p-0 m-0">
                                                            <div class="button r" id="button-1">
                                                                <input type="checkbox" class="checkbox"
                                                                    id="statusSwitch{{ $category->id }}"
                                                                    onchange="this.form.submit()" {{ $category->status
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
                                                                class="categoryedit btn btn-primary btn-link btn-md"
                                                                data-id="{{ $category->id }}"
                                                                data-name="{{ $category->category_name }}"
                                                                data-code="{{ $category->product_category_id }}"
                                                                data-status="{{ $category->status }}"
                                                                data-icon="{{ asset('storage/' . $category->icon) }}"
                                                                data-parent_id="{{ $category->category_id }}"
                                                                data-children_count="{{ $category->children_count }}">
                                                                <i class="bx bxs-edit bx-tada"></i>
                                                            </a>

                                                            <a href="#" id="delete-category-link"
                                                                data-category-id="{{ $category->id }}" title="delete"
                                                                class="btn btn-warning btn-link btn-md"
                                                                data-original-title="Remove">
                                                                <i class="bx bx-trash-alt"></i></a>
                                                            <form id="delete-category-form-{{ $category->id }}"
                                                                action="{{ route('ecommerce.product.category.destroy', $category->id) }}"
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


$(".categoryedit").click(function () {

    let id = $(this).data("id");
    let name = $(this).data("name");
    let code = $(this).data("code");
    let status = $(this).data("status");
    let icon = $(this).data("icon");
    let parent_id = $(this).data("parent_id");
  let children_count = $(this).data("children_count");

    // Set update action URL
    $("#categoryForm").attr("action", `/dashboard/ecommerce/product/category/update/${id}`);
    $("input[name='_method']").remove();
    $("#categoryForm").append('<input type="hidden" name="_method" value="PUT">');

    // Fill form inputs
    $("#category_name").val(name || "");
    $("#product_category_id").val(code || "");
    $("#status").val(status || 0);
    $("#category_id").val(parent_id || "");
// console.log(status);

    // Image previews
    $("#icon_preview").attr("src", icon || "{{ asset('admin/assets/gallery.jpg') }}");
  // Reset dropdown - show all options first
    $('#category_id option').show();

    // Hide self category from dropdown
    $('#category_id option[value="' + id + '"]').hide();

    // Logic based on children_count and parent_id
    if (children_count > 0) {
        // If category has children, disable dropdown (can't change parent)
        $('#category_id').val(parent_id).prop('disabled', true);
    } else if (parent_id) {
        // If category has parent, only top-level categories are in dropdown, so just enable and set value
        $('#category_id').val(parent_id).prop('disabled', false);
    } else {
        // No parent and no children - show all top-level except self
        $('#category_id').prop('disabled', false);
        $('#category_id').val('');
    }

    // Update UI
    $("#categorySubmitBtn").text("Update");
    $("#categoryResetFormBtn").show();
});

    // Reset Button Click Handler
    $(document).ready(function () {
        $("#categoryResetFormBtn").click(function (e) {
            e.preventDefault();

            $("#categoryForm").attr("action", "{{ route('ecommerce.product.category.store') }}");
            $("input[name='_method']").remove();
            $("#category_name").val("");
            $("#product_category_id").val("");
            $('#category_id option').show();
            $("#category_id").prop('disabled', false).val("");
            $("#icon_input").val("");
            $("#status").val("1");
            $("#icon_preview").attr("src", "{{ asset('admin/assets/gallery.jpg') }}");
            $("#categorySubmitBtn").text("Save");
        });
    });

</script>
<script>
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-category-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const categoryId = this.getAttribute('data-category-id');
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
                        document.getElementById('delete-category-form-' + categoryId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
