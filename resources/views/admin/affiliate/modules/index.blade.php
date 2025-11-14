@extends('layouts.admin.master')

@section('admin')
<div class="d-flex flex-column flex-column-fluid">
    <!-- Toolbar -->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                    Modules Management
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
                            <h3 class="fw-bold m-0">Modules</h3>
                        </div>
                        <a href="{{ route('affiliate.modules.create') }}" class="btn btn-sm btn-primary text-light">Add Module</a>
                    </div>

                    <table id="kt_datatable_modules" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Order</th>
                                <th>Videos</th>
                                <th>MCQs</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($modules as $module)
                            <tr>
                                <td>{{ $module->title }}</td>
                                <td>{{ $module->description }}</td>
                                <td>{{ $module->order }}</td>
                                <td>{{ $module->videos->count() }}</td>
                                <td>{{ $module->mcqs->count() }}</td>
                                <td>
                                    <a href="{{ route('affiliate.modules.show', $module->id) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('affiliate.modules.edit', $module->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form id="delete-form-{{ $module->id }}" action="{{ route('affiliate.modules.destroy', $module->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" id="delete-module-{{ $module->id }}" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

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

@push('custom-scripts')
<script>
    $("#kt_datatable_modules").DataTable({
        "language": { "lengthMenu": "Show _MENU_" },
        "dom": "<'row'<'col-sm-6'l><'col-sm-6'f>>" +
               "<'table-responsive'tr>" +
               "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
    });

    const deleteButtons = document.querySelectorAll('[id^="delete-module-"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', e => {
            const moduleId = button.id.split('-')[2];
            e.preventDefault();

            Swal.fire({
                title: 'Delete Module',
                text: 'Are you sure you want to delete this module?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then(result => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + moduleId).submit();
                }
            });
        });
    });
</script>
@endpush
@endsection
