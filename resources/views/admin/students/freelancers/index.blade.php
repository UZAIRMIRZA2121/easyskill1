@extends('layouts.admin.master')

@section('admin')
    {{-- <style> --}}
    {{--    /* Style for the striped table */ --}}
    {{--    .striped-table { --}}
    {{--        width: 100%; --}}
    {{--        border-collapse: collapse; --}}
    {{--    } --}}

    {{--    .striped-table th{ --}}
    {{--        background-color: #ff6f79; --}}
    {{--    } --}}
    {{--    .striped-table td { --}}
    {{--        padding: 8px; --}}
    {{--        border: 1px solid #ccc; --}}
    {{--    } --}}

    {{--    /* Style for even rows (white) */ --}}
    {{--    .striped-table tr:nth-child(even) { --}}
    {{--        background-color:	#FFB6C1; --}}
    {{--    } --}}

    {{--    /* Style for odd rows (red) */ --}}
    {{--    .striped-table tr:nth-child(odd) { --}}
    {{--        background-color: white; --}}

    {{--    } --}}
    {{-- </style> --}}
    <style>
        .leaderboard {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .profile {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .profile img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid #fff;
            border-radius: 50%;
            object-fit: cover;
            margin: 5px 0;
        }

        .crown {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 32px;

        }

        .gold {
            color: gold !important;
        }

        .silver {
            color: silver !important;
        }

        .bronze {
            color: #cd7f32 !important;
        }

        .winner {
            height: 140px;
        }

        .runner-up {
            height: 120px;
        }

        /* 📱 Mobile Adjustments */
        @media (max-width: 768px) {
            .leaderboard {
                flex-direction: row;
                justify-content: center;
                gap: 10px;
            }

            .profile {
                width: 70px;
                height: 70px;
            }

            .profile img {
                width: 75px;
                height: 75px;
                border-width: 3px;
            }

            .profile i {
                line-height: 0px !important;
            }

            .crown {
                font-size: 20px;
                top: -10px;
            }

            .winner {
                height: 100px;
            }

            .runner-up {
                height: 90px;
            }
        }

        .top-earners {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 20px;
        }

        .winner {
            order: 2;
            /* Center position */
            transform: scale(1.2);
            /* Slightly larger */
        }

        .runner-up-left {
            order: 1;
            /* Left position */
        }

        .runner-up-right {
            order: 3;
            /* Right position */
        }
    </style>



    <style>
        .t_heade {
            background-color: #4d3185;
        }
    </style>

    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <!--begin::Page title-->
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <!--begin::Title-->

                    <!--end::Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1 d-none">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="#" class="text-muted text-hover-primary">Dashboard


                            </a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">Leaderboard</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->

            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">

            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card  mb-2">
                    <div class=" ">
                        <div class="card-header cursor-pointer w-100 text-center">
                            <h1 class="d-block m-auto"> <span>
                                    <img src="{{ asset('freelance.png') }}" alt="" width="40px"
                                        class="mx-3 mb-3">Freelancing</span></h1>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">Instructions:</h3>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Passing Score:</strong> 80%. You need to score 80% or more to pass the test.
                                </li>
                                <li class="list-group-item">
                                    <strong>Certificate:</strong> You can download your course completion certificate only
                                    if
                                    you pass the test.
                                </li>
                                <li class="list-group-item">
                                    <strong>One Attempt Limit:</strong> After completing the test and downloading your
                                    certificate, you will not be able to attempt the test again.
                                </li>
                                <li class="list-group-item">
                                    <strong>Reattempt Policy:</strong> If you fail the test, you will have to wait 2 days
                                    before
                                    attempting the test again.
                                </li>
                                <li class="list-group-item">
                                    <strong>Time Limit:</strong> The time limit for the test is 15 minutes. Be sure to
                                    complete
                                    it within this time.
                                </li>
                                <li class="list-group-item">
                                    <strong>Page Refresh:</strong> Do not refresh the page until you complete the test to
                                    avoid
                                    losing your progress.
                                </li>
                                <li class="list-group-item">
                                    <strong>Warning:</strong> If you refresh the page, your test progress may be lost.
                                    Ensure
                                    that you're ready to take the test before starting.

                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

                <div class="card mb-2" style="height: auto; padding: 25px;">
                    <div class="container">
                        <div class="leaderboard">
                            <div class="d-flex gap-3">
                                <a href="https://www.youtube.com/@skillsider" class="btn btn-success" target="_blank">Get
                                    Trainings</a>
                                <!-- Freelancer Apply Button -->
                                <!-- Coming Soon Button -->

                    
                                @if (!$freelancer)

                                    @if (Auth::user()->package_id ==  4)
                                        <a href="#" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#freelancerModal">
                                            Apply for Freelancer
                                        </a>


                                    @else
                                    <a class="btn btn-secondary" onclick="showComingSoonAlert(event)">
                                        Apply for Freelancing
                                     </a>
                                    @endif
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
                @if (isset($freelancer))
                    <div class="card mb-2" style="height: auto; padding: 25px;">
                        <h2>My Requests</h2>
                        <div class="container">
                            <table class="table table-bordered table-striped mt-3">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td>{{ $freelancer->name }}</td>
                                        <td>{{ $freelancer->email }}</td>
                                        <td>{{ $freelancer->contact_no }}</td>
                                        <td>
                                            @if ($freelancer->status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif ($freelancer->status == 'review')
                                                <span class="badge bg-info text-dark">Review</span>
                                            @elseif ($freelancer->status == 'accepted')
                                                <span class="badge bg-success">Accepted</span>
                                            @elseif ($freelancer->status == 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($freelancer->status) }}</span>
                                            @endif
                                        </td>

                                        <td>


                                            <!-- View Button with Eye Icon -->
                                            <a href="#" class="btn btn-info" data-bs-toggle="modal"
                                                data-bs-target="#viewFreelancerModal{{ $freelancer->id }}">
                                                <i class="fa fa-eye"></i> View
                                            </a>

                                            <!-- Edit Button with Pencil Icon -->
                                            <a href="#" class="btn btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editFreelancerModal">

                                                <i class="fa fa-edit"></i>
                                                @if ($freelancer->status == 'rejected')
                                                    Edit & Apply Again
                                                @else
                                                    Edit
                                                @endif
                                            </a>
                                            <!-- Delete Button with Trash Icon -->
                                            <form action="{{ route('Freelancing.destroy', $freelancer->id) }}"
                                                method="POST" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>


        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
    @if ($freelancer)
        <!-- View Freelancer Modal -->
        <div class="modal fade" id="viewFreelancerModal{{ $freelancer->id }}" tabindex="-1"
            aria-labelledby="viewFreelancerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewFreelancerModalLabel">
                            {{ $freelancer->status == 'rejected' ? 'Request Rejected' : 'Freelancer Details' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            @if ($freelancer->status == 'rejected')
                                <tr>
                                    <th class="text-danger">Reasons </th>
                                    <td class="text-danger">{{ $freelancer->note }}</td>
                                </tr>
                            @else
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $freelancer->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $freelancer->email }}</td>
                                </tr>
                                <tr>
                                    <th>Contact No.</th>
                                    <td>{{ $freelancer->contact_no }}</td>
                                </tr>
                                <tr>
                                    <th>Highest Qualification</th>
                                    <td>{{ $freelancer->highest_qualification }}</td>
                                </tr>
                                <tr>
                                    <th>Resume Link</th>
                                    <td><a href="{{ $freelancer->resume_link }}" target="_blank">View Resume</a></td>
                                </tr>
                                <tr>
                                    <th>Project Link</th>
                                    <td><a href="{{ $freelancer->project_link }}" target="_blank">View Projects</a></td>
                                </tr>
                                <tr>
                                    <th>Skills</th>
                                    <td>{{ $freelancer->skills }}</td>
                                </tr>
                                <tr>
                                    <th>Favorite Course</th>
                                    <td>{{ $freelancer->favorite_course }}</td>
                                </tr>
                                <tr>
                                    <th>Reason for Favorite Course</th>
                                    <td>{{ $freelancer->reason_for_favorite_course }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Edit Freelancer Modal -->
        <div class="modal fade" id="editFreelancerModal" tabindex="-1" aria-labelledby="editFreelancerModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editFreelancerModalLabel">Edit Freelancer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('Freelancing.update', $freelancer->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name"
                                    value="{{ $freelancer->name }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email"
                                    value="{{ $freelancer->email }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="contact_no" class="form-label">Contact No.</label>
                                <input type="text" class="form-control" name="contact_no"
                                    value="{{ $freelancer->contact_no }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="highest_qualification" class="form-label">Highest Qualification</label>
                                <input type="text" class="form-control" name="highest_qualification"
                                    value="{{ $freelancer->highest_qualification }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="resume_link" class="form-label">Resume Link</label>
                                <input type="url" class="form-control" name="resume_link"
                                    value="{{ $freelancer->resume_link }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="project_link" class="form-label">Project Link</label>
                                <input type="url" class="form-control" name="project_link"
                                    value="{{ $freelancer->project_link }}">
                            </div>

                            <div class="mb-3">
                                <label for="skills" class="form-label">Skills</label>
                                <textarea class="form-control" name="skills" required>{{ $freelancer->skills }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="favorite_course" class="form-label">Favorite Course</label>
                                <input type="text" class="form-control" name="favorite_course"
                                    value="{{ $freelancer->favorite_course }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="reason_for_favorite_course" class="form-label">Reason for Favorite
                                    Course</label>
                                <textarea class="form-control" name="reason_for_favorite_course" required>{{ $freelancer->reason_for_favorite_course }}</textarea>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">
                                    @if ($freelancer->status == 'rejected')
                                    Apply Again
                                @else
                                Update
                                @endif
                                    
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif


    <!-- Freelancer Application Modal -->
    <div class="modal fade" id="freelancerModal" tabindex="-1" aria-labelledby="freelancerModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="freelancerModalLabel"> <img src="{{ asset('applyform.png') }}"
                            alt="" width="40px" class="mx-3 mb-3">Apply for Freelancer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('Freelancing.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="contact_no" class="form-label">Contact No.</label>
                            <input type="text" class="form-control" name="contact_no" required>
                        </div>

                        <div class="mb-3">
                            <label for="highest_qualification" class="form-label">Highest Qualification</label>
                            <input type="text" class="form-control" name="highest_qualification" required>
                        </div>

                        <div class="mb-3">
                            <label for="resume_link" class="form-label">Resume Link</label>
                            <input type="url" class="form-control" name="resume_link" required>
                        </div>

                        <div class="mb-3">
                            <label for="project_link" class="form-label">Project Link</label>
                            <input type="url" class="form-control" name="project_link">
                        </div>

                        <div class="mb-3">
                            <label for="skills" class="form-label">Skills</label>
                            <textarea class="form-control" name="skills" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="favorite_course" class="form-label">Favorite Course</label>
                            <input type="text" class="form-control" name="favorite_course" required>
                        </div>

                        <div class="mb-3">
                            <label for="reason_for_favorite_course" class="form-label">Reason for Favorite Course</label>
                            <textarea class="form-control" name="reason_for_favorite_course" required></textarea>
                        </div>
                        <center>
                            <button type="submit" class="btn btn-success  " style="margin-top: 15px;">Submit Requests <i
                                    class="fa-solid fa-arrow-right"></i></button>
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 Scripts -->
    <script>
        function showUpgradeAlert(event) {
            event.preventDefault(); // Prevent default link action
            Swal.fire({
                icon: 'warning',
                title: 'Upgrade Required',
                text: 'Freelancing is only available for Premium Package. Please upgrade your package to access this feature.',
                showCancelButton: true,
                confirmButtonText: 'Upgrade Now',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href =
                    "{{ route('users.package.upgrade.form') }}"; // Change this to your actual upgrade route
                }
            });
        }

        function showComingSoonAlert(event) {
            event.preventDefault(); // Prevent default link action
            Swal.fire({
                icon: 'info',
                title: 'Coming Soon',
                text: 'Please upgrade your package to apply for freelancing opportunities.',
                confirmButtonText: 'OK'
            });
        }
    </script>
@endsection
