@extends('layouts.investor')
@section('title','Property List')
@section('content')
<style>
/*---------- Property Portfolio Card ---------- */
.box-portfolio {
    position: relative;
    z-index: 0;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}

.box-portfolio .content .sub {
	color: #aecc00 !important;
	font-size: 16px;
	margin-bottom: 0;
	letter-spacing: 1.4px;
}

.text-upper {
    text-transform: uppercase;
}

.box-portfolio .image {
    border-radius: 15px;
    height: 310px;
    overflow: hidden;
}

.box-portfolio .image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Overlay (hidden by default) */
.box-portfolio::after {
    border-radius: 15px;
    content: "";
    position: absolute;
    width: 100%;
    height: 100%; /* full image overlay */
    top: 0;
    left: 0;
    background: linear-gradient(to top, rgba(13, 21, 15, 0.7), transparent);
    z-index: 1;
    transition: all 0.3s ease;
    opacity: 0; /* hidden by default */
}

/* Show overlay on hover */
.box-portfolio:hover::after {
    opacity: 1;
}

/* Content text */
.box-portfolio .content {
    bottom: -50px; /* hidden below initially */
    left: 0;
    right: 0;
    position: absolute;
    transition: all 0.3s ease;
    z-index: 2;
    text-align: center;
}

.box-portfolio .content .sub {
    color: var(--Primary);
    font-size: 16px;
    margin-bottom: 0;
    letter-spacing: 1.4px;
}

.box-portfolio .content .title {
    color: #fff !important;
    margin-bottom: 40px;
    padding-bottom: 15px;
    display: block;
    font-size: 20px;
    font-weight: 500;
}

/* Move text up on hover */
.box-portfolio:hover .content {
    bottom: 35px;
}

</style>

<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i> Property List</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Property Grid -->
        <div class="row mt-3">
            @foreach ($propertypackages as $propertypackage)
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="box-portfolio">
                        <div class="image">
                            <img src="{{ asset('storage/' . $propertypackage->image) }}"
                                 data-src="{{ asset('storage/' . $propertypackage->image) }}"
                                 alt=""
                                 class="lazyload transition" style="height: 100%; width: 100%; object-fit: cover;">
                        </div>
                        <div class="content">
                            <p class="sub font-farmhouse text-upper">
                                {{$propertypackage->property->property_name}}
                            </p>
                            <a href="{{ route('investor.properties-details', $propertypackage->slug) }}"
                               class="title fs-23 font-worksans fw-6 hover-text-secondary">
                                {{$propertypackage->package_name}}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
