<style>
    /* Initially, the arrow faces down */
    .arrow {
        display: inline-block;
        transition: transform 0.3s ease;
        /* Smooth transition for rotation */
    }

    /* On hover, rotate the arrow to face up */
    #dropdown:hover .arrow {
        transform: rotate(-180deg);
        /* Rotating the arrow to face upwards */
    }

    /* Make sure the dropdown toggles behave properly with Bootstrap */
    .nav-item .dropdown-menu {
        display: none;
    }

    .nav-item:hover .dropdown-menu {
        display: block;
    }

    /* Initially, the dropdown arrow faces down */
    .nav-item .dropdown-toggle::after {
        content: "";
        /* Downward triangle (Bootstrap default arrow) */
        font-size: 16px;
        /* Adjust the arrow size */
        transition: transform 0.3s ease;
        /* Smooth transition for the rotation */
    }

    /* On hover over the entire li (including the dropdown menu), rotate the arrow to face up */
    .nav-item:hover .dropdown-toggle::after {
        transform: rotate(-180deg);
        /* Rotate the arrow to face up */
    }

    /* Ensure the dropdown menu appears when hovering over the li */
    .nav-item:hover .dropdown-menu {
        display: block;
        /* Show the dropdown menu when hovering over the li */
    }

    /* Optionally, hide the dropdown menu by default */
    .nav-item .dropdown-menu {
        display: none;
        /* Hide the dropdown menu by default */
    }
</style>
<style>
    /* Ensure Bootstrap dropdown works */
    .dropdown-menu {
        display: none;
    }

    .dropdown-menu.show {
        display: block;
    }
</style>
@php 
    $all_packages = App\Models\Packages::all();
@endphp
<nav class="navbar navbar-expand-lg navbar-light header bg-white sticky-top">
    <div class="container-fluid">

        <!-- Logo on the left -->

        <div class="main-logo-div">
            <a href="{{ route('std.index') }}" class="navbar-brand">
                <img src="{{ asset('assets/images/skillsider_logo.png') }}" alt="Logo" class="main-logo h-50">
            </a>
        </div>

        <!-- Custom toggle button for small screens -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            ☰ <!-- Default icon, will be updated by JavaScript -->
        </button>

        <!-- Centered navigation menu with dropdown and login button -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item ">
                    <a class="nav-link main-nav-link" href="{{ route('std.index') }}">Home</a>
                </li>
                <li class="nav-item "><a class="nav-link main-nav-link" href="{{ route('premium.course') }}">Courses</a></li>
                <li class="dropdown navbar-nav">
                    <a class=" nav-link main-nav-link" href="#" id="service_submenu" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Packages
                    </a>
                    <ul class="dropdown-menu mt-5" aria-labelledby="service_submenu">
                        @foreach ($all_packages as $package)
                        <li class="dropdown {{$package->id == 1 ? 'd-none':''}}">
                            <a class="nav-link" href="{{ route('single.package', ['id' => $package->id]) }}" id="courses_layout_submenu" 
                               aria-expanded="false">
                               {{$package->package_title}}
                            </a>
                        </li>
                        @endforeach
                     

                    </ul>
                </li>



                {{-- <li class="nav-item px-lg-1">
                    <a class="nav-link main-nav-link" href="{{ route('about.us') }}">About</a>
                </li> --}}
                <li class="nav-item px-lg-1">
                    <a class="nav-link main-nav-link" href="{{ route('blog') }}">Blog</a>
                </li>
                <li class="nav-item px-lg-1">
                    <a class="nav-link main-nav-link" href="{{ route('student.review') }}">Reviews</a>
                </li>
                <li class="nav-item px-lg-1">
                    <a class="nav-link main-nav-link" href="{{ route('contact.us') }}">Contact</a>
                </li>


            </ul>

            <!-- Login button - visible on small screens -->

            <div class="d-flex d-lg-none">
                @if (Auth::check())
                    <a href="{{ route('login.page') }}">
                        <button class="btn btn-outline-primary main__btn rounded-pill "
                            type="button">Dashboard</button>
                    </a>
                @else
                    <a href="{{ route('login.page') }}">
                        <button class="btn btn-outline-primary main__btn rounded-pill " type="button">Login /
                            SignUp</button>
                    </a>
                @endif
            </div>
        </div>

        <!-- Login button on the right - visible on larger screens -->
        <div class="d-none d-lg-flex">

            @if (Auth::check())
                <a href="{{ route('login.page') }}">
                    <button class="btn btn-outline-primary main__btn rounded-pill nav-btn-2"
                        type="button">Dashboard</button>
                </a>
            @else
                <a href="{{ route('login.page') }}">
                    <button class="btn btn-outline-primary main__btn rounded-pill nav-btn-2" type="button">Login /
                        SignUp</button>
                </a>
            @endif
        </div>

    </div>
</nav>


<span class="btn-mobile-nav" style="display:none!important">

</span>
