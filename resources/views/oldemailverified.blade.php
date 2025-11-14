<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Update Email</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

  <div class="container text-center mt-5">
    <div class="logo mb-3">
      <a href="#">
        <img src="https://skillsider.pk/assets/images/skillsider_logo.png" alt="Skillsider Logo" 
          style="width: auto; max-width: 200px;">
      </a>
    </div>

    <div class="alert alert-primary" role="alert">
      📩 Please enter your new email to receive a verification link.
    </div>

    <div class="mb-3">
      <input type="email" id="new-email" class="form-control w-50 mx-auto" placeholder="Enter new email">
    </div>

    <button id="send-email-btn" class="btn btn-primary">Send Verification Link</button>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    $(document).ready(function () {
        $("#send-email-btn").click(function (event) {
            event.preventDefault(); // Prevent default form submission
            
            let newEmail = $("#new-email").val().trim();

            if (newEmail === "") {
                Swal.fire({
                    title: "Error!",
                    text: "Please enter a valid email address.",
                    icon: "error",
                    confirmButtonText: "OK"
                });
                return;
            }

            $.ajax({
                url: "{{ route('send.verification.link') }}", // Define this route in web.php
                type: "POST",
                data: {
                    email: newEmail,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    Swal.fire({
                        title: "Sending...",
                        text: "Please wait while we send the verification link.",
                        icon: "info",
                        showConfirmButton: false,
                        allowOutsideClick: false
                    });
                },
                success: function (response) {
                    Swal.fire({
                        title: "Success!",
                        text: response.message,
                        icon: "success",
                        confirmButtonText: "OK"
                    });
                },
                error: function (xhr) {
                    Swal.fire({
                        title: "Error!",
                        text: "Something went wrong! Please try again.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                }
            });
        });
    });
  </script>

</body>
</html>
