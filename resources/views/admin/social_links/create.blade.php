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
                            @php
                                $isEdit = isset($socialLink);
                            @endphp

                            <form
                                action="{{ $isEdit ? route('social-links.update', $socialLink->id) : route('social-links.store') }}"
                                method="POST" enctype="multipart/form-data">

                                @csrf
                                @if ($isEdit)
                                    @method('PUT')
                                @endif

                                <div class="row pt-6">
                                    <!-- Name -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label for="name" class="required form-label">Name</label>
                                            <input type="text" name="name" class="form-control form-control-solid"
                                                value="{{ old('name', $socialLink->name ?? '') }}"
                                                placeholder="Enter Name" />
                                            @error('name')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Link -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label for="link" class="required form-label">Link</label>
                                            <input type="url" name="link" class="form-control form-control-solid"
                                                value="{{ old('link', $socialLink->link ?? '') }}"
                                                placeholder="https://example.com" />
                                            @error('link')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Icon File -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label class="form-label">Upload Icon Image</label>
                                            <input type="file" name="icon_file"
                                                class="form-control form-control-solid" />
                                            @error('icon_file')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror

                                            @if ($isEdit && $socialLink->icon && file_exists(public_path('storage/' . $socialLink->icon)))
                                                <div class="mt-2">
                                                    <label class="form-label">Current Icon:</label><br>
                                                    <img src="{{ asset('storage/' . $socialLink->icon) }}" alt="Icon"
                                                        width="40" height="40" />
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                               

                                    <!-- Status -->
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="mb-10">
                                            <label for="status" class="required form-label">Status</label>
                                            <select name="status" class="form-select form-select-solid" required>
                                                <option value="1"
                                                    {{ old('status', $socialLink->status ?? 1) == 1 ? 'selected' : '' }}>
                                                    Active</option>
                                                <option value="0"
                                                    {{ old('status', $socialLink->status ?? 1) == 0 ? 'selected' : '' }}>
                                                    Inactive</option>
                                            </select>
                                            @error('status')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-3 m-5">
                                    <button type="submit"
                                        class="btn btn-success">{{ $isEdit ? 'Update' : 'Save' }}</button>
                                    <a href="{{ route('social-links.index') }}" class="btn btn-secondary">Back</a>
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

        function toggleDiv() {
            if (checkbox.checked) {
                divToHide.style.display = 'none';
            } else {
                divToHide.style.display = '';
            }
        }

        // Run on page load to check initial state
        toggleDiv();

        // Run when checkbox changes
        checkbox.addEventListener('change', toggleDiv);
    </script>
@endsection
