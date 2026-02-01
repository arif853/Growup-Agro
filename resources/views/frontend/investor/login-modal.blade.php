<style>
    .modal-content {
      border-radius: 1rem;
      padding: 2.5rem 2rem;
      position: relative;
      box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1);
    }

    .form-label {
      font-size: 14px;
      margin-bottom: 0.25rem;
    }

    .form-control {
      border-radius: 2rem;
      padding: 0.6rem 1.25rem;
      font-size: 15px;
    }

    .btn-custom {
      border-radius: 2rem;
      background-color: #1f4c1f;
      color: #fff;
      font-size: 16px;
      padding: 0.6rem 1rem;
    }

    .btn-custom:hover {
      background-color: #163816;
    }

    .form-check-input {
      margin-top: 0.3rem;
    }

    .btn-close {
      position: absolute;
      right: 1.5rem;
      top: 1.5rem;
      font-size: 14px;
    }

    .modal h3 {
      font-size: 24px;
      font-weight: 600;
    }

    .modal p {
      font-size: 14px;
    }

    .modal .form-check-label,
    .modal a {
      font-size: 13px;
    }

    @media (max-width: 576px) {
      .modal-content {
        padding: 2rem 1.25rem;
      }

      .btn-close {
        right: 1rem;
        top: 1rem;
      }
    }
</style>

<!-- Login Modal -->
<div class="modal fade" id="investor-login" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h3 class="text-center mb-2">Investor Login</h3>
            <p class="text-center text-muted mb-4">Sign in to your investor account!</p>

            @if($errors->{'investor-login'}->any())
                <div class="alert alert-danger mb-3">
                    @foreach($errors->{'investor-login'}->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('investor-login') }}">
                @csrf
                <input type="hidden" name="modal_id" value="investor-login">
                <input type="hidden" name="project_slug" id="modal_project_slug">
                <div class="mb-3">
                    <label for="loginUsername" class="form-label">Email / Phone Number *</label>
                    <input type="text" class="form-control @error('phone_email', 'investor-login') is-invalid @enderror"
                           id="loginUsername" name="phone_email" value="{{ old('phone_email') }}" required>
                    @error('phone_email', 'investor-login')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="loginPassword" class="form-label">Password *</label>
                    <input type="password" class="form-control @error('password', 'investor-login') is-invalid @enderror"
                           id="loginPassword" name="password" required>
                    @error('password', 'investor-login')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="rememberLogin" name="remember">
                        <label class="form-check-label" for="rememberLogin">Remember me</label>
                    </div>
                    <a href="{{ route('investor.password.request') }}" class="text-muted small">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-custom w-100">Login</button>
            </form>
            <p class="text-center mt-3">
                You not registered? <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal" data-bs-dismiss="modal">Create an account</a>
            </p>
        </div>
    </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h3 class="text-center mb-2">Investor Register</h3>
            <p class="text-center text-muted mb-4">Register for a investor account to enjoy exclusive privileges!</p>
            <form action="{{ route('register.investor') }}" method="POST">
                @csrf
                <input type="hidden" name="modal_id" value="registerModal">
                <div class="mb-3">
                    <label for="registerName" class="form-label">Full Name *</label>
                    <input type="text" class="form-control" name="name" id="registerName" value="{{ old('name') }}" required>
                    @error('name', 'registerModal')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="registerPhone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" name="phone" id="registerPhone" value="{{ old('phone') }}">
                    @error('phone', 'registerModal')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="registerEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="registerEmail" value="{{ old('email') }}">
                    @error('email', 'registerModal')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="registerPassword" class="form-label">Password *</label>
                    <input type="password" class="form-control" name="password" id="registerPassword" required>
                    @error('password', 'registerModal')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="registerRepeatPassword" class="form-label">Confirm Password *</label>
                    <input type="password" class="form-control" name="password_confirmation" id="registerRepeatPassword" required>
                </div>
                @if(session('error'))
                <div class="alert alert-danger mb-3">
                    {{ session('error') }}
                </div>
                @endif
                <button type="submit" class="btn btn-custom w-100">Register Account</button>
            </form>
            <p class="text-center mt-3">
                Do you already have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#investor-login" data-bs-dismiss="modal">Login</a>
            </p>
        </div>
    </div>
</div>

@push('script')
<script>
    $(document).ready(function() {
        // project id pass to redirect project details page in admin dashboard after login
        $('.invest-now-button').on('click', function () {
            var projectSlug = $(this).data('project-slug');
            $('#modal_project_slug').val(projectSlug);
        });

        // if error re open modal
        @if(session('open_login_modal') || $errors->{'investor-login'}->any())
            $('#investor-login').modal('show');
        @endif
        @if(session('success') && session('open_login_modal'))
            $('#registerModal').modal('hide');
            setTimeout(function() {
                $('#investor-login').modal('show');
            }, 300);
        @endif
        @if($errors->registerModal->any() && session('open_register_modal') && !session('success'))
            $('#registerModal').modal('show');
        @endif
        $('a[data-bs-toggle="modal"]').on('click', function(e) {
            e.preventDefault();
            var targetModal = $(this).attr('data-bs-target');
            $('.modal').modal('hide');
            setTimeout(function() {
                $(targetModal).modal('show');
            }, 300);
        });
        $('input').on('input', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').text('');
        });
    });
</script>
@endpush
