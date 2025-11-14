@extends('layouts.admin.master')

@section('admin')
    <style>
        .error {
            color: red;
        }

        .is-invalid {
            border-color: red;
        }

        .is-valid {
            border-color: green;
        }
    </style>

    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading text-dark fw-bold fs-3 my-0">Profile Details</h1>
                </div>
            </div>
        </div>

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card mb-5 mb-xxl-8">
                    <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
                        <div class="card-header cursor-pointer">
                            <div class="card-title m-0">
                                <h3 class="fw-bold m-0">Profile Details</h3>
                            </div>
                            <a href="{{ route('users.index') }}"
                                class="btn btn-sm text-light btn-primary align-self-center">Back</a>
                        </div>

                        @if (Session::has('message'))
                            <div class="text-danger">{{ Session::get('message') }}</div>
                        @endif

                        <div class="card-body p-9">
                            <form id="kt_sign_up_form" method="POST" enctype="multipart/form-data"
                                action="{{ Auth::user()->role == 1 ? route('admin.update.profile', $single_user->id) : route('users.update', $single_user->id) }}">
                                @csrf
                                @method('PUT')

                                @php
                                    $nameUpdatedAt = Auth::user()->name_updated_at
                                        ? \Carbon\Carbon::parse(Auth::user()->name_updated_at)
                                        : null;
                                    $isReadOnly = $nameUpdatedAt && $nameUpdatedAt->diffInDays(now()) <= 30;
                                @endphp

                                {{-- =============================
                                BASIC PROFILE SECTION
                            ============================== --}}
                                <h4 class="mb-4 mt-3 text-primary border-bottom pb-2">Basic Information</h4>
                                <div class="row mb-7">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bolder text-dark fs-6">First Name<span
                                                class="text-danger">*</span></label>
                                        <input id="fname" class="form-control form-control-lg form-control-solid"
                                            type="text" name="first_name" value="{{ $single_user->first_name }}"
                                            {{ $isReadOnly ? 'readonly' : '' }}>
                                        <small class="text-muted">You can change your name once every 30 days.</small>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bolder text-dark fs-6">Last Name<span
                                                class="text-danger">*</span></label>
                                        <input id="lname" class="form-control form-control-lg form-control-solid"
                                            type="text" name="last_name" value="{{ $single_user->last_name }}"
                                            {{ $isReadOnly ? 'readonly' : '' }}>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label class="form-label fw-bolder text-dark fs-6">Email</label>
                                        <input id="email" class="form-control form-control-lg form-control-solid"
                                            type="email" name="email" value="{{ $single_user->email }}" readonly>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label class="form-label fw-bolder text-dark fs-6">Mobile Number<span
                                                class="text-danger">*</span></label>
                                        <input id="phone" class="form-control form-control-lg form-control-solid"
                                            type="number" name="phone" value="{{ $single_user->phone }}">
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label class="form-label fw-bolder text-dark fs-6">Profile Image</label>
                                        <input id="profile_image" class="form-control form-control-lg form-control-solid"
                                            type="file" name="profile_photo_path" accept="image/jpeg,image/png"
                                            onchange="updateFileName(this)">
                                        <small class="text-danger">Max 300KB (jpg, jpeg, png)</small>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label class="form-label fw-bolder text-dark fs-6">Current Image</label><br>
                                        @if ($single_user->profile_photo_path)
                                            <img src="{{ asset('profile-image/' . $single_user->profile_photo_path) }}"
                                                width="120" class="rounded-3">
                                        @else
                                            <img src="{{ asset('assets/images/defaultprofile.jpg') }}" width="120"
                                                class="rounded-3">
                                        @endif
                                    </div>
                                </div>
                              
                                <div class="text-end mt-5">
                                    <button class="btn btn-primary" type="submit">Update</button>
                                </div>
                            </form>
                        </div> {{-- card-body --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =============================
     VALIDATION SCRIPTS
============================== --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function() {
            $("#kt_sign_up_form").validate({
                rules: {
                    first_name: {
                        required: true,
                        minlength: 2
                    },
                    last_name: {
                        required: true,
                        minlength: 2
                    },
                    phone: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15
                    },
                    id_card_name: {
                        required: true
                    },
                    id_card_number: {
                        required: true,
                        digits: true
                    },
                    dob: {
                        required: true
                    },
                    gender: {
                        required: true
                    },
                    city: {
                        required: true
                    },
                    pin_code: {
                        required: true,
                        digits: true
                    },
                    address: {
                        required: true
                    },
                    state: {
                        required: true
                    },
                    profile_photo_path: {
                        extension: "jpg|jpeg|png",
                        filesize: 300000
                    }
                },
                messages: {
                    profile_photo_path: {
                        extension: "Only jpg, jpeg, png allowed",
                        filesize: "File must be under 300 KB"
                    }
                },
                errorClass: "error",
                highlight: function(element) {
                    $(element).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(element) {
                    $(element).addClass('is-valid').removeClass('is-invalid');
                }
            });

            $.validator.addMethod("filesize", function(value, element, maxSize) {
                return this.optional(element) || (element.files[0].size <= maxSize);
            });
        });
    </script>
@endsection
