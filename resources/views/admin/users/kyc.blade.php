@extends('layouts.admin.master')
@section('admin')
    <style>
        /* Genel stil */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 24px;
            margin: 10px;
        }

        /* Giriş stil */
        .toggle-switch .toggle-input {
            display: none;
        }

        /* Anahtarın stilinin etrafındaki etiketin stil */
        .toggle-switch .toggle-label {
            position: absolute;
            top: 0;
            left: 0;
            width: 40px;
            height: 24px;
            background-color: #2196F3;
            border-radius: 34px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        /* Anahtarın yuvarlak kısmının stil */
        .toggle-switch .toggle-label::before {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            top: 2px;
            left: 2px;
            background-color: #fff;
            box-shadow: 0px 2px 5px 0px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s;
        }

        /* Anahtarın etkin hale gelmesindeki stil değişiklikleri */
        .toggle-switch .toggle-input:checked+.toggle-label {
            background-color: #4CAF50;
        }

        .toggle-switch .toggle-input:checked+.toggle-label::before {
            transform: translateX(16px);
        }

        /* Light tema */
        .toggle-switch.light .toggle-label {
            background-color: #BEBEBE;
        }

        .toggle-switch.light .toggle-input:checked+.toggle-label {
            background-color: #9B9B9B;
        }

        .toggle-switch.light .toggle-input:checked+.toggle-label::before {
            transform: translateX(6px);
        }

        /* Dark tema */
        .toggle-switch.dark .toggle-label {
            background-color: #4B4B4B;
        }

        .toggle-switch.dark .toggle-input:checked+.toggle-label {
            background-color: #717171;
        }

        .toggle-switch.dark .toggle-input:checked+.toggle-label::before {
            transform: translateX(16px);
        }

        #toggle-password {
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1;
            /* Ensure it appears above the input field */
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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0"></h1>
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
                        <li class="breadcrumb-item text-muted">My Profile</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card  mb-2">
                    <div class="card-header cursor-pointer w-100 text-center">
                        <h1 class="d-block m-auto"> <span> <img src="{{ asset('sidebaricon/user.png') }}" alt=""
                                    width="30px" class="mx-3 mb-3">KYC Verification Details</span></h1>

                    </div>
                </div>
                <!--begin::Navbar-->
                <div class="card mb-5 mb-xxl-8">
                    <div class="card-body pt-9 pb-0">
                        <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_1">Profile</a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link " data-bs-toggle="tab" href="#kt_tab_pane_3">Email Update</a>
                            </li> --}}

                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                                <div class="container">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel">
                                        <div class="pt-4">
                                            <div class="col-lg-12 col-xl-12">
                                                <div class="row">

                                                    @if (Auth::user()->is_affiliate == 1 && Auth::user()->kycVerification)
                                                        @php
                                                            $kyc = Auth::user()->kycVerification;
                                                            $idCardNumber = $kyc->id_card_number;
                                                            $formattedIdCardNumber = $idCardNumber
                                                                ? preg_replace(
                                                                    '/^(\d{5})(\d{7})(\d{1})$/',
                                                                    '$1-$2-$3',
                                                                    $idCardNumber,
                                                                )
                                                                : '';
                                                        @endphp

                                                        <div class="col-xl-6 col-sm-12">
                                                            <div class="card-body p-9">
                                                                <div class="row mb-7">
                                                                    <label
                                                                        class="col-lg-4 fw-semibold text-muted">Status</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        @if ($kyc->status == 'pending')
                                                                            <span
                                                                                class="badge bg-warning text-dark">Pending</span>
                                                                        @elseif ($kyc->status == 'active')
                                                                            <span class="badge bg-success">Active</span>
                                                                        @elseif ($kyc->status == 'suspended')
                                                                            <span class="badge bg-danger">Suspended</span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                @if ($kyc->status == 'suspended' && $kyc->note)
                                                                    <div class="row mb-7">
                                                                        <label
                                                                            class="col-lg-4 fw-semibold text-danger">Rejection
                                                                            Reason</label>
                                                                        <div class="col-lg-8 text-end">
                                                                            <span
                                                                                class="fw-bold fs-6 text-danger">{{ $kyc->note }}</span>
                                                                        </div>
                                                                    </div>
                                                                @endif



                                                                <div class="row mb-7">
                                                                    <label class="col-lg-4 fw-semibold text-muted">ID Card
                                                                        Name</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        <span
                                                                            class="fw-bold fs-6 text-gray-800">{{ $kyc->id_card_name }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label class="col-lg-4 fw-semibold text-muted">ID Card
                                                                        Number</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        <span
                                                                            class="fw-bold fs-6 text-gray-800">{{ $formattedIdCardNumber }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label class="col-lg-4 fw-semibold text-muted">Date of
                                                                        Birth</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        <span
                                                                            class="fw-bold fs-6 text-gray-800">{{ $kyc->dob }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label
                                                                        class="col-lg-4 fw-semibold text-muted">Gender</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        <span
                                                                            class="fw-bold fs-6 text-gray-800 text-capitalize">{{ $kyc->gender }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label
                                                                        class="col-lg-4 fw-semibold text-muted">Address</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        <span
                                                                            class="fw-bold fs-6 text-gray-800">{{ $kyc->address }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label
                                                                        class="col-lg-4 fw-semibold text-muted">City</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        <span
                                                                            class="fw-bold fs-6 text-gray-800">{{ $kyc->city }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label
                                                                        class="col-lg-4 fw-semibold text-muted">State</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        <span
                                                                            class="fw-bold fs-6 text-gray-800">{{ $kyc->state }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label class="col-lg-4 fw-semibold text-muted">Postal
                                                                        Code</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        <span
                                                                            class="fw-bold fs-6 text-gray-800">{{ $kyc->pin_code }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label class="col-lg-4 fw-semibold text-muted">ID Card
                                                                        Front</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        @if ($kyc->id_card_front)
                                                                            <a href="{{ asset('storage/' . $kyc->id_card_front) }}"
                                                                                target="_blank">
                                                                                <img src="{{ asset('storage/' . $kyc->id_card_front) }}"
                                                                                    class="img-thumbnail"
                                                                                    style="max-width: 180px;">
                                                                            </a>
                                                                        @else
                                                                            <span class="text-muted">N/A</span>
                                                                        @endif
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-7">
                                                                    <label class="col-lg-4 fw-semibold text-muted">ID Card
                                                                        Back</label>
                                                                    <div class="col-lg-8 text-end">
                                                                        @if ($kyc->id_card_back)
                                                                            <a href="{{ asset('storage/' . $kyc->id_card_back) }}"
                                                                                target="_blank">
                                                                                <img src="{{ asset('storage/' . $kyc->id_card_back) }}"
                                                                                    class="img-thumbnail"
                                                                                    style="max-width: 180px;">
                                                                            </a>
                                                                        @else
                                                                            <span class="text-muted">N/A</span>
                                                                        @endif
                                                                    </div>
                                                                </div>


                                                            </div>
                                                        </div>
                                                    @else
                                                        <!-- ===================== BECOME AFFILIATE SECTION ===================== -->
                                                        <div class="col-xl-6 col-sm-12">
                                                            <div class="card-body p-9 text-center">
                                                                <h4 class="fw-bold text-primary border-bottom pb-2 mb-4">
                                                                    Become an Affiliate</h4>
                                                                <p class="text-muted mb-4">
                                                                    You are not an affiliate yet. Click below to start your
                                                                    affiliate journey.
                                                                </p>
                                                                <a href="{{ route('affiliates.index') }}"
                                                                    class="btn btn-success btn-lg">
                                                                    <i class="bi bi-person-badge me-2"></i> Become an
                                                                    Affiliate
                                                                </a>
                                                            </div>
                                                        </div>
                                                    @endif


                                                    <!-- ===================== EDIT BUTTON ===================== -->
                                                    <div class="col-12 mt-5 text-end">
                                                        @if ((isset($kyc) && $kyc->status === 'suspended' && $kyc->note) || !isset($kyc))
                                                            <a href="{{ route('kyc.edit', ['user' => Auth::user()->id]) }}"
                                                                class="btn btn-primary m-3">
                                                                Edit KYC
                                                            </a>
                                                        @endif




                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!--end::Navbar-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function onClick(element) {
            var modal = document.getElementById("modal01");
            var img = document.getElementById("img01");
            img.src = element.src;
            modal.style.display = "block";

            // Add code here to close the modal when desired.
        }
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success',
                text: '{{ session('success') }}',
                icon: 'success'
            });
        </script>
    @endif

@endsection
