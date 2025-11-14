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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Coupon
                        Management</h1>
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
                        <li class="breadcrumb-item text-muted">Add Coupen</li>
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
                <!--begin::Navbar-->
                <div class="card mb-5 mb-xxl-8">
                    <div class="card-body pt-0  pb-0">
                        <div class="card-header cursor-pointer">
                            <!--begin::Card title-->
                            <div class="card-title m-0">
                                <h3 class="fw-bold ">Add Coupen</h3>
                            </div>
                            <!--end::Card title-->
                            <!--begin::Action-->
                            <a href="{{ route('packages.index') }}"
                                class="btn btn-sm text-light btn-primary align-self-center">Back</a>
                            <!--end::Action-->

                        </div>

                        <div>
                            <form class="package_form form w-100" novalidate="novalidate" id="kt_sign_up_form"
                                method="POST" enctype="multipart/form-data" action="{{ route('coupons.store') }}">
                                @csrf
                                <div class="row pt-6">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label for="coupen_code" class="required form-label">Coupon Name</label>
                                            <input type="text" name="name" class="form-control form-control-solid"
                                                value="{{ old('name') }}" placeholder="Coupon Code" />
                                            @error('name')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label for="coupen_code" class="required form-label">Coupon Code</label>
                                            <input type="text" name="code" class="form-control form-control-solid"
                                                value="{{ old('code') }}" placeholder="Coupon Code" />
                                            @error('code')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label for="percentage" class="required form-label">Percentage (%)</label>
                                            <input type="number" name="percentage" class="form-control form-control-solid"
                                                placeholder="Percentage" required value="{{ old('percentage') }}" />
                                            @error('percentage')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Start Date -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label for="start_date" class="form-label">Start Date</label>
                                            <input type="date" name="start_date" class="form-control form-control-solid"
                                                value="{{ old('start_date') }}" />
                                            @error('start_date')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- End Date -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label for="end_date" class="form-label">End Date</label>
                                            <input type="date" name="end_date" class="form-control form-control-solid"
                                                value="{{ old('end_date') }}" />
                                            @error('end_date')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10 mt-10">
                                            <input type="checkbox" name="is_update" id="is_update" class="form-check-input"
                                                value="1"
                                                {{ old('is_update', $coupon->is_update ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_update">Is Update</label>

                                            @error('is_update')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12">
                                        <div class="mb-10">
                                            <label class="required form-label">All Packages</label>
                                            <div class="form-check d-flex flex-row">
                                                <!-- Loop through all packages and create a checkbox for each one -->
                                                @foreach ($all_packages as $package)
                                                    <div class="form-check mt-3">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="all_packages[]"
                                                            value="{{ json_encode(['id' => $package->id, 'price' => $package->price]) }}"
                                                            id="package_{{ $package->id }}"
                                                            {{ in_array(json_encode(['id' => $package->id, 'price' => $package->price]), old('all_packages', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                            for="package_{{ $package->id }}">
                                                            {{ $package->package_title }}
                                                        </label>
                                                        <input type="number"
                                                            name="discounted_amount[{{ $package->id }}]"
                                                            id="amount_{{ $package->id }}"
                                                            class="form-control form-control-solid" placeholder="Amount"
                                                            value="{{ json_encode(['id' => $package->id, 'price' => $package->price]) }}" />
                                                    </div>
                                                @endforeach
                                            </div>
                                            @error('all_packages')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Amount Input for each Package -->




                                    <hr>

                                    <div class="col-lg-12 col-sm-12" id="hideIfChecked">

                                        @foreach ($all_packages as $package_seller)
                                            <div class="mb-5">
                                                {{-- Seller Title --}}
                                                <label class="form-label fw-bold fs-5 mb-3">
                                                    Seller: {{ $package_seller->package_title }}
                                                </label>

                                                <div class="row">
                                                    @foreach ($all_packages as $package_buyer)
                                                        <div class="col-lg-2 col-sm-6 mb-3">
                                                            <div>
                                                                {{-- Buyer Title --}}
                                                                <label
                                                                    class="required form-label">{{ $package_buyer->package_title }}</label>

                                                                {{-- Input for Amount --}}
                                                                <input type="number"
                                                                    name="amount[{{ $package_seller->id }}][{{ $package_buyer->id }}]"
                                                                    id="amount_{{ $package_seller->id }}_{{ $package_buyer->id }}"
                                                                    class="form-control form-control-solid"
                                                                    placeholder="Amount"
                                                                    value="{{ old('amount.' . $package_seller->id . '.' . $package_buyer->id) }}" />
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <hr>
                                            </div>
                                        @endforeach

                                    </div>
                                    <div class="col-lg-12 col-sm-12" id="showIfChecked">
                                        @foreach ($all_packages as $package_seller)
                                            @if ($package_seller->id < 5)
                                                <div class="mb-5">
                                                    {{-- Seller Title --}}
                                                    <label class="form-label fw-bold fs-5 mb-3">
                                                        Seller: {{ $package_seller->package_title }}
                                                    </label>

                                                    <div class="row">
                                                        @foreach ($all_packages as $package_buyer)
                                                            @if ($package_buyer->id > $package_seller->id)
                                                               
                                                                @php
                                                                    $prices = [];
                                                                    if (!empty($package->update_price)) {
                                                                        $prices = json_decode(
                                                                            $package->update_price,
                                                                            true,
                                                                        );
                                                                    }
                                                                @endphp

                                                                <div class="col-md-3 col-sm-6 mb-3">
                                                                    <div>
                                                                        {{-- Buyer Title --}}
                                                                        <label class="required form-label">
                                                                            {{ $package_buyer->package_title }}
                                                                        </label>

                                                                        {{-- Input for Amount --}}
                                                                        <input type="number"
                                                                            name="amount[{{ $package_seller->id }}][{{ $package_buyer->id }}]"
                                                                            id="amount_{{ $package_seller->id }}_{{ $package_buyer->id }}"
                                                                            class="form-control form-control-solid"
                                                                            placeholder="Amount"
                                                                            value="{{ old('amount.' . $package_seller->id . '.' . $package_buyer->id, $prices[$package_buyer->id] ?? '') }}" />
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>

                                                    <hr>
                                                </div>
                                            @endif
                                        @endforeach

                                    </div>

                                </div>

                                <div class="card-header cursor-pointer">
                                    <div class="card-title m-0"></div>
                                    <button type="submit" id="save_btn"
                                        class="btn btn-sm text-light btn-primary align-self-center mb-5 mt-20">Save</button>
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
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success',
                text: '{{ session('success') }}',
                icon: 'success'
            });
        </script>
    @endif
    <script>
        const checkbox = document.getElementById('is_update');
        const divToHide = document.getElementById('hideIfChecked');
        const divToShow = document.getElementById('showIfChecked');

        function toggleDiv() {
            if (checkbox.checked) {
                divToHide.style.display = 'none';
                divToShow.style.display = 'block'; // Use 'block' or 'flex' if needed
            } else {
                divToHide.style.display = 'block';
                divToShow.style.display = 'none';
            }
        }

        // Run on page load to check initial state
        toggleDiv();

        // Run when checkbox changes
        checkbox.addEventListener('change', toggleDiv);
    </script>
@endsection
