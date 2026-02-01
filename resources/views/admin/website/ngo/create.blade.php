@extends('layouts.admin')
@section('title','Ngo')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class="bx bx-edit bx-tada"></i>News / Event information</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row g-2">
                                <div class="col-sm-8">
                                    <div class="form-group">
                                        <label for="title">Title</label>
                                        <input type="text" class="form-control custom-input" id="title"
                                            name="product_name" placeholder="title">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-select">
                                            <option value="1">show</option>
                                            <option value="0">hide</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="form-label" for="publish_date">Publish date</label>
                                        <input type="date"  class="form-control custom-input"
                                            id="publish_date" name="publish_date">
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="form-label" for="description">News / Event information</label>
                                        <textarea type="text" class="form-control summernote" id="description"
                                            placeholder="Write Here"></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="image">Image</label>
                                        <input type="file" class="form-control custom-input" name="image" id="image">
                                    </div>
                                </div>

                            </div>
                            <div class="">
                                <a href="#" class="submit-button-1"><i class='bx bx-upload bx-flashing' ></i> Update</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
