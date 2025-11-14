@extends('layouts.admin.master')

@section('admin')
<div class="d-flex flex-column flex-column-fluid">
    <!-- Toolbar -->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                    Module Management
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
                            <h3 class="fw-bold m-0">Add Module</h3>
                        </div>
                        <a href="{{ route('affiliate.modules.index') }}" class="btn btn-sm btn-primary text-light">Back</a>
                    </div>

                    <form action="{{ route('affiliate.modules.store') }}" method="POST" id="module_form">
                        @csrf
                        <div class="row pt-6">
                            <div class="col-lg-6 col-sm-12">
                                <div class="mb-10">
                                    <label for="title" class="form-label">Module Title</label>
                                    <input type="text" name="title" class="form-control form-control-solid" required>
                                </div>
                            </div>

                            <div class="col-lg-6 col-sm-12">
                                <div class="mb-10">
                                    <label for="order" class="form-label">Order</label>
                                    <input type="number" name="order" class="form-control form-control-solid" value="0">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="mb-10">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="desc" class="form-control form-control-solid" rows="5"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="card-header cursor-pointer">
                            <button type="submit" class="btn btn-md btn-primary text-light align-self-center">Save</button>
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

<!-- Optional: WYSIWYG editor for description -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    var quill = new Quill('#desc', {
        theme: 'snow'
    });

    document.querySelector('#module_form').onsubmit = function() {
        document.querySelector('#desc').value = quill.root.innerHTML;
    };
</script>
@endsection
