@extends('layouts.admin')
@section('title','Profile')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Profile Edit Form</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <!-- update profile -->
                                <div class="card">
                                    <div class="card-header header-bg-1">
                                        <h2 class="card-title mt-2 h5 font-weight-bold text-dark">
                                            Profile Information
                                        </h2>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <!-- Form for sending verification email -->
                                            <form id="send-verification" method="post"
                                                action="{{ route('verification.send') }}">
                                                @csrf
                                            </form>

                                            <!-- Profile update form -->
                                            <form method="post" action="{{ route('profile.update') }}" class="mt-4" enctype="multipart/form-data">
                                                @csrf
                                                @method('patch')

                                                <div class="col-md-12">
                                                    <label for="name" class="form-label">User ID</label>
                                                    <input type="text" id="username" name="username"
                                                        class="form-control"
                                                        value="{{ old('username', $user->username) }}" autofocus
                                                        autocomplete="username" disabled>
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="email" class="form-label">Email Address</label>
                                                    <input type="email" id="email" name="email"
                                                        class="form-control"
                                                        value="{{ old('email', $user->email) }}">
                                                </div>
                                                <div class="col-md-12 pt-2">
                                                    <label for="name" class="form-label">Name</label>
                                                    <input type="text" id="name" name="name" class="form-control"
                                                        value="{{ old('name', $user->name) }}" required autofocus
                                                        autocomplete="name">
                                                    @if($errors->has('name'))
                                                    <div class="text-danger small mt-2">{{ $errors->first('name') }}
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="form-group">
                                                    <label for="image">Profile Image</label>
                                                    <input type="file" class="form-control" id="image" name="image">
                                                    @if(auth()->guard('admin')->user()->image)
                                                        <div class="mt-3">
                                                            <img src="{{ asset('storage/' . auth()->guard('admin')->user()->image) }}" class="rounded-circle border border-2 border-dark shadow" width="100">
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- <div class="col-md-12 pt-2">
                                                    <label for="email" class="form-label">Email</label>
                                                    <input type="email" id="email" name="email" class="form-control"
                                                        value="{{ old('email', $user->email) }}"
                                                        autocomplete="username">
                                                    @if($errors->has('email'))
                                                    <div class="text-danger small mt-2">{{ $errors->first('email') }}
                                                    </div>
                                                    @endif

                                                    <!-- Email Verification Section -->
                                                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&
                                                    ! $user->hasVerifiedEmail())
                                                    <div class="mt-3">
                                                        <p class="small text-muted">
                                                            Your email address is unverified.

                                                            <button form="send-verification" class="btn btn-link p-0">
                                                                Click here to re-send the verification email.
                                                            </button>
                                                        </p>

                                                        @if (session('status') === 'verification-link-sent')
                                                        <p class="small text-success mt-2">
                                                            A new verification link has been sent to your email address.
                                                        </p>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div> --}}

                                                <div class="d-flex align-items-center gap-3 mt-3">
                                                    <button type="submit" class="btn btn-primary ms-auto">Save</button>

                                                    @if (session('status') === 'profile-updated')
                                                    <p class="small text-muted mb-0">Saved.</p>
                                                    @endif
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- update password -->
                                <div class="card">
                                    <div class="card-header header-bg-1">
                                        <h2 class="card-title mt-2 h5 font-weight-bold text-dark">
                                            Update Password
                                        </h2>
                                    </div>
                                    <div class="card-body">
                                        <form method="POST" action="{{ route('password.update') }}" class="mt-4">
                                            @csrf
                                            @method('PUT')

                                            <!-- Current Password -->
                                            <div class="col-md-12">
                                                <label for="current_password" class="form-label">Current Password</label>
                                                <div class="input-group">
                                                    <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password">
                                                    <span class="input-group-text toggle-password" style="cursor: pointer;">
                                                        <i class="bx bx-low-vision"></i>
                                                    </span>
                                                </div>
                                                @error('current_password', 'updatePassword')
                                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- New Password -->
                                            <div class="col-md-12 pt-2">
                                                <label for="password" class="form-label">New Password</label>
                                                <div class="input-group">
                                                    <input type="password" id="password" name="password" class="form-control" autocomplete="new-password">
                                                    <span class="input-group-text toggle-password" style="cursor: pointer;">
                                                        <i class="bx bx-low-vision"></i>
                                                    </span>
                                                </div>
                                                @error('password', 'updatePassword')
                                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Confirm Password -->
                                            <div class="col-md-12 pt-2">
                                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                                <div class="input-group">
                                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
                                                    <span class="input-group-text toggle-password" style="cursor: pointer;">
                                                        <i class="bx bx-low-vision"></i>
                                                    </span>
                                                </div>
                                                @error('password_confirmation', 'updatePassword')
                                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="d-flex align-items-center gap-3 mt-3">
                                                <button type="submit" class="btn btn-primary ms-auto">Save</button>
                                                @if (session('success') === 'password-updated')
                                                    <p class="small text-muted mb-0">Password updated successfully.</p>
                                                @endif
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
@push('script')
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
