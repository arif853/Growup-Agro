@extends('layouts.investor')
@section('title','Edit Profile')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Edit Profile Information</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- First Form - Profile Information -->
                            <div class="col-md-6">
                                <div class="card custom-border-info-2">
                                    <div class="card-header header-bg-1">
                                        <h2 class="card-title mt-2 h5 font-weight-bold text-dark">
                                            Profile Information
                                        </h2>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('investor.update-profile') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <div class="form-group">
                                                <label for="name">Full Name</label>
                                                <input type="text" class="form-control custom-input" id="name" name="name" value="{{ old('name', auth()->guard('investor')->user()->name) }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="email">Email Address</label>
                                                <input type="email" class="form-control custom-input" id="email" name="email" value="{{ old('email', auth()->guard('investor')->user()->email) }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="phone">Phone Number</label>
                                                <input type="tel" class="form-control custom-input" id="phone" name="phone" value="{{ old('phone', auth()->guard('investor')->user()->phone) }}">
                                            </div>
                                            
                                            <div class="form-group">
                                                <label for="image">Profile Image</label>
                                                <input type="file" class="form-control custom-input" id="image" name="image">
                                                @if(auth()->guard('investor')->user()->image)
                                                    <div class="mt-3">
                                                        <img src="{{ asset('storage/' . auth()->guard('investor')->user()->image) }}" class="rounded-circle border border-2 border-dark shadow" width="100">
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                <button type="submit" class="btn btn-info">Update Profile</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Second Form - Change Password -->
                            <div class="col-md-6">
                                <div class="card custom-border-success-2">
                                    <div class="card-header header-bg-2">
                                        <h2 class="card-title mt-2 h5 font-weight-bold text-dark">
                                            Change Password
                                        </h2>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('investor.password-update') }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="form-group">
                                                <label for="current_password">Current Password</label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control custom-input" id="current_password" name="current_password" required>
                                                    <span class="input-group-text toggle-password" style="cursor: pointer;">
                                                        <i class="bx bx-low-vision"></i>
                                                    </span>
                                                </div>
                                                @error('current_password') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="new_password">New Password</label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control custom-input" id="new_password" name="new_password" required>
                                                    <span class="input-group-text toggle-password" style="cursor: pointer;">
                                                        <i class="bx bx-low-vision"></i>
                                                    </span>
                                                </div>
                                                @error('new_password') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="new_password_confirmation">Confirm New Password</label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control custom-input" id="new_password_confirmation" name="new_password_confirmation" required>
                                                    <span class="input-group-text toggle-password" style="cursor: pointer;">
                                                        <i class="bx bx-low-vision"></i>
                                                    </span>
                                                </div>
                                                @error('new_password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="d-flex justify-content-end mt-3">
                                                <button type="submit" class="btn btn-primary">Change Password</button>
                                            </div>
                                        </form>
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

@push('scripts')
<script>
    $(document).ready(function() {
        $('.toggle-password').on('click', function() {
            const $toggle = $(this);
            const $input = $toggle.siblings('input');

            const isPassword = $input.attr('type') === 'password';
            $input.attr('type', isPassword ? 'text' : 'password');

            const icon = $toggle.find('i');
            icon.toggleClass('bx-low-vision bx-show-alt');
        });
    });
</script>
@endpush
