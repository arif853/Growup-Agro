@extends('layouts.admin')
@section('title',' Update Product')
<style>
    .clean-tabs {
        border-bottom: 1px solid #dee2e6;
    }

    .clean-tabs .nav-link {
        color: #6c757d;
        border: none !important;
        background: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        position: relative;
        transition: color 0.3s;
    }

    .clean-tabs .nav-link:hover {
        color: #0b8c41;
    }

    .clean-tabs .nav-link.active {
        color: #0b8c41 !important;
    }

    .clean-tabs .nav-link.active::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 2px;
        background-color: #0b8c41;
        border-radius: 1px;
    }

    .dropzone:hover {
        border-color: #999 !important;
    }

    .dropzone.active {
        border-color: #007bff !important;
        background-color: rgba(0, 123, 255, 0.05) !important;
    }


    .other-image-preview {
        margin-top: 15px;
    }

    .img-thumbnail {
        margin-bottom: 5px;
    }
</style>



@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round m-4">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class="bx bx-list-ul bx-tada"></i>Edit
                                Product</h4>
                        </div>
                    </div>
                    <form method="POST" id="productform" action="{{ route('ecommerce.product.update', $product->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method("PUT")
                        <div class="card-body">
                            <ul class="nav nav-tabs clean-tabs mb-4" id="productTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="product-info-tab" data-bs-toggle="tab"
                                        data-bs-target="#product-info" type="button" role="tab">Product
                                        Information</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="media-tab" data-bs-toggle="tab" data-bs-target="#media"
                                        type="button" role="tab">Media</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="description-tab" data-bs-toggle="tab"
                                        data-bs-target="#description" type="button" role="tab">Description</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="productTabContent">
                                <!-- Product Info -->
                                <div class="tab-pane fade show active  bg-white" id="product-info" role="tabpanel">
                                    <div class="row m-3">
                                        <div class="col-lg-8">
                                            <div class="mt-3 custom-border-success-1 custom-bg-success-100 rounded">
                                                <div class="pt-2 pb-23 card-body">
                                                    <div class="row g-3">
                                                        <div class="col-sm-8">
                                                            <div class="form-group">
                                                                <label class="form-label" class="form-label"
                                                                    for="product_name">Product Name<span
                                                                        class="text-danger">*</span></label>
                                                                <input type="text" class="form-control custom-input"
                                                                    required id="product_name" name="product_name"
                                                                    value="{{ old('product_name', $product->product_name) }}"
                                                                    placeholder="Product Name">
                                                                @error('category_name') <span
                                                                    class="erorr text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" class="form-label"
                                                                    for="product_code">Product ID<span
                                                                        class="text-danger">*</span></label>
                                                                <input type="text" class="form-control custom-input"
                                                                    required id="product_code" name="product_code"
                                                                    value="{{ old('product_code', $product->product_code) }}"
                                                                    placeholder="product_code Name">
                                                                @error('product_code') <span
                                                                    class="erorr text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="brand">Brand</label>
                                                                <select name="brand_id" id="brand_id"
                                                                    class="form-control custom-input">
                                                                    <option value="">--Select Brand--</option>
                                                                    @foreach ($brands as $brand)
                                                                    <option value="{{ $brand->id }}" {{ old('brand_id',
                                                                        $product->brand_id ?? '') == $brand->id ?
                                                                        'selected' : '' }}>
                                                                        {{ $brand->brand_name }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('brand_id') <span class="erorr text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <!-- Category -->
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="category_id">Category
                                                                    <span class="text-danger">*</span></label>
                                                                <select name="category_id" id="category_id" required
                                                                    class="form-control custom-input">
                                                                    <option value="">Select Category</option>
                                                                    @foreach ($categories as $category)
                                                                    <option value="{{ $category->id }}" {{
                                                                        (old('category_id', $product->category_id) ==
                                                                        $category->id) ? 'selected' : '' }}>
                                                                        {{ $category->category_name }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('category_id')
                                                                <span class="erorr text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Subcategory -->
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="sub_category_id">Sub
                                                                    Category <span class="text-danger">*</span></label>
                                                                <select name="sub_category_id" id="sub_category_id"
                                                                    required class="form-control custom-input">
                                                                    <option value="">Select Subcategory</option>
                                                                    {{-- Subcategories will be loaded by JS --}}
                                                                </select>
                                                                @error('sub_category_id')
                                                                <span class="erorr text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="sku"
                                                                    class="form-label">SKU</label>
                                                                <input type="text" class="form-control custom-input"
                                                                    value="{{ old('sku', $product->sku) }}" name="sku"
                                                                    id="sku" placeholder="SKU code">
                                                                @error('sku') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="status"
                                                                    class="form-label">Status</label>
                                                                <select class="form-control" name="status">
                                                                    <option value="1" @if ($product->status == 1)
                                                                        selected @endif>Active</option>
                                                                    <option value="0" @if ($product->status == 0)
                                                                        selected @endif>Inactive</option>
                                                                </select>

                                                                @error('status') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mt-3 custom-border-info-1 custom-bg-info-100 rounded">
                                                <div class="pt-2 pb-23 card-body">
                                                    <div class="row g-3">
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label class="form-label" for="purchase_price"
                                                                    class="form-label">Purchase
                                                                    Price</label>
                                                                <input type="number" min="0"
                                                                    class="form-control custom-input"
                                                                    value="{{ old('purchase_price', $product->purchase_price) }}"
                                                                    name="purchase_price" id="purchase_price">
                                                                @error('purchase_price') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label class="form-label" for="selling_price"
                                                                    class="form-label">Selling
                                                                    Price</label>
                                                                <input type="number" min="0"
                                                                    class="form-control custom-input"
                                                                    value="{{ old('selling_price', $product->selling_price) }}"
                                                                    name="selling_price" id="selling_price">
                                                                @error('selling_price') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label class="form-label" for="min_quantity"
                                                                    class="form-label">Min Order Qty</label>
                                                                <input type="number" min="0"
                                                                    class="form-control custom-input"
                                                                    value="{{ old('min_quantity', $product->min_quantity) }}"
                                                                    name="min_quantity" id="min_quantity">
                                                                @error('min_quantity') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label class="form-label" for="max_quantity"
                                                                    class="form-label">Max Order Qty</label>
                                                                <input type="number" min="0"
                                                                    value="{{ old('max_quantity', $product->max_quantity) }}"
                                                                    class="form-control custom-input"
                                                                    name="max_quantity" id="max_quantity">
                                                                @error('max_quantity') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label class="form-label" for="stock_quantity"
                                                                    class="form-label">Stock Quantity</label>
                                                                <input type="number" min="0"
                                                                    value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                                                    class="form-control custom-input"
                                                                    name="stock_quantity" id="stock_quantity">
                                                                @error('stock_quantity') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label class="form-label" for="unit"
                                                                    class="form-label">Unit(e.g. kg,pcs)</label>
                                                                <input type="text" class="form-control custom-input"
                                                                    value="{{ old('unit', $product->unit) }}"
                                                                    name="unit" id="unit">
                                                                @error('unit') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-4 mb-4">
                                            <button type="button" class="btn btn-secondary prev-tab">Previous</button>
                                            <button type="button" class="btn btn-primary next-tab">Next</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Media -->
                                <div class="tab-pane fade bg-white" id="media" role="tabpanel">
                                    <div class="row m-3">
                                        <div class="col-lg-12">
                                            <div class="mt-3 custom-border-info-1  ">
                                                <div class="pt-2 pb-23 card-body">
                                                    <div class="row g-3">
                                                        <div class="col-sm-6">
                                                            <label for="image" class="form-label">Product Images<span class="text-danger">*</span></label>
                                                            <div class="dropzone border rounded p-3 text-center"
                                                                id="dropzone"
                                                                style="border: 2px dashed #ccc; cursor: pointer;">
                                                                <p>Drag & drop new images here or click to select</p>
                                                                <input type="file" class="form-control d-none"
                                                                    id="images" name="image[]" multiple required>
                                                            </div>

                                                            <div class="row mt-3" id="preview">
                                                                <!-- Existing images -->
                                                                @if(isset($product) && $product->images->count() > 0)
                                                                @foreach($product->images as $image)
                                                                <div class="col-4 col-md-4 col-lg-3 mb-3 existing-image"
                                                                    data-image-id="{{ $image->id }}">
                                                                    <div class="position-relative"
                                                                        style="width: 100%; height: 200px; overflow: hidden;">
                                                                        <img src="{{ asset('storage/' . $image->image) }}"
                                                                            class="img-thumbnail"
                                                                            style=" width: 100%; height: 100%; overflow:hidden; ">
                                                                        <button type="button"
                                                                            class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 remove-existing-image"
                                                                            data-image-id="{{ $image->id }}">&times;</button>


                                                                    </div>
                                                                </div>
                                                                @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <label class="form-label">Product Video</label>
                                                            <textarea name="video_url" id="video_url" cols="10" rows="5"
                                                                class="form-control">{{ old('video_url', $product->video_url) }}</textarea>
                                                            @error('video_url')
                                                            <div class="text-danger">{{ $message }}</div>
                                                            @enderror

                                                            <!-- Iframe preview container -->
                                                            <div id="videoPreview"
                                                                style="display: none; margin-top: 10px;"></div>
                                                        </div>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-4 mb-4">
                                            <button type="button" class="btn btn-secondary prev-tab">Previous</button>
                                            <button type="button" class="btn btn-primary next-tab">Next</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Description -->
                                <div class="tab-pane fade bg-white" id="description" role="tabpanel">
                                    <div class="row m-3">
                                        <div class="col-lg-12">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label class="form-label" for="description"
                                                            class="form-label">Product
                                                            Description</label>
                                                        <textarea class="form-control summernote" name="description"
                                                            id="description"
                                                            rows="5">{{ old('description', $product->description) }}</textarea>
                                                        @error('description') <span class="text-danger">{{
                                                            $message
                                                            }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="tags"
                                                            class="form-label">Tags</label>
                                                        <input type="text" class="form-control custom-input tagsinput"
                                                            value="{{ old('tags', $product->tags) }}" name="tags"
                                                            id="tag" placeholder="Comma separated tags">
                                                        @error('tags') <span class="text-danger">{{
                                                            $message
                                                            }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label class="form-label" for="meta_description"
                                                            class="form-label">Meta
                                                            Description</label>
                                                        <input type="text" class="form-control custom-input"
                                                            value="{{ old('meta_description', $product->meta_description) }}"
                                                            name="meta_description" id="meta_description"
                                                            placeholder="Meta description for SEO">
                                                        @error('meta_description') <span class="text-danger">{{
                                                            $message
                                                            }}</span> @enderror
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="d-flex justify-content-between mt-4 mb-4">
                                            <button type="button" class="btn btn-secondary prev-tab">Previous</button>
                                            <button type="submit" class="btn btn-success"><i class="bx bx-save"></i>
                                                Save
                                                Product</button>
                                        </div>
                                    </div>


                                </div>
                            </div>

                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function () {
    const categorySelect = $('#category_id');
    const subCategorySelect = $('#sub_category_id');
    const selectedSubCategoryId = "{{ old('sub_category_id', $product->sub_category_id) }}";

    categorySelect.on('change', function () {
        const categoryId = $(this).val();
        const getSubcategoryUrl = "{{ url('dashboard/ecommerce/product/get-subcategories') }}";

        if (categoryId) {
            $.ajax({
                url: getSubcategoryUrl + '/' + categoryId,
                type: 'GET',
                success: function (data) {
                    subCategorySelect.empty().append('<option value="">Select Subcategory</option>');
                    $.each(data, function (index, subcat) {
                        const selected = (subcat.id == selectedSubCategoryId) ? 'selected' : '';
                        subCategorySelect.append('<option value="' + subcat.id + '" ' + selected + '>' + subcat.category_name + '</option>');
                    });
                }
            });
        } else {
            subCategorySelect.empty().append('<option value="">Select Subcategory</option>');
        }
    });

    // Trigger on page load if editing
    if (categorySelect.val()) {
        categorySelect.trigger('change');
    }
});
//next previous
$(document).ready(function () {
        let validator = $("#productform").validate({
            errorClass: 'erorr text-danger',
            errorElement: 'span',
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
            rules: {
                product_name: { required: true },
                product_code: { required: true },
                category_id: { required: true },
                sub_category_id: { required: true }
            }
        });

        function validateCurrentTab() {
            let currentTabId = $('.tab-content .tab-pane.active').attr('id');
            let currentFields = $('#' + currentTabId + ' :input');
            let isValid = true;
            currentFields.each(function () {
                if (!validator.element(this)) {
                    isValid = false;
                }
            });
            return isValid;
        }

        // Handle next button
        $('.next-tab').click(function () {
            if (validateCurrentTab()) {
                let nextTab = $('.nav-tabs .nav-link.active').parent().next();
                if (nextTab.length) {
                    nextTab.find('button').trigger('click');
                }
            }
        });

        // Handle prev button
        $('.prev-tab').click(function () {
            let prevTab = $('.nav-tabs .nav-link.active').parent().prev();
            if (prevTab.length) {
                prevTab.find('button').trigger('click');
            }
        });

        // 🔒 Intercept tab nav click and validate first
        $('.nav-tabs .nav-link').click(function (e) {
            // If it's already active, allow
            if ($(this).hasClass('active')) return;

            if (!validateCurrentTab()) {
                e.preventDefault(); // Block tab switch
            }
        });
    });
</script>

<script>
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('images');
    const preview = document.getElementById('preview');
    const form = document.querySelector('form');
    let currentFiles = [];

    // Trigger file input
    dropzone.addEventListener('click', () => {
        fileInput.value = '';
        fileInput.click();
    });

    // Drag & drop styling
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('active');
    });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('active'));
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('active');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            handleFiles({ target: fileInput });
        }
    });

    // File input change
    fileInput.addEventListener('change', handleFiles);

    // Remove existing image
    document.querySelectorAll('.remove-existing-image').forEach(button => {
    button.addEventListener('click', function () {
        const imageId = this.getAttribute('data-image-id');
        const container = this.closest('.existing-image');

        Swal.fire({
            title: 'Are you sure?',
            text: 'This image will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {

                fetch(`/dashboard/ecommerce/product/image/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Deleted!', data.message, 'success');
                        container.remove();
                    } else {
                        Swal.fire('Error!', data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Delete error:', error);
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                });
            }
        });
    });
});


    // Process new files
    function handleFiles(e) {
        const newFiles = Array.from(e.target.files || e.dataTransfer.files);

        const uniqueFiles = newFiles.filter(file =>
            !currentFiles.some(existing => existing.name === file.name && existing.size === file.size)
        );

        if (uniqueFiles.length === 0) return;

        currentFiles = [...currentFiles, ...uniqueFiles];

        const dataTransfer = new DataTransfer();
        currentFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;

        renderNewImages(uniqueFiles);
    }

    function renderNewImages(files) {
        files.forEach(file => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const col = document.createElement('div');
                col.className = 'col-4 col-md-4 col-lg-3 mb-3';

                const container = document.createElement('div');
                container.className = 'position-relative';
                container.style = 'width: 100%; height: 200px; overflow: hidden;';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style = 'object-fit: cover; width: 100%; height: 100%;';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 m-1';
                removeBtn.innerHTML = '&times;';
                removeBtn.addEventListener('click', () => {
                    col.remove();
                    currentFiles = currentFiles.filter(f => !(f.name === file.name && f.size === file.size));
                    const newDT = new DataTransfer();
                    currentFiles.forEach(f => newDT.items.add(f));
                    fileInput.files = newDT.files;
                });

                container.appendChild(img);
                container.appendChild(removeBtn);
                col.appendChild(container);
                preview.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }
</script>

@endpush
