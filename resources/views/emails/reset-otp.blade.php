<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
  .container { max-width: 500px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; }
  .otp { font-size: 32px; font-weight: bold; color: #2d6a4f; letter-spacing: 8px; text-align: center; padding: 20px; background: #d8f3dc; border-radius: 8px; margin: 20px 0; }
  .footer { color: #888; font-size: 12px; text-align: center; margin-top: 20px; }
</style>
</head>
<body>
  <div class="container">
    <h2 style="color:#1b4332;">Password Reset</h2>
    <p>Hello {{ $userName }},</p>
    <p>You requested to reset your SAS password. Use the OTP code below:</p>
    <div class="otp">{{ $otp }}</div>
    <p>This code will expire in <strong>15 minutes</strong>.</p>
    <p>If you did not request this, please ignore this email.</p>
    <div class="footer">&copy; {{ date('Y') }} SAS - Student Attendance System</div>
  </div>
</body>
</html>