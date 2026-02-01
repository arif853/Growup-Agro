<div id="edit_news_{{ $news->id }}" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog-centered modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i> Edit News</h4>
                <button type="button" class="btn-close me-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <div class="modal-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="title">Title<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control custom-input" id="title" name="title"
                                        required value="{{ old('title', $news->title) }}" placeholder="Title">
                                </div>
                            </div>
                            <!-- Category Select input -->
                            <div class="col-md-6 mb-7">
                                <div class="form-group">
                                    <label for="news_category_id" class="form-label">News Category</label>
                                    <select class="form-control" id="news_category_id" name="news_category_id">
                                        <option value="">Select a Category</option>
                                        @foreach($newsCategories as $category)
                                        <option value="{{ $category->id }}" {{ old('news_category_id',$news->
                                            news_category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('news_category_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="author">Author</label>
                                    <input type="text" class="form-control custom-input" id="author" name="author"
                                        value="{{ old('author', $news->author) }}" placeholder="Author">
                                    @error('author') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="date">Date</label>
                                    <input type="date" class="form-control custom-input" id="date" name="date"
                                        value="{{ old('date', $news->date) }}" placeholder="Date">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="tag">Tag</label><br>
                                    <input type="text" class="form-control custom-input tagsinput"
                                        value="{{ old('tags', $news->tags) }}" name="tags" id="tag"
                                        placeholder="Enter new tag">
                                    @error('tags') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @if($news->description)
                            <!-- Show Description -->
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="description">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control summernote" name="description" id="description"
                                        required>{{ old('description', $news->description) }}</textarea>
                                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @else
                            <!-- Show News URL -->
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="news_url">News URL <span class="text-danger">*</span></label>
                                    <input type="url" class="form-control" name="news_url" id="news_url"
                                        value="{{ old('news_url', $news->news_url) }}" required>
                                    @error('news_url') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @endif

                            <div class="col-sm-6 image">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="image">Image</label>
                                        <input type="file" class="form-control mb-3 edit_image" name="image"
                                            accept="image/*">
                                        @if($news->image)
                                        <img class="edit_image_preview mt-2" id="edit_image_preview"
                                            src="{{ asset('storage/' . $news->image) }}" alt="Old Image" width="96"
                                            height="72">
                                        @else
                                        <img class="edit_image_preview d-none mt-2" src="" alt="Preview Image"
                                            width="96" height="72">
                                        @endif
                                    </div>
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
