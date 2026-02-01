<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $registrationType === 'admin' ? 'Account Created' : 'Welcome' }} | {{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        .header {
            background-color: #13a952;
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            line-height: 1.3;
        }
        .content {
            padding: 40px;
        }
        .content p {
            margin: 0 0 16px 0;
            font-size: 15px;
            line-height: 1.5;
        }
        .button {
            display: inline-block;
            padding: 14px 28px;
            background-color: #13a952;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            margin: 20px 0;
            transition: all 0.2s ease;
        }
        .button:hover {
            background-color: #0f8e45;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .footer {
            padding: 25px;
            text-align: center;
            font-size: 12px;
            color: #999999;
            background-color: #f9f9f9;
            border-top: 1px solid #eeeeee;
        }
        .highlight-box {
            background-color: #f8f9fa;
            border-left: 4px solid #13a952;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 4px 4px 0;
        }
        .highlight-box p {
            margin-bottom: 15px;
        }
        .highlight-box small {
            display: block;
            margin-top: 15px;
            font-size: 13px;
            color: #666666;
        }
        ul {
            margin: 20px 0;
            padding-left: 20px;
        }
        li {
            margin-bottom: 8px;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>{{ $registrationType === 'admin' ? 'Welcome to'.config('app.name').'Your Account Is Ready' : 'Welcome to ' . config('app.name') }}</h1>
        </div>

        <div class="content">
            <p>Dear {{ $investor->name }},</p>

            @if($registrationType === 'admin')
                <p>Your investment account has been successfully created by our administration team.</p>
                <p>To get started, you'll need to set your password.</p>
            @else
                <p>Thank you for registering with {{ config('app.name') }}!</p>
                <p>Your account has been successfully created and you can now login.</p>
            @endif

            <div class="highlight-box">
                <p>{{ $message }}</p>
                <center>
                    <a href="{{ $url }}" class="button">{{ $actionText }}</a>
                </center>

                @if($registrationType === 'admin')
                    <small>This link will expire in 60 minutes.</small>
                @endif
            </div>

            @if($registrationType === 'admin')
                <p>If you didn't request this account, please contact our support team immediately.</p>
            @else
                <p>If you have any problems, please contact our support team.</p>
            @endif

            <p>Best regards,<br>
            The {{ config('app.name') }} Team</p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.<br>
            @if($registrationType === 'admin')
                <div style="margin-top: 10px;">
                    <small>Password setup URL: {{ $url }}</small>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
