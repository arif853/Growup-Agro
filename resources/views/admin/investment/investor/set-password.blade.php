<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Your Password | {{ config('app.name') }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #13a952 0%, #01682c 100%);
            color: white;
            padding: 1.5rem;
            text-align: center;
            border-bottom: none;
        }
        .logo {
            font-weight: 600;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }
        .welcome-message {
            background-color: #e8f5e9;
            border-left: 4px solid #13a952;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 4px;
        }
        .btn-success {
            background: linear-gradient(135deg, #13a952 0%, #01682c 100%);
            border: none;
            padding: 10px 20px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #11994d 0%, #015a27 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus {
            border-color: #13a952;
            box-shadow: 0 0 0 0.2rem rgba(19, 169, 82, 0.25);
        }
        .footer {
            color: #6c757d;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <div class="logo">{{ config('app.name') }}</div>
                    <div class="mt-2">Complete Your Account Setup</div>
                </div>

                <div class="card-body p-4">
                    <div class="welcome-message">
                        <h5 class="mb-2">Welcome to {{ config('app.name') }}!</h5>
                        <p class="mb-0">We're excited to have you on board. Please set your password to complete your account registration and start your investment journey with us.</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('investor.set-password.submit', $investor->id) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                name="password" required autofocus>
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input id="password_confirmation" type="password"
                                class="form-control"
                                name="password_confirmation" required>
                            <div class="form-text">
                                Password must be at least 8 characters long
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg py-2">
                                <i class="fas fa-lock me-2"></i> Set Password & Continue
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer text-center bg-light">
                    <small class="footer">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
