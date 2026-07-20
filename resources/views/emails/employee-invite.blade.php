<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>You've been invited to PayTrack</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .email-wrapper { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .email-card { background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .email-header { background: linear-gradient(135deg, #1e3a5f 0%, #2d4a7a 100%); padding: 32px 32px 28px; text-align: center; }
        .email-header h1 { color: #ffffff; font-size: 22px; font-weight: 700; margin: 0 0 4px; letter-spacing: -0.3px; }
        .email-header p { color: #93c5fd; font-size: 13px; margin: 0; }
        .email-body { padding: 32px; }
        .greeting { font-size: 16px; font-weight: 600; color: #111827; margin: 0 0 16px; }
        .message { font-size: 14px; color: #4b5563; line-height: 1.7; margin: 0 0 28px; }
        .btn-wrapper { text-align: center; margin: 0 0 28px; }
        .btn { display: inline-block; background-color: #1e3a5f; color: #ffffff !important; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-size: 14px; font-weight: 600; letter-spacing: 0.2px; }
        .expiry-note { font-size: 12px; color: #9ca3af; line-height: 1.6; margin: 0; text-align: center; }
        .email-footer { border-top: 1px solid #e5e7eb; padding: 20px 32px; text-align: center; }
        .email-footer p { font-size: 11px; color: #9ca3af; margin: 0; line-height: 1.5; }
        .company-name { font-weight: 600; color: #6b7280; }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-card">
            <div class="email-header">
                <h1>PayTrack</h1>
                <p>HR & Payroll Management</p>
            </div>

            <div class="email-body">
                <p class="greeting">Hi {{ $employee->full_name }},</p>

                <p class="message">
                    <strong>{{ $employee->company->name }}</strong> has set up your employee portal account on PayTrack.
                    Click below to set your password and get started.
                </p>

                <div class="btn-wrapper">
                    <a href="{!! $signedUrl !!}" class="btn">Set Your Password</a>
                </div>

                <p class="message" style="font-size: 12px; margin-top: 20px;">
                    Or copy and paste this link into your browser:<br>
                    <a href="{!! $signedUrl !!}" style="color: #1e3a5f; word-break: break-all;">{!! $signedUrl !!}</a>
                </p>

                <p class="expiry-note">
                    This link expires in 48 hours.<br>
                    If you didn't expect this email, you can safely ignore it.
                </p>
            </div>

            <div class="email-footer">
                <p>
                    <span class="company-name">{{ $employee->company->name }}</span><br>
                    Powered by PayTrack — Professional HR & Payroll Management
                </p>
            </div>
        </div>
    </div>
</body>
</html>
