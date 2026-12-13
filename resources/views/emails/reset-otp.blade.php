<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
    background: #0f0b0c;
    padding: 40px 20px;
    margin: 0;
    color: #f7eef0;
    line-height: 1.6;
  }

  .container {
    max-width: 520px;
    margin: 0 auto;
    background: #1e1615;
    padding: 0;
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid rgba(212, 160, 167, 0.15);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.45);
  }

  .header {
    padding: 32px 40px 24px;
    background: linear-gradient(135deg, rgba(212, 160, 167, 0.08), rgba(183, 110, 121, 0.04));
    border-bottom: 1px solid rgba(212, 160, 167, 0.1);
    text-align: center;
  }

  .logo {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 26px;
    font-weight: 700;
    color: #f7eef0;
    letter-spacing: -0.02em;
    margin: 0;
  }

  .logo-accent { color: #d4a0a7; }

  .logo-sub {
    font-size: 11px;
    font-weight: 600;
    color: #a88f91;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    margin-top: 4px;
  }

  .body {
    padding: 32px 40px;
  }

  h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    font-weight: 700;
    color: #f7eef0;
    margin: 0 0 16px;
    letter-spacing: -0.02em;
  }

  p {
    color: #d4c0c2;
    font-size: 15px;
    margin: 0 0 16px;
  }

  .greeting {
    color: #f0b3ba;
    font-weight: 600;
  }

  .otp {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 40px;
    font-weight: 700;
    color: #d4a0a7;
    letter-spacing: 12px;
    text-align: center;
    padding: 28px 20px;
    background: rgba(212, 160, 167, 0.08);
    border: 1px solid rgba(212, 160, 167, 0.2);
    border-radius: 14px;
    margin: 28px 0;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.2);
  }

  .expiry {
    display: inline-block;
    padding: 6px 14px;
    background: rgba(212, 165, 116, 0.12);
    border: 1px solid rgba(212, 165, 116, 0.25);
    border-radius: 999px;
    color: #d4a574;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 16px;
  }

  .note {
    font-size: 13px;
    color: #a88f91;
    padding-top: 16px;
    border-top: 1px solid rgba(212, 160, 167, 0.1);
    margin-top: 24px;
  }

  .footer {
    padding: 20px 40px;
    background: rgba(15, 11, 12, 0.6);
    border-top: 1px solid rgba(212, 160, 167, 0.08);
    color: #7a6062;
    font-size: 12px;
    text-align: center;
  }

  .footer-accent { color: #d4a0a7; }
</style>
</head>
<body>
  <div class="container">

    {{-- Header --}}
    <div class="header">
      <div class="logo">SAS<span class="logo-accent">.</span></div>
      <div class="logo-sub">Student Attendance System</div>
    </div>

    {{-- Body --}}
    <div class="body">
      <h2>Password Reset</h2>
      <p class="greeting">Hello {{ $userName }},</p>
      <p>You requested to reset your SAS password. Use the OTP code below to verify your identity:</p>

      <div class="otp">{{ $otp }}</div>

      <div style="text-align:center;">
        <span class="expiry">
          ⏱ Expires in 15 minutes
        </span>
      </div>

      <p style="margin-top: 24px;">If you did not request this password reset, please ignore this email. Your account remains secure.</p>

      <div class="note">
        This is an automated message. Please do not reply directly to this email.
      </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
      &copy; {{ date('Y') }} SAS<span class="footer-accent">.</span> — Student Attendance System<br>
      All rights reserved.
    </div>

  </div>
</body>
</html>