<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Skillsider</title>

    <!-- Bootstrap CDN for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'HK Grotesk', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }

        .email-container {
            max-width: 500px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin: auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            color: #fff !important;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .footer {
            font-size: 14px;
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
        }
    </style>
</head>

<body>

    <div class="email-container">
        <!-- Logo -->
        <div class="logo">
            <a href="#">
                <img src="https://skillsider.pk/assets/images/skillsider_logo.png" alt="Skillsider Logo"
                    style="width:-webkit-fill-available">
            </a>
        </div>
        <!-- Email Content -->
        <h4 class="text-center">Email Verification</h4>
        <p>Hello <strong>{{ $messageData['name'] }}</strong>,</p>
        <p>Please verify your email by clicking the button below:</p>

        <div class="text-center ">
            <a href="{{ $messageData['verification_url'] }}" class="btn btn-primary text-light">Verify Email</a>
        </div>

        <p class="mt-3">This link will expire in 60 minutes.</p>
        <p>Thank you!</p>

        <!-- Footer -->
        <div class="footer">
            Thanks, <br>
            <strong>Skillsider Team</strong>
        </div>
    </div>

</body>

</html>
