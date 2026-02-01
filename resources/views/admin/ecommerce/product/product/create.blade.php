@extends('layouts.admin')
@section('title',' Add Product')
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
                            <h4 class="project-details-card-header-title"><i class="bx bx-list-ul bx-tada"></i>Create
                                Product</h4>
                        </div>
                    </div>
                    <form method="POST" id="productform" action="{{ route('ecommerce.product.store') }}"
                        enctype="multipart/form-data">
                        @csrf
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
                                                                    required value="{{ old('product_name') }}"
                                                                    id="product_name" name="product_name"
                                                                    placeholder="Product Name">
                                                                @error('product_name') <span
                                                                    class="error text-danger">{{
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
                                                                    value="{{ old('product_code') }}" id="product_code"
                                                                    required name="product_code"
                                                                    placeholder="Product ID">
                                                                @error('product_code') <span
                                                                    class=" error text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="brand"
                                                                    class="form-label">Brand</label>
                                                                <select name="brand_id" id="brand_id"
                                                                    class="form-control custom-input">
                                                                    <option value="">--Select Brand--</option>
                                                                    @foreach ($brands as $brand)
                                                                    <option value="{{ $brand->id }}" {{
                                                                        old('brand_id')==$brand->id ? 'selected' : ''
                                                                        }}>
                                                                        {{ $brand->brand_name }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('category_name') <span
                                                                    class=" error text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="category_id">Category<span
                                                                        class="text-danger">*</span></label>
                                                                <select name="category_id" id="category_id" required
                                                                    class="form-control custom-input">
                                                                    <option value="">Select Category</option>
                                                                    @foreach ($categories as $category)
                                                                    <option value="{{ $category->id }}" {{
                                                                        old('category_id')==$category->id ? 'selected' :
                                                                        '' }}>
                                                                        {{ $category->category_name }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('category_id')
                                                                <span class=" error text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="sub_category_id">Sub
                                                                    Category<span class="text-danger">*</span></label>
                                                                <select name="sub_category_id" id="sub_category_id"
                                                                    required class="form-control custom-input">
                                                                    <option value="">Select Subcategory</option>
                                                                </select>
                                                                @error('sub_category_id')
                                                                <span class="error text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>


                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="sku"
                                                                    class="form-label">SKU</label>
                                                                <input type="text" class="form-control custom-input"
                                                                    value="{{ old('sku') }}" name="sku" id="sku"
                                                                    placeholder="SKU code">
                                                                @error('sku') <span class="text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="status"
                                                                    class="form-label">Status</label>
                                                                <select name="status" id="status"
                                                                    class="form-control custom-input">
                                                                    <option value="1" {{ old('status')=="1" ? 'selected'
                                                                        : '' }}>Active</option>
                                                                    <option value="0" {{ old('status')=="0" ? 'selected'
                                                                        : '' }}>Inactive</option>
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
                                                                    value="{{ old('purchase_price') }}"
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
                                                                    value="{{ old('selling_price') }}"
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
                                                                    value="{{ old('min_quantity') }}"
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
                                                                    value="{{ old('max_quantity') }}"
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
                                                                    value="{{ old('stock_quantity') }}"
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
                                                                    value="{{ old('unit') }}" name="unit" id="unit">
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
                                                        <div class="col-sm-8">
                                                            <label for="image" class="form-label">Product Images<span
                                                                    class="text-danger">*</span></label>
                                                            <div class="dropzone border  rounded p-3 text-center"
                                                                id="dropzone"
                                                                style="border: 2px dashed #ccc; cursor: pointer;">
                                                                <p>Drag & drop images here or click to select</p>
                                                                <input type="file"
                                                                    class="form-control custom-input other-image-input d-none"
                                                                    id="images" name="image[]" multiple required>
                                                                @error('image') <span class="error text-danger">{{
                                                                    $message
                                                                    }}</span> @enderror
                                                            </div>
                                                            <div class="row mt-3" id="preview"></div>
                                                            <div id="image-error" class="error text-danger"></div>


                                                        </div>
                                                        <div class="col-sm-4">
                                                            <label class="form-label">Product Video (YouTube
                                                                URL)</label>
                                                            <textarea name="video_url" id="video_url" cols="10" rows="3"
                                                                class="form-control"></textarea>
                                                            @error('video_url')
                                                            <div class="text-danger">{{ $message }}</div>
                                                            @enderror

                                                            <!-- YouTube Video preview -->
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
                                                            rows="5">{{ old('description') }}</textarea>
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
                                                            value="{{ old('tags') }}" name="tags" id="tag"
                                                            placeholder="Comma separated tags">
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
                                                            value="{{ old('meta_description') }}"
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
        $('#category_id').on('change', function () {
            const categoryId = $(this).val();
            const getSubcategoryUrl = "{{ url('dashboard/ecommerce/product/get-subcategories') }}";
            if (categoryId) {
                $.ajax({
                   url: getSubcategoryUrl + '/' + categoryId,
                    type: 'GET',
                    success: function (data) {
                        let subCatSelect = $('#sub_category_id');
                        subCatSelect.empty();
                        subCatSelect.append('<option value="">Select Subcategory</option>');
                        $.each(data, function (index, subcat) {
                            subCatSelect.append('<option value="' + subcat.id + '">' + subcat.category_name + '</option>');
                        });
                    }
                });
            } else {
                $('#sub_category_id').empty().append('<option value="">Select Subcategory</option>');
            }
        });
        // Auto-trigger on page load if old category selected
        @if(old('category_id'))
            $('#category_id').trigger('change');
        @endif
    });
    //next previous
     $(document).ready(function () {
        // Initialize validation
        let validator = $("#productform").validate({
            errorClass: 'error text-danger',
            errorElement: 'span',
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
            // Add validation rules explicitly if needed
            rules: {
                product_name: { required: true },
                product_code: { required: true },
                category_id: { required: true },
                sub_category_id: { required: true },
                'image[]': {
            required: true,
            extension: "jpg|jpeg|png|gif|webp"
        }
    },
    messages: {
        'image[]': {
            required: "Please upload at least one product image.",
            extension: "Allowed image types: jpg, jpeg, png, gif, webp"
        }

            }
        });

        // Prevent tab switch on validation fail
        $('.next-tab').click(function () {
            let currentTabId = $('.tab-content .tab-pane.active').attr('id');
            let currentFields = $('#' + currentTabId + ' :input');

            // Validate only current tab inputs
            let isValid = true;
            currentFields.each(function () {
                if (!validator.element(this)) {
                    isValid = false;
                }
            });

            if (isValid) {
                let nextTab = $('.nav-tabs .nav-link.active').parent().next();
                if (nextTab.length) {
                    nextTab.find('button').trigger('click');
                }
            }
        });

        $('.prev-tab').click(function () {
            let prevTab = $('.nav-tabs .nav-link.active').parent().prev();
            if (prevTab.length) {
                prevTab.find('button').trigger('click');
            }
        });
$('#productform').on('submit', function (e) {
    if (!validator.form()) {
        e.preventDefault(); // Stop form if invalid
    }
});

    });
</script>
<script>
    //dropzone
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('images');
    const preview = document.getElementById('preview');
    let currentFiles = []; // Track currently displayed files

    // Handle click on dropzone to trigger file input
    dropzone.addEventListener('click', () => {
        fileInput.value = ''; // Reset input to allow selecting same files again
        fileInput.click();
    });

    // Handle file selection via input
    fileInput.addEventListener('change', handleFiles);

    // Drag and drop events
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('active');
    });

    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('active');
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('active');

        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            handleFiles({ target: fileInput });
        }
    });

    function handleFiles(e) {
        const newFiles = Array.from(e.target.files || e.dataTransfer.files);

        // Filter out duplicates by name and size
        const uniqueNewFiles = newFiles.filter(newFile =>
            !currentFiles.some(existingFile =>
                existingFile.name === newFile.name &&
                existingFile.size === newFile.size
            )
        );

        if (uniqueNewFiles.length === 0) {
            return; // No new files to add
        }

        // Add new files to currentFiles array
        currentFiles = [...currentFiles, ...uniqueNewFiles];

        // Process only the new files
        processFiles(uniqueNewFiles);

        // Update the input files (in case some were filtered out)
        const dataTransfer = new DataTransfer();
        currentFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }

    function processFiles(files) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];

            if (!file.type.match('image.*')) continue; // Skip non-image files

            const reader = new FileReader();

            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-4 col-md-4 col-lg-3 mb-3'; // Responsive columns

                const previewContainer = document.createElement('div');
                previewContainer.className = 'position-relative';
                previewContainer.style.width = '100%';
                previewContainer.style.height = '200px';
                previewContainer.style.overflow = 'hidden';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.objectFit = 'cover';
                img.style.width = '100%';
                img.style.height = '100%';

                // Add remove button
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 m-1';
                removeBtn.innerHTML = '&times;';
                removeBtn.onclick = function() {
                    // Remove from DOM
                    col.remove();
                    // Remove from currentFiles array
                    currentFiles = currentFiles.filter(f =>
                        !(f.name === file.name && f.size === file.size)
                    );
                    // Update the input files
                    const dataTransfer = new DataTransfer();
                    currentFiles.forEach(f => dataTransfer.items.add(f));
                    fileInput.files = dataTransfer.files;
                };

                previewContainer.appendChild(img);
                previewContainer.appendChild(removeBtn);
                col.appendChild(previewContainer);
                preview.appendChild(col);
            };

            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
