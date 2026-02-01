@extends('layouts.admin')
@section('title','Website Setting')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title"><i class='bx bx-carousel bx-tada'></i> Setting
                            </h4>
                        </div>
                    </div>
                    <div class="card-body">
                      <!-- Form starts here -->
                <form action="{{ route('setting.update', $setting->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")
                    <div class="row p-5">
                            <div class="row">
                                <div class="col-md-6 mb-5">
                                    <label class="form-label" for="company_name">Company Name</label>
                                    <input type="text" class="form-control" name="company_name"
                                        value="{{ old('company_name', $setting->company_name) }}"
                                        placeholder="Enter Company Name" />
                                    @error('company_name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6 mb-5">
                                    <label class="form-label" for="website">Website Url</label>
                                    <input type="url" class="form-control" name="website"
                                        value="{{ old('website', $setting->website) }}" placeholder="Enter Website Url" />
                                        @error('website') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-8 mb-5">
                                    <label class="form-label" for="address">Address</label>
                                    <input type="TEXT" class="form-control" name="address"
                                    value="{{ old('address', $setting->address) }}" placeholder="Enter Address" />
                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4 mb-5">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control" name="email"
                                        value="{{ old('email', $setting->email) }}" placeholder="Enter Email Address" />
                                </div>
                                <div class="col-md-4 mb-5">
                                    <label class="form-label" for="contact_no">Phone</label>
                                    <input type="text" class="form-control" name="contact_no"
                                        value="{{ old('contact_no', $setting->contact_no) }}" placeholder="Enter Phone Number" />
                                    @error('contact_no') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                          
                                <div class="col-md-4 mb-5">
                                    <label class="form-label" for="facebook">Facebook</label>
                                    <input type="url" class="form-control" name="facebook"
                                        value="{{ old('facebook', $setting->facebook) }}" placeholder="Enter Facebook Url" />
                                        @error('facebook') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4 mb-5">
                                    <label class="form-label" for="twitter">Twitter</label>
                                    <input type="url" class="form-control" name="twitter"
                                        value="{{ old('twitter', $setting->twitter) }}" placeholder="Enter Twitter Url" />
                                        @error('twitter') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4 mb-5">
                                    <label class="form-label" for="instagram">Instagram</label>
                                    <input type="url" class="form-control" name="instagram"
                                        value="{{ old('instagram', $setting->instagram) }}" placeholder="Enter Instagram Url" />
                                        @error('instagram') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4 mb-5">
                                    <label class="form-label" for="youtube">Youtube</label>
                                    <input type="url" class="form-control" name="youtube"
                                        value="{{ old('youtube', $setting->youtube) }}" placeholder="Enter Youtube Url" />
                                        @error('youtube') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4 mb-5">
                                    <label class="form-label" for="linkedin">LinkedIn</label>
                                    <input type="url" class="form-control" name="linkedin"
                                        value="{{ old('linkedin', $setting->linkedin) }}" placeholder="Enter LinkedIn Url" />
                                        @error('linkedin') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-8 mb-5">
                                    <label class="form-label" for="slogan">Slogan</label>
                                    <input type="text" class="form-control" name="slogan"
                                        value="{{ old('slogan', $setting->slogan) }}" placeholder="Enter Slogan" />
                                        @error('slogan') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-12 mb-5">
                                    <label for="company_bank_info">Company Bank Info</label>
                                    <textarea type="text" class="form-control summernote" id="company_bank_info" name="company_bank_info" placeholder="Write Here">{{$setting->company_bank_info}}</textarea>
                                </div>
                                <div class="col-md-4 mb-5 image">
                                    <label class="form-label" for="authority_signature">Authority Signature</label>
                                    <input type="file" class="form-control mb-2 edit_image" id="logo" name="authority_signature">
                                    @error('authority_signature') <span class="text-danger">{{ $message }}</span> @enderror <br>
                                    @if($setting->authority_signature)
                                    <img  class="border edit_image_preview" src="{{ asset('storage/' . $setting->authority_signature) }}"
                                        width="96px" height="72px" alt="image"><br>
                                        @else
                                        <img class="mt-2 d-none edit_image_preview" id="logo_preview" src="#" width="96"
                                        height="72">
                                        @endif

                                </div>
                                <div class="col-md-4 mb-5 image">
                                    <label class="form-label" for="logo">Logo</label>
                                    <input type="file" class="form-control mb-2 edit_image" id="logo" name="logo">
                                    @error('logo') <span class="text-danger">{{ $message }}</span> @enderror <br>
                                    @if($setting->logo)
                                    <img id="logo_preview " class="border edit_image_preview" src="{{ asset('storage/' . $setting->logo) }}"
                                        width="96px" height="72px" alt="image"><br>
                                        @else
                                        <img class="mt-2 d-none edit_image_preview" id="logo_preview" src="#" width="96"
                                        height="72">
                                        @endif
                                </div>
                                <div class="col-md-4 mb-5 image">
                                    <label class="form-label" for="favicon">Favicon</label>
                                    <input type="file" class="form-control mb-4 edit_image " name="favicon" id="favicon">
                                    @error('favicon') <span class="text-danger">{{ $message }}</span> @enderror <br>
                                    @if($setting->favicon)
                                    <img id="favicon_preview" class="border edit_image_preview"
                                        src="{{ asset('storage/' . $setting->favicon) }}" width="96px" height="72px"
                                        alt="image"><br>
                                        @else
                                        <img class="mt-2 d-none edit_image_preview" id="logo_preview" src="#" width="96"
                                        height="72">
                                        @endif
                                </div>
                                <div class="col-md-4 mb-5 image">
                                    <label class="form-label" for="app_login_banner">App login banner image</label>
                                    <input type="file" class="form-control mb-4 edit_image " name="app_login_banner" id="app_login_banner">
                                    @error('app_login_banner') <span class="text-danger">{{ $message }}</span> @enderror <br>
                                    @if($setting->app_login_banner)
                                    <img id="favicon_preview" class="border edit_image_preview"
                                        src="{{ asset('storage/' . $setting->app_login_banner) }}" width="96px" height="72px"
                                        alt="image"><br>
                                        @else
                                        <img class="mt-2 d-none edit_image_preview" id="logo_preview" src="#" width="96"
                                        height="72">
                                        @endif
                                </div>
                                <div class="col-md-4 mb-5 image">
                                    <label class="form-label" for="app_login_logo">App login logo image</label>
                                    <input type="file" class="form-control mb-4 edit_image " name="app_login_logo" id="app_login_logo">
                                    @error('app_login_logo') <span class="text-danger">{{ $message }}</span> @enderror <br>
                                    @if($setting->app_login_logo)
                                    <img id="favicon_preview" class="border edit_image_preview"
                                        src="{{ asset('storage/' . $setting->app_login_logo) }}" width="96px" height="72px"
                                        alt="image"><br>
                                        @else
                                        <img class="mt-2 d-none edit_image_preview" id="logo_preview" src="#" width="96"
                                        height="72">
                                        @endif
                                </div>
                                <div class="col-md-4 mb-5 image">
                                    <label class="form-label" for="growup_invoice_logo">Grow up Invoice logo</label>
                                    <input type="file" class="form-control mb-4 edit_image " name="growup_invoice_logo" id="growup_invoice_logo">
                                    @error('growup_invoice_logo') <span class="text-danger">{{ $message }}</span> @enderror <br>
                                    @if($setting->growup_invoice_logo)
                                    <img id="favicon_preview" class="border edit_image_preview"
                                        src="{{ asset('storage/' . $setting->growup_invoice_logo) }}" width="96px" height="72px"
                                        alt="image"><br>
                                        @else
                                        <img class="mt-2 d-none edit_image_preview" id="logo_preview" src="#" width="96"
                                        height="72">
                                        @endif
                                </div>
                                <div class="col-md-4 mb-5 image">
                                    <label class="form-label" for="properties_invoice_logo">Properties invoice logo</label>
                                    <input type="file" class="form-control mb-4 edit_image " name="properties_invoice_logo" id="properties_invoice_logo">
                                    @error('properties_invoice_logo') <span class="text-danger">{{ $message }}</span> @enderror <br>
                                    @if($setting->properties_invoice_logo)
                                    <img id="favicon_preview" class="border edit_image_preview"
                                        src="{{ asset('storage/' . $setting->properties_invoice_logo) }}" width="96px" height="72px"
                                        alt="image"><br>
                                        @else
                                        <img class="mt-2 d-none edit_image_preview" id="logo_preview" src="#" width="96"
                                        height="72">
                                        @endif
                                </div>
                                <div class="col-md-4 mb-5 image">
                                    <label class="form-label" for="social_share_logo">Social Share logo</label>
                                    <input type="file" class="form-control mb-4 edit_image " name="social_share_logo" id="social_share_logo">
                                    @error('social_share_logo') <span class="text-danger">{{ $message }}</span> @enderror <br>
                                    @if($setting->social_share_logo)
                                    <img id="favicon_preview" class="border edit_image_preview"
                                        src="{{ asset('storage/' . $setting->social_share_logo) }}" width="96px" height="72px"
                                        alt="image"><br>
                                        @else
                                        <img class="mt-2 d-none edit_image_preview" id="logo_preview" src="#" width="96"
                                        height="72">
                                        @endif
                                </div>

                                <div class="col-md-12 mb-5">
                                    <label class="form-label" for="footer_text">Footer Text</label>
                                    <input type="text" class="form-control" name="footer_text"
                                        value="{{ old('footer_text', $setting->footer_text) }}"
                                        placeholder="Enter Footer Text" />
                                </div>

                                <div>
                                    <button class="btn btn-success mt-5" type="submit">Update</button>
                                </div>
                            </div>

                    </div>
                </form>
                <!-- Form ends here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

