<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
    <base href="../../../">
    <title>skillsider</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo.png') }}" />
    <!--begin::Fonts-->
    <!--<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />-->
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--end::Global Stylesheets Bundle-->
    <style>
        .container {
            position: relative;
            text-align: center;
            color: white;
        }

        .centered {
            color: black;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 20px;
        }

        /* Set the size of the image */
        .container img {
            width: 100px;
            height: auto;
            /* Maintain aspect ratio */
        }



        #toggle-password {
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1;
            /* Ensure it appears above the input field */
        }
    </style>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <!-- Your code -->
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" class="bg-body" onload="generateCaptcha()">
    <!--begin::Main-->
    <!--begin::Root-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Authentication - Sign-in -->
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <!--begin::Body-->
            <div class="d-flex flex-column flex-lg-row-fluid py-10">
                <!--begin::Content-->
                <div class="row w-100">
                    <!--begin::Wrapper-->
                    <div class="col-10 col-md-10 col-lg-4 p-md-5 p-lg-10 mx-auto">
                        <!--begin::Form-->
                        @if (session('status'))
                            <div class="mb-4 font-medium text-sm text-green-600">
                                {{ session('status') }}
                            </div>
                        @endif
                        <div class="mb-10">

                            <a href="{{ route('std.index') }}" class="text-muted fw-bolder" style="float: right">Back to
                                Home</a>

                        </div>
                   

                            <!--begin::Heading-->
                            <div class="text-center mb-10">

                                <!--begin::Logo-->
                                <a href="{{ route('std.index') }}" class="py-9 mx-5">
                                    <img alt="Logo" src="{{ asset('assets/images/skillsider_logo.png') }}"
                                        class="h-70px" />
                                </a>
                                <!--end::Logo-->
                                <!--begin::Title-->
                                <h3 class="text-dark mt-5 mb-3">Enable Two-Factor Authentication (2FA)</h3>
                                <!--end::Title-->

                                @if (Session::has('success'))
                                    <div class="alert  alert-success">
                                        {{ Session::get('success') }}
                                    </div>
                                @endif
                                <!--begin::Link-->
                                {{-- <div class="text-gray-400 fw-bold fs-4">New Here?
                                <a href="{{ route('register') }}" class="link-success fw-bolder">Create an
                                    Account</a>
                            </div> --}}
                                <!--end::Link-->
                            </div>
                         
                            <!--begin::Heading-->
                            <div class="error">
                                <x-validation-errors class="mb-4 alert error  alert-danger" />
                                @if (Session::has('login'))
                                    <div class="alert error  alert-success">
                                        {{ Session::get('login') }}
                                    </div>
                                @endif
                                @if (Session::has('message'))
                                    <div class="alert error  alert-danger">
                                        {{ Session::get('message') }}
                                    </div>
                                @endif
                                @if (Session::has('error'))
                                    <div class="alert error  alert-danger">
                                        {{ Session::get('error') }}
                                    </div>
                                @endif

                            </div>
                      
                        
                            <form action="{{ route('admin.enable2fa') }}" method="POST">
                                @csrf
                                <input type="text" name="2fa_code" placeholder="Enter 2FA code" class="form-control form-control-lg form-control-solid">
                              
                                <button type="submit" class="btn btn-lg btn-success w-100 mb-5 ">
                                    Enable 2FA
                                </button>
                            </form>
                            



                        <!--end::Form-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Body-->
        </div>
        <!--end::Authentication - Sign-in-->
    </div>
    <!--end::Root-->
    <!--end::Main-->
    <!--begin::Javascript-->
    <script>
        var hostUrl = "assets/";
    </script>
    <!--begin::Global Javascript Bundle(used by all pages)-->
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
    <!--end::Global Javascript Bundle-->
    <!--begin::Page Custom Javascript(used by this page)-->
    <script src="{{ asset('assets/js/custom/authentication/sign-in/general.js') }}"></script>
    <!--end::Page Custom Javascript-->
    <!--end::Javascript-->

   
</body>
<!--end::Body-->

</html>
