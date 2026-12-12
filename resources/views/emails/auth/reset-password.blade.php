<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password</title>
<style>
  body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f7f5; margin: 0; padding: 0; color: #1f2937; }
  .wrapper { max-width: 560px; margin: 30px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 16px rgba(6,78,59,.08); border: 1px solid #d1e7d8; }
  .header { background: linear-gradient(135deg, #064E3B 0%, #087A45 100%); padding: 28px 32px; text-align: center; color: #ffffff; }
  .header h1 { margin: 0; font-size: 22px; font-weight: 700; }
  .body { padding: 32px; line-height: 1.65; font-size: 14.5px; }
  .btn-wrap { text-align: center; margin: 28px 0; }
  .btn { display: inline-block; background: #087A45; color: #ffffff !important; padding: 13px 30px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 14.5px; }
  .note { background: #f8faf8; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; font-size: 12.5px; color: #64748b; word-break: break-all; }
  .footer { background: #f8faf8; padding: 18px 32px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <h1>Password Reset Request</h1>
  </div>
  <div class="body">
    <p>Hi <strong>{{ $user->name }}</strong>,</p>
    <p>We received a request to reset the password for your <strong>GastroWellness</strong> account. Click the button below to choose a new password:</p>

    <div class="btn-wrap">
      <a href="{{ $resetUrl }}" class="btn">Reset Password</a>
    </div>

    <p>This password reset link will expire in <strong>60 minutes</strong>. If you did not request a password reset, you can safely ignore this email.</p>

    <div class="note">
      If the button above doesn't work, copy and paste this link into your browser:<br>
      <a href="{{ $resetUrl }}" style="color:#087A45;">{{ $resetUrl }}</a>
    </div>
  </div>
  <div class="footer">
    &copy; {{ date('Y') }} GastroWellness. All rights reserved.
  </div>
</div>
</body>
</html>
