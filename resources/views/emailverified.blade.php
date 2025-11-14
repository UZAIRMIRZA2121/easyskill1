<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Verification</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .spinner-border {
            width: 2rem;
            height: 2rem;
        }
    </style>
</head>

<body>

    <div class="container d-flex align-items-center justify-content-center min-vh-100">
        <div class="card p-4 text-center" style="max-width: 500px; width: 100%;">

            <div class="logo mb-3">
                <a href="#">
                    <img src="https://skillsider.pk/assets/images/skillsider_logo.png" alt="Skillsider Logo"
                        style="max-width: 200px;">
                </a>
            </div>

            <div class="alert alert-info mb-4" role="alert">
                📩 <strong>Please wait, your account is in the process of verification.</strong>
            </div>
            <p class="text-muted mb-0">
                📧 You will receive an email after successful processing.
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Auto-Redirect after 5 seconds -->
    <script>
        setTimeout(function() {
            window.location.href = "https://skillsider.pk/home";
        }, 5000); // 5000 milliseconds = 5 seconds
    </script>
</body>

</html>
