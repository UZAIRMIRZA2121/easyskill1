<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Admin Token</title>
</head>
<body>
    <h2>Admin Login Token</h2>
    <p>Click the button below to login as admin directly. This link will expire in 30 minutes or after first use:</p>

    <a href="{{ route('direct.login', ['user' => $userId, 'token' => $token]) }}"
       style="display: inline-block; padding: 12px 24px; background-color: #2c3e50; color: #ffffff; text-decoration: none; border-radius: 5px; margin-top: 10px;">
        Login as Admin
    </a>

    <p style="margin-top: 20px;">If you didn’t request this, please ignore this email.</p>
</body>
</html>
