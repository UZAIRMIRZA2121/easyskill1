<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Skillsider Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            /* background: linear-gradient(to right, #fce3ec, #f9f9f9); */
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .logo-wrapper {
            margin-bottom: 30px;
            text-align: center;
        }

        .logo-wrapper img {
            height: 100px;
        }

        .profile-card {
            background-color: #f4f4f4;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #eee;
            padding: 30px;
            max-width: 900px;
            width: 100%;
        }

        .intro-img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .intro-text h2 {
            font-weight: 300;
        }

        .intro-text h2 span {
            font-weight: 700;
        }

        .intro-text p {
            color: #777;
            margin-top: 10px;
        }

        .btn-custom {
            background-color: #e0657d;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #c04d63;
        }

        @media only screen and (max-width: 768px) {
       .logo-wrapper img {
            height: 60px;
        }
   .intro-img {
            width: 150px;
            height: 150px;
          
        }
        }
    </style>
</head>

<body>

    <!-- Logo Outside the Card -->
    <div class="logo-wrapper">
        <a href="{{ route('std.index') }}">
            <img src="{{ asset('assets/images/skillsider_logo.png') }}" alt="Logo">
        </a>
    </div>

    <!-- Profile Card -->
    <div class="container profile-card">
        <div class="row align-items-center text-center text-md-start">
            <div class="col-12 col-md-4 mb-4 mb-md-0 d-flex justify-content-center">
                @if ($single_students->profile_photo_path)
                    <img src="{{ asset('profile-image/' . $single_students->profile_photo_path) }}" alt="Profile Image"
                        width="140" style="border: 2px solid #00cc32; padding: 2px;" class="intro-img">
                @else
                    <img src="{{ asset('assets/images/defaultprofile.jpg') }}" alt="Default Profile" width="140"
                        style="border: 2px solid #00cc32; padding: 2px;" class="intro-img">
                @endif

            </div>
            <div class="col-12 col-md-8 intro-text">
                {{-- <strong>Assalam-o-Alaikum!</strong> --}}
                <h2> Hi. I'm <span>{{ $single_students->first_name }}-{{ $single_students->last_name }}.</span>
                </h2>
                <p>
                    Agar aap apne free time ko
                    utilize karke ghar baithy online paisa kamana chahte hain, to diye gaye WhatsApp number par Mujhe
                    message karein aapko online kamai ke tamam details mil jay gi. <strong>Shukriya!</strong>
                </p>



                <h3 class="card-title">
                    <span class="text-success text-decoration-none">
                        <i class="fab fa-whatsapp"></i> {{ $single_students->phone }}
                    </span>
                </h3>

                {{-- <button class="btn btn-custom">Learn about what i do</button> --}}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
