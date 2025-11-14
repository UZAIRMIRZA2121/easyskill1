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


        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card mb-5 mb-xxl-8">
                    <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
                        <div class="card-header cursor-pointer">
                            <div class="card-title m-0">
                                <h3 class="fw-bold m-0">KYC Verification Details</h3>
                            </div>
                            <a href="{{ route('users.index') }}"
                                class="btn btn-sm text-light btn-primary align-self-center">Back</a>
                        </div>

                        @if (Session::has('message'))
                            <div class="text-danger">{{ Session::get('message') }}</div>
                        @endif

                        <div class="card-body p-9">
                            @php
                                $existingKyc = $single_user->kycVerification; // Assuming relation User -> KycVerification
                            @endphp

                            <form id="kt_sign_up_form" method="POST" enctype="multipart/form-data"
                                action="{{ $existingKyc ? route('kyc.update', $existingKyc->id) : route('kyc.store', $single_user->id) }}">
                                @csrf
                                @if ($existingKyc)
                                    @method('PUT')
                                @endif

                                @php
                                    $nameUpdatedAt = Auth::user()->name_updated_at
                                        ? \Carbon\Carbon::parse(Auth::user()->name_updated_at)
                                        : null;
                                    $isReadOnly = $nameUpdatedAt && $nameUpdatedAt->diffInDays(now()) <= 30;
                                @endphp

                                @if (Auth::user()->is_affiliate == 1)
                                    @if (isset($existingKyc) && $existingKyc->status === 'suspended' && $existingKyc->note)
                                        <div class="row mb-7">
                                            <label class="col-lg-4 fw-semibold text-danger">Suspension Reason</label>
                                            <div class="col-lg-8 text-end">
                                                <span class="fw-bold fs-6 text-danger">{{ $existingKyc->note }}</span>
                                            </div>
                                        </div>
                                    @endif



                                    <div class="row mb-7">
                                        <!-- Name on ID Card -->
                                        <div class="col-md-6">
                                            <label class="form-label fw-bolder text-dark fs-6">Name on ID Card <span
                                                    class="text-danger">*</span></label>
                                            <input id="id_card_name" class="form-control form-control-lg form-control-solid"
                                                type="text" name="id_card_name"
                                                value="{{ $existingKyc->id_card_name ?? '' }}" required>
                                        </div>

                                        <!-- ID Card Number -->
                                        <div class="col-md-6">
                                            <label class="form-label fw-bolder text-dark fs-6">ID Card Number <span
                                                    class="text-danger">*</span></label>
                                            <input id="id_card_number"
                                                class="form-control form-control-lg form-control-solid" type="text"
                                                name="id_card_number" value="{{ $existingKyc->id_card_number ?? '' }}"
                                                required>
                                        </div>

                                        <!-- Date of Birth -->
                                        <div class="col-md-6 mt-4">
                                            <label class="form-label fw-bolder text-dark fs-6">Date of Birth <span
                                                    class="text-danger">*</span></label>
                                            <input id="dob" class="form-control form-control-lg form-control-solid"
                                                type="date" name="dob" value="{{ $existingKyc->dob ?? '' }}"
                                                required>
                                        </div>

                                        <!-- Gender -->
                                        <div class="col-md-6 mt-4">
                                            <label class="form-label fw-bolder text-dark fs-6">Gender <span
                                                    class="text-danger">*</span></label>
                                            <div class="d-flex">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="gender"
                                                        id="male" value="male"
                                                        {{ isset($existingKyc) && $existingKyc->gender == 'male' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="male">Male</label>
                                                </div>
                                                <div class="form-check mx-3">
                                                    <input class="form-check-input" type="radio" name="gender"
                                                        id="female" value="female"
                                                        {{ isset($existingKyc) && $existingKyc->gender == 'female' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="female">Female</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- City -->
                                        <div class="col-md-6 mt-4">
                                            <label class="form-label fw-bolder text-dark fs-6">City <span
                                                    class="text-danger">*</span></label>
                                            <input id="city" class="form-control form-control-lg form-control-solid"
                                                type="text" name="city" value="{{ $existingKyc->city ?? '' }}"
                                                required>
                                        </div>

                                        <!-- Post Code -->
                                        <div class="col-md-6 mt-4">
                                            <label class="form-label fw-bolder text-dark fs-6">Post Code <span
                                                    class="text-danger">*</span></label>
                                            <input id="pin_code" class="form-control form-control-lg form-control-solid"
                                                type="text" name="pin_code" value="{{ $existingKyc->pin_code ?? '' }}"
                                                required>
                                        </div>

                                        <!-- State -->
                                        <div class="col-md-6 mt-4">
                                            <label class="form-label fw-bolder text-dark fs-6">Select State <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid" name="state"
                                                data-control="select2" required>
                                                <option value="">Select State</option>
                                                @foreach (['Punjab', 'Sindh', 'KPK', 'Balouchistan', 'Azad Kashmir', 'Gilgit Bultistan'] as $state)
                                                    <option value="{{ $state }}"
                                                        {{ isset($existingKyc) && $existingKyc->state == $state ? 'selected' : '' }}>
                                                        {{ $state }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 mt-4">

                                        </div>


                                        <!-- ID Card Front -->
                                        <div class="col-md-6 mt-4">
                                            <label class="form-label fw-bolder text-dark fs-6">ID Card Front Image <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" name="id_card_front"
                                                class="form-control form-control-lg form-control-solid" accept="image/*">
                                            @if ($existingKyc && $existingKyc->id_card_front)
                                                <div class="mt-2">
                                                    <img src="{{ asset('storage/' . $existingKyc->id_card_front) }}"
                                                        alt="ID Card Front" class="img-thumbnail"
                                                        style="max-height: 150px;">
                                                </div>
                                            @endif
                                        </div>

                                        <!-- ID Card Back -->
                                        <div class="col-md-6 mt-4">
                                            <label class="form-label fw-bolder text-dark fs-6">ID Card Back Image <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" name="id_card_back"
                                                class="form-control form-control-lg form-control-solid" accept="image/*">
                                            @if ($existingKyc && $existingKyc->id_card_back)
                                                <div class="mt-2">
                                                    <img src="{{ asset('storage/' . $existingKyc->id_card_back) }}"
                                                        alt="ID Card Back" class="img-thumbnail"
                                                        style="max-height: 150px;">
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Address -->
                                        <div class="col-md-12 mt-4">
                                            <label class="form-label fw-bolder text-dark fs-6">Address <span
                                                    class="text-danger">*</span></label>
                                            <textarea id="address" class="form-control form-control-lg form-control-solid" name="address" rows="3"
                                                required>{{ $existingKyc->address ?? '' }}</textarea>
                                        </div>
                                    </div>
                                @endif

                                <div class="text-end mt-5">
                                    <button class="btn btn-primary"
                                        type="submit">{{ $existingKyc ? 'Update' : 'Submit' }}</button>
                                </div>
                            </form>

                        </div> {{-- card-body --}}
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
