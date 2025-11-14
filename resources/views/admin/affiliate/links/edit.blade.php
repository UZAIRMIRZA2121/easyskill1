@extends('layouts.admin.master')

@section('admin')
    <div class="d-flex flex-column flex-column-fluid">
        <!-- Toolbar -->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                        Edit Video
                    </h1>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card mb-5 mb-xxl-8">
                    <div class="card-body pt-0 pb-0">
                        <div class="card-header cursor-pointer d-flex justify-content-between align-items-center">
                            <div class="card-title m-0">
                                <h3 class="fw-bold m-0">Edit Video</h3>
                            </div>
                            <a href="{{ route('affiliate.links.index') }}"
                                class="btn btn-sm btn-primary text-light">Back</a>
                        </div>
                        @php
                            $video = $affiliateVideo;
                        @endphp
                        <form action="{{ route('affiliate.links.update', $video->id) }}" method="POST" id="video_form">
                            @csrf
                            @method('PUT')
                            <div class="row pt-6">
                                <!-- Module Dropdown -->
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-10">
                                        <label for="module_id" class="form-label">Select Module</label>
                                        <select name="module_id" class="form-control form-control-solid" required>
                                            <option value="">-- Select Module --</option>
                                            @foreach ($modules as $module)
                                                <option value="{{ $module->id }}"
                                                    {{ $video->module_id == $module->id ? 'selected' : '' }}>
                                                    {{ $module->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Title -->
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-10">
                                        <label for="title" class="form-label">Video Title</label>
                                        <input type="text" name="title" class="form-control form-control-solid"
                                            value="{{ old('title', $video->title) }}" required>
                                    </div>
                                </div>

                                <!-- URL -->
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-10">
                                        <label for="url" class="form-label">Video URL</label>
                                        <input type="url" name="url" class="form-control form-control-solid"
                                            value="{{ old('url', $video->url) }}" required>
                                    </div>
                                </div>

                                <!-- Checkbox -->
                                <div class="col-lg-3 col-sm-12">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="is_video" name="_is_video"
                                            {{ $video->_is_video || (!empty($video->duration) && $video->duration > 0) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_video">
                                            _is_video
                                        </label>
                                    </div>
                                </div>

                                <!-- Duration input -->
                                <div class="col-lg-3 col-sm-12">
                                    <div class="mb-10" id="duration_field"
                                        style="{{ $video->_is_video || (!empty($video->duration) && $video->duration > 0) ? '' : 'display:none;' }}">
                                        <label for="duration" class="form-label">Duration</label>
                                        <input type="text" name="duration" class="form-control form-control-solid"
                                            value="{{ old('duration', $video->duration) }}" placeholder="e.g. 10:30">
                                    </div>
                                </div>

                                <script>
                                    document.getElementById('is_video').addEventListener('change', function() {
                                        const durationField = document.getElementById('duration_field');
                                        if (this.checked) {
                                            durationField.style.display = 'block';
                                        } else {
                                            durationField.style.display = 'none';
                                        }
                                    });
                                </script>

                                <!-- Order -->
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-10">
                                        <label for="order" class="form-label">Order</label>
                                        <input type="number" name="order" class="form-control form-control-solid"
                                            value="{{ old('order', $video->order) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="card-header cursor-pointer">
                                <button type="submit"
                                    class="btn btn-md btn-primary text-light align-self-center">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success',
                text: '{{ session('success') }}',
                icon: 'success'
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: 'Error',
                text: '{{ session('error') }}',
                icon: 'error'
            });
        </script>
    @endif
@endsection
