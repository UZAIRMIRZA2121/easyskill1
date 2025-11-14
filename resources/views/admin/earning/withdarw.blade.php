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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Earning
                    </h1>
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
                        <li class="breadcrumb-item text-muted">Earning</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <li class="breadcrumb-item text-muted">Withdraw</li>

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
                <!--begin::Navbar-->
                <div class="card mb-5 mb-xxl-8">
                    <div class="card-body pt-0  pb-0">
                        <div class="card-header cursor-pointer">
                            <!--begin::Card title-->
                            <div class="card-title m-0">
                                <h3 class="fw-bold ">Withdraw</h3>
                            </div>
                            <!--end::Card title-->
                            <!--begin::Action-->
                            <a href="{{ route('earnings.index') }}"
                                class="btn btn-sm text-light btn-primary align-self-center">Back</a>
                            <!--end::Action-->

                        </div>

                        <div>
                            <form class="Course_form form w-100" novalidate="novalidate" id="kt_sign_up_form" method="POST"
                                enctype="multipart/form-data" action="{{ route('earnings.update', $std_id) }}">

                                @csrf
                                @method('PUT')
                                <div class="row pt-6">
                                    <!-- ==================== PAYMENT METHOD START ==================== -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <div class="card card-flush h-xl-80" style="background-color: #f8f5ff">
                                                <div class="card-body text-center pt-5">
                                                    <div class="d-flex justify-content-center btn-active-light-success">
                                                        <div>
                                                            <span class="d-block h4 text-gray-800">Account Name</span>
                                                            <div class="fs-2 fw-bolder mt-4">
                                                                {{ $payment_method->account_name }}</div>
                                                            <input type="hidden" name="payment_method_id"
                                                                value="{{ $payment_method->id }}">
                                                        </div>
                                                        <div class="ms-md-5">
                                                            <img src="{{ asset('assets/images/hand.png') }}" class="mt-3"
                                                                alt="" height="60">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ==================== REQUESTING AMOUNT DISPLAY ==================== -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <div class="card card-flush h-xl-80" style="background-color: #f8f5ff">
                                                <div class="card-body text-center pt-5">
                                                    <div class="d-flex justify-content-center">
                                                        <div>
                                                            <span class="d-block h4 text-gray-800">Available Balance</span>
                                                            <div class="fs-2 fw-bolder mt-4" data-kt-countup="true"
                                                                data-kt-countup-value="{{ $earnings }}"
                                                                data-kt-countup-prefix="Rs ">
                                                                0
                                                            </div>
                                                        </div>
                                                        <div class="ms-md-5">
                                                            <img src="{{ asset('assets/images/cash.png') }}" class="mt-3"
                                                                alt="" height="60">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ==================== ACCOUNT NUMBER ==================== -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <div class="card card-flush h-xl-80" style="background-color: #f8f5ff">
                                                <div class="card-body text-center pt-5">
                                                    <div class="d-flex justify-content-center btn-active-light-success">
                                                        <div>
                                                            <span class="d-block h4 text-gray-800">Account Number</span>
                                                            <div class="fs-2 fw-bolder mt-4">
                                                                {{ $payment_method->account_number }}</div>
                                                            <input type="hidden" name="payment_method_id"
                                                                value="{{ $payment_method->id }}">
                                                        </div>
                                                        <div class="ms-md-5">
                                                            <img src="{{ asset('assets/images/gift-box.png') }}"
                                                                class="mt-3" alt="" height="60">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ==================== BANK NAME ==================== -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <div class="card card-flush h-xl-80" style="background-color: #f8f5ff">
                                                <div class="card-body text-center pt-5">
                                                    <div class="d-flex justify-content-center btn-active-light-success">
                                                        <div>
                                                            <span class="d-block h4 text-gray-800">Bank Name</span>
                                                            <div class="fs-2 fw-bolder mt-4">{{ $payment_method->bank }}
                                                            </div>
                                                            <input type="hidden" name="payment_method_id"
                                                                value="{{ $payment_method->id }}">
                                                        </div>
                                                        <div class="ms-md-5">
                                                            <img src="{{ asset('assets/images/gift-box.png') }}"
                                                                class="mt-3" alt="" height="60">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ==================== WITHDRAWAL AMOUNT INPUT ==================== -->
                                    <div class="col-lg-12 col-sm-12">
                                        <div class="mb-10">
                                            <label for="withdraw_amount" class="form-label fw-bold fs-5">Enter Withdraw
                                                Amount</label>
                                            <input type="number" class="form-control form-control-lg"
                                                id="withdraw_amount" name="withdraw_amount"
                                                placeholder="Enter amount to withdraw" min="1"
                                                max="{{ $earnings }}" required>
                                            <div class="form-text">You can withdraw up to Rs {{ $earnings }}</div>
                                            <div class="mt-2 fw-bold" id="remaining_amount_text"></div>
                                        </div>
                                    </div>

                                    <!-- ==================== SUBMIT BUTTON ==================== -->
                                    <div class="card-header cursor-pointer">
                                        <button type="submit" id="save_btn"
                                            class="btn btn-sm text-light btn-primary align-self-center">
                                            Request Withdraw
                                        </button>
                                    </div>
                            </form>

                        </div>
                    </div>
                </div>
                <!--end::Navbar-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const totalEarnings = {{ $earnings }};
            const withdrawInput = document.getElementById('withdraw_amount');
            const remainingText = document.getElementById('remaining_amount_text');
            const saveBtn = document.getElementById('save_btn');

            withdrawInput.addEventListener('keyup', function() {
                const withdrawValue = parseFloat(this.value) || 0;
                const remaining = totalEarnings - withdrawValue;

                if (remaining < 0) {
                    // Show red error text
                    remainingText.classList.remove('text-success');
                    remainingText.classList.add('text-danger');
                    remainingText.innerText = 'Amount exceeds available balance!';
                    saveBtn.disabled = true;
                } else {
                    // Show green remaining amount
                    remainingText.classList.remove('text-danger');
                    remainingText.classList.add('text-success');
                    remainingText.innerText = 'Remaining Balance: Rs ' + remaining.toLocaleString();
                    saveBtn.disabled = false;
                }
            });
        });
    </script>
@endsection
