<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0; }
        .container { max-width:600px; margin:30px auto; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        .header { background:#0d6efd; color:#fff; padding:30px; text-align:center; }
        .header h1 { margin:0; font-size:28px; }
        .body { padding:30px; }
        .body p { color:#555; line-height:1.8; }
        .credentials { background:#f8f9fa; border-left:4px solid #0d6efd; padding:15px 20px; margin:20px 0; border-radius:5px; }
        .credentials p { margin:5px 0; color:#333; }
        .credentials strong { color:#0d6efd; }
        .btn { display:inline-block; background:#0d6efd; color:#fff; padding:12px 30px; border-radius:5px; text-decoration:none; margin-top:20px; }
        .footer { background:#f8f9fa; text-align:center; padding:15px; color:#999; font-size:12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 Welcome to MyBTS!</h1>
            <p>Your admission has been accepted</p>
        </div>
        <div class="body">
            <p>Dear <strong>{{ $studentName }}</strong>,</p>
            <p>Congratulations! Your admission request has been reviewed and accepted. You are now officially enrolled in the <strong>{{ $field }}</strong> department.</p>
            <p>Here are your login credentials:</p>
            <div class="credentials">
                <p>🌐 <strong>Login URL:</strong> http://127.0.0.1:8000/login</p>
                <p>📧 <strong>Email:</strong> {{ $studentEmail }}</p>
                <p>🔑 <strong>Password:</strong> {{ $password }}</p>
            </div>
            <p>Please login and change your password immediately for security reasons.</p>
            <a href="http://127.0.0.1:8000/login" class="btn">Login Now</a>
            <p style="margin-top:20px;">If you have any questions, please contact your administrator.</p>
            <p>Best regards,<br><strong>MyBTS School Administration</strong></p>
        </div>
        <div class="footer">
            <p>© 2026 MyBTS School. All rights reserved.</p>
        </div>
    </div>
</body>
</html>