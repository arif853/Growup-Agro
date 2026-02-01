@extends('layouts.admin')
@section('title','Product')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i>Product
                                List</h4>
                            <a href="{{route('ecommerce.product.create')}}" class="purchase-button ms-auto"><i
                                    class='bx bx-message-square-add bx-tada'></i> Create</a>
                        </div>
                        <div class="row table-search-box pt-3 pb-2">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select form-control custom-input " id="defaultSelect"
                                        placeholder="Brand">
                                        <option>All Brand</option>
                                        <option>Option2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select form-control custom-input " id="defaultSelect"
                                        placeholder="Category">
                                        <option>All Category</option>
                                        <option>Option2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select form-control custom-input " id="defaultSelect"
                                        placeholder="Sub Category">
                                        <option>All Sub Category</option>
                                        <option>Option2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <input type="text" class="form-control custom-input" id="sku" name="sku"
                                        placeholder="SKU">
                                </div>
                            </div>

                            <div class="col-sm-1">
                                <a class="relode-button"><i class='bx bx-revision bx-tada'></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display table table-striped table-hover basic-datatables">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Product Name</th>
                                        <th>Brand</th>
                                        <th>Category</th>
                                        <th>Sub Category</th>
                                        <th>Stock</th>
                                        <th class="text-center">Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                    <tr>
                                        <td>0{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @php
                                                $firstImage = $product->images->first();
                                                @endphp
                                                @if($firstImage)
                                                <img class="border border-1 border-black rounded me-2"
                                                    src="{{ asset('storage/' . $firstImage->image) }}" width="60px"
                                                    height="42px">
                                                @endif

                                                <a href="#" class="text-start">
                                                    <p class="expense-title-1 mb-0">{{$product->product_name}}</p>
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="#" class="text-start">
                                                <p class="expense-title-1 mb-0">{{$product->brand->brand_name ?? ''}}</p>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="#" class="text-start">
                                                <p class="expense-title-1 mb-0">
                                                    {{$product->productCategory->category_name}}</p>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="#" class="text-start">
                                                <p class="expense-title-1 mb-0">{{$product->subCategory->category_name}}
                                                </p>
                                            </a>
                                        </td>
                                        <td>{{$product->stock_quantity}}</td>
                                        <td class="text-center">
                                            @if ($product->selling_price)
                                            <button type="button"
                                                class="btn p-2 bg-white fs-10 text-black-1 custom-border-success-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#exampleModalgrid-project-description">
                                                <p class="project-semi-title-3 ">{{$product->selling_price}}<span
                                                        class="fs-10 text-black-1">BDT</span></p>
                                            </button>
                                             @endif
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('ecommerce.product.toggle-status', $product->id) }}"
                                                method="GET" class="d-inline p-0 m-0">
                                                <div class="button r" id="button-1">
                                                    <input type="checkbox" class="checkbox"
                                                        id="statusSwitch{{ $product->id }}"
                                                        onchange="this.form.submit()" {{ $product->status
                                                    == 0 ? 'checked' : '' }}>
                                                    <div class="knobs"></div>
                                                    <div class="layer"></div>
                                                </div>
                                            </form>
                                            <div class="mt-2 form-button-action align-items-center">
                                                <a href="{{ route('ecommerce.product.edit', $product->id) }}" id="#"
                                                    title="edit" class="btn btn-primary btn-link btn-md">
                                                    <i class="bx bxs-edit bx-tada"></i></a>

                                                <a href="#" id="delete-product-link"
                                                    data-product-id="{{ $product->id }}" title="delete"
                                                    class="btn btn-warning btn-link btn-md"
                                                    data-original-title="Remove">
                                                    <i class="bx bx-trash-alt"></i></a>
                                                <form id="delete-product-form-{{ $product->id }}"
                                                    action="{{ route('ecommerce.product.destroy', $product->id) }}"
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
@endsection
@push('script')
<script>
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-product-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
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
                        document.getElementById('delete-product-form-' + productId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
