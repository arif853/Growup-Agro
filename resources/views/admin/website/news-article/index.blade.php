@extends('layouts.admin')
@section('title','News & Article')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-news bx-tada'></i>News
                                Category</h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal"
                                data-bs-target="#create-news-category-modal"><i
                                    class='bx bx-message-square-add bx-tada'></i>Add Category</a>
                        </div>
                    </div>
                    <!--create category modal-->
                    @include('admin.website.news-article.news-category.create-news-category-modal')
                    <!--create news modal-->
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
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($newsCategory as $category)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{$loop->iteration}}</td>
                                                    <td>{{$category->name}}</td>
                                                    <td>
                                                        @if($category->status)
                                                        <a href="{{ route('news-category.toggle-status', $category->id) }}"
                                                            class="badge badge-success">Active</a>
                                                        @else
                                                        <a href="{{ route('news-category.toggle-status', $category->id) }}"
                                                            class="badge badge-danger">Inactive</a>
                                                        @endif
                                                    <td>
                                                        <div class="form-button-action">
                                                            <a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#edit_news_category_{{ $category->id }}"
                                                                title="edit" class="btn btn-link btn-success btn-lg">
                                                                <i class='bx bxs-edit '></i>
                                                            </a>
                                                            <a href="#" id="delete-news-link"
                                                                data-news-id="{{ $category->id }}" title="delete"
                                                                class="btn btn-link btn-danger btn-lg"
                                                                data-original-title="Remove">
                                                                <i class='bx bx-trash-alt'></i> </a>
                                                            <form id="delete-news-form-{{ $category->id }}"
                                                                action="{{ route('news-category.destroy', $category->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        </div>

                                                    </td>
                                                </tr>
                                                @include('admin.website.news-article.news-category.edit-news-category-modal')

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
            <div class="col-md-8">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-news bx-tada'></i>News</h4>
                            <a href="#" class="purchase-button ms-auto" data-bs-toggle="modal"
                                data-bs-target="#create-news-article-modal"><i
                                    class='bx bx-message-square-add bx-tada'></i>Add News</a>
                        </div>
                    </div>
                    <!--create ngo activities modal-->
                    @include('admin.website.news-article.create-news-article-modal')
                    <!--create news modal-->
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
                                                    <th>News</th>
                                                    <th>Image</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($allNews as $news)
                                                <tr role="row" class="odd">
                                                    <td class="sorting_1">0{{$loop->iteration}}</td>

                                                    <td><a href="{{$news->news_url}}">{{$news->title}}</a><br>
                                                        {{ $news->newsCategory->name ??'' }}
                                                        <span>{{$news->date}}</span>
                                                        {{-- <div> {!! Str::limit($news->description, 500, '...') !!}</div> --}}
                                                    </td>
                                                    <td>
                                                        @if($news->image)
                                                        <img src="{{ asset('storage/' . $news->image) }}" width="96px"
                                                            height="72px" alt="image">
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @if($news->status)
                                                        <a href="{{ route('news.toggle-status', $news->id) }}"
                                                            class="badge badge-success">Active</a>
                                                        @else
                                                        <a href="{{ route('news.toggle-status', $news->id) }}"
                                                            class="badge badge-danger">Inactive</a>
                                                        @endif
                                                    <td>
                                                        <div class="form-button-action">
                                                            <a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#edit_news_{{ $news->id }}" title="edit"
                                                                class="btn btn-link btn-success btn-lg">
                                                                <i class='bx bxs-edit '></i>
                                                            </a>
                                                            <a href="#" id="delete-news-link"
                                                                data-news-id="{{ $news->id }}" title="delete"
                                                                class="btn btn-link btn-danger btn-lg"
                                                                data-original-title="Remove">
                                                                <i class='bx bx-trash-alt'></i> </a>
                                                            <form id="delete-news-form-{{ $news->id }}"
                                                                action="{{ route('news.destroy', $news->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        </div>

                                                    </td>
                                                </tr>
                                                @include('admin.website.news-article.edit-news-article-modal')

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
    // Use event delegation to handle click events for all delete buttons
    document.addEventListener('DOMContentLoaded', function() {
        const deleteLinks = document.querySelectorAll('[id^="delete-news-link"]');

        deleteLinks.forEach(function(deleteLink) {
            deleteLink.addEventListener('click', function(e) {
                e.preventDefault();
                const newsId = this.getAttribute('data-news-id');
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
                        document.getElementById('delete-news-form-' + newsId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
