@extends('layouts.admin.master')

@section('admin')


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

                <div class="card mb-2" style="height: auto; padding: 25px;">
                    <h2>Freelancer's Requests</h2>
                    <div class="container">

                        <div class="card-title m-0">
                            <!-- Card title -->
                            <ul class="nav nav-tabs flex-nowrap text-nowrap" role="tablist">
                                <!-- Approved Tab -->
                                <li class="nav-item w-100 me-0 mb-md-2" role="presentation">
                                    <a class="nav-link w-100 btn btn-flex btn-active-light-success d-flex justify-content-center align-items-center {{ Route::currentRouteName() == 'freelancing.approved' ? 'active' : '' }}"
                                        href="{{ route('freelancing.approved') }}"
                                        aria-selected="{{ Route::currentRouteName() == 'freelancing.approved' ? 'true' : 'false' }}"
                                        role="tab">
                                        <span class="svg-icon fs-2"><svg>...</svg></span>
                                        <span class="d-flex flex-column align-items-start text-center">
                                            <span class="fs-4 fw-bold">Approved</span>
                                            <span class="fs-7">Upgraded Users</span>
                                        </span>
                                    </a>
                                </li>
                                <!-- Requests Tab -->
                                <li class="nav-item w-100 me-0 mb-md-2" role="presentation">
                                    <a class="nav-link w-100 btn btn-flex btn-active-light-info d-flex justify-content-center align-items-center {{ Route::currentRouteName() == 'freelancing.requested' ? 'active' : '' }}"
                                        href="{{ route('freelancing.requested') }}"
                                        aria-selected="{{ Route::currentRouteName() == 'freelancing.requested' ? 'true' : 'false' }}"
                                        role="tab">
                                        <span class="svg-icon fs-2"><svg>...</svg></span>
                                        <span class="d-flex flex-column align-items-start text-center">
                                            <span class="fs-4 fw-bold">Requests</span>
                                            <span class="fs-7">Pending Requests</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <table id="kt_datatable_dom_positioning"
                            class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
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
                                @foreach ($freelancers as $freelancer)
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
                                            <!-- View Button -->
                                            <a href="#" class="btn btn-info" data-bs-toggle="modal"
                                                data-bs-target="#viewFreelancerModal{{ $freelancer->id }}">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                            
                                            <!-- Edit Button -->
                                            <a href="#" class="btn btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editFreelancerModal">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                            
                                            <!-- Approve Button -->
                                               <!-- Approve Button -->
                                               @if ($freelancer->status !== 'accepted')
                                               <form action="{{ route('freelancing.accepted', $freelancer->id) }}"
                                                   method="POST" style="display:inline;">
                                                   @csrf
                                                   @method('PUT')
                                                   <button type="submit" class="btn btn-success"
                                                       onclick="return confirm('Are you sure you want to approve this freelancer?')">
                                                       <i class="fa fa-check"></i> Approve
                                                   </button>
                                               </form>
                                           @endif
                                            <!-- Reject Button -->
                                            @if ($freelancer->status !== 'rejected')
                                                <button class="btn btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#rejectFreelancerModal{{ $freelancer->id }}">
                                                    <i class="fa fa-times"></i> Reject
                                                </button>
                                            @endif
                            
                                            <!-- Delete Button -->
                                            <form action="{{ route('Freelancing.destroy', $freelancer->id) }}" method="POST" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-dark"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                            
                                    <!-- Rejection Modal -->
                                    <div class="modal fade" id="rejectFreelancerModal{{ $freelancer->id }}" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="rejectModalLabel">Reject Freelancer</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('freelancing.rejected', $freelancer->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="rejection_note" class="form-label">Rejection Note:</label>
                                                            <textarea name="rejection_note" class="form-control" rows="3" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Reject</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                            
                        </table>

















                    </div>
                </div>

            </div>


        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
    @if (isset($freelancer))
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
                                <button type="submit" class="btn btn-success">Update</button>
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
                text: 'This feature is under development and will be available soon. Stay tuned!',
                confirmButtonText: 'OK'
            });
        }
    </script>
@endsection
