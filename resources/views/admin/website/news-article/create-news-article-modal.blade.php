<div id="create-news-article-modal" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="card modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title">
                    <i class="bx bx-user-pin bx-tada bx-flip-horizontal"></i> Create News & Article
                </h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">

                            <!-- Title -->
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" name="title" id="title"
                                           required placeholder="Title">
                                </div>
                            </div>

                            <!-- Category Select input -->
                            <div class="col-md-6 mb-7">
                                <div class="form-group">
                                    <label for="news_category_id" class="form-label">News Category</label>
                                    <select class="form-control" id="news_category_id" name="news_category_id" >
                                        <option value="">Select a Category</option>
                                        @foreach($newsCategories as $newsCategory)
                                            @if($newsCategory && $newsCategory->name)
                                                <option value="{{ $newsCategory->id }}" @selected(old('news_category_id') == $newsCategory->id)>
                                                    {{ $newsCategory->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('news_category_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="author">Author</label>
                                    <input type="text" class="form-control custom-input" id="author" name="author"
                                        placeholder="Author">
                                    @error('author') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="date">Date</label>
                                    <input type="date" class="form-control custom-input" id="date" name="date"
                                        placeholder="Date">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="tag">Tag</label><br>
                                    <input type="text" class="form-control custom-input tagsinput" name="tags" id="tag"
                                        placeholder="Enter new tag">
                                    @error('tags') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <!-- Toggle Option -->
                            <div class="col-sm-12 mb-3">
                                <label class="form-label">Choose Content Type<span class="text-danger">*</span></label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="content_type" id="desc_option" value="description" checked>
                                    <label class="form-check-label" for="desc_option">Write Description</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="content_type" id="url_option" value="url">
                                    <label class="form-check-label" for="url_option">Paste News URL</label>
                                </div>
                            </div>

                            <!-- Description Area -->
                            <div class="col-sm-12 content-type-toggle" id="description_section">
                                <div class="form-group">
                                    <label for="description">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control summernote" name="description" id="description" placeholder="Write Here"></textarea>
                                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- URL Area -->
                            <div class="col-sm-12 content-type-toggle d-none" id="url_section">
                                <div class="form-group">
                                    <label for="news_url">News URL <span class="text-danger">*</span></label>
                                    <input type="url" class="form-control" name="news_url" id="news_url" placeholder="https://example.com">
                                    @error('news_url') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Author, Category, Tag, Date, Image (unchanged) -->
                            <!-- ... keep your other form fields as-is ... -->

                            <div class="col-sm-12 image">
                                <div class="form-group">
                                    <label for="image">Image <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control mb-3" id="image" name="image" required>
                                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                                    <br>
                                    <img class="border" id="image_preview"
                                         src="{{ asset('admin/assets/gallery.jpg') }}" width="96px" height="72px"
                                         alt="image">
                                </div>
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
                            <i class='bx bx-upload bx-flashing'></i> Save
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const descOption = document.getElementById('desc_option');
        const urlOption = document.getElementById('url_option');
        const descriptionSection = document.getElementById('description_section');
        const urlSection = document.getElementById('url_section');
        const description = document.getElementById('description');
        const newsUrl = document.getElementById('news_url');

        function toggleContentType() {
            if (descOption.checked) {
                descriptionSection.classList.remove('d-none');
                urlSection.classList.add('d-none');
                description.required = true;
                newsUrl.required = false;
                newsUrl.value = "";
            } else {
                urlSection.classList.remove('d-none');
                descriptionSection.classList.add('d-none');
                newsUrl.required = true;
                description.required = false;
                description.value = "";
            }
        }

        descOption.addEventListener('change', toggleContentType);
        urlOption.addEventListener('change', toggleContentType);

        toggleContentType(); // initialize on load
    });
</script>
@endpush
