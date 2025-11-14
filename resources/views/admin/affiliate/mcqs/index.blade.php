@extends('layouts.admin.master')

@section('admin')
    <div class="d-flex flex-column flex-column-fluid">
        <!-- Toolbar -->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                        MCQs Management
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
                                <h3 class="fw-bold m-0">MCQs</h3>
                            </div>
                            <a href="{{ route('affiliate.mcqs.create') }}" class="btn btn-sm btn-primary text-light">Add
                                MCQ</a>
                        </div>

                        <div class="accordion" id="mcqAccordion">
                            @foreach ($modules as $module)
                                <div class="accordion-item mb-3 border rounded">
                                    <h2 class="accordion-header" id="heading-{{ $module->id }}">
                                        <button
                                            class="accordion-button collapsed fw-bold d-flex justify-content-between align-items-center"
                                            type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $module->id }}" aria-expanded="false"
                                            aria-controls="collapse-{{ $module->id }}">

                                            <span>{{ $module->title }}</span>
                                            <span class="badge bg-primary rounded-pill ms-2">
                                                {{ $module->mcqs->count() }}
                                            </span>
                                        </button>

                                    </h2>
                                    <div id="collapse-{{ $module->id }}" class="accordion-collapse collapse"
                                        aria-labelledby="heading-{{ $module->id }}" data-bs-parent="#mcqAccordion">
                                        <div class="accordion-body p-0">
                                            <table
                                                class="table table-striped table-row-bordered gy-5 gs-7 border rounded mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Question</th>
                                                        <th>Correct Option</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($mcqs->where('module_id', $module->id) as $mcq)
                                                        <tr>
                                                            <td>{{ $mcq->question }}</td>
                                                            <td>{{ $mcq->correct_option }}</td>
                                                            <td>
                                                                <a href="{{ route('affiliate.mcqs.show', $mcq->id) }}"
                                                                    class="btn btn-info btn-sm">View</a>
                                                                <a href="{{ route('affiliate.mcqs.edit', $mcq->id) }}"
                                                                    class="btn btn-warning btn-sm">Edit</a>
                                                                <form id="delete-form-{{ $mcq->id }}"
                                                                    action="{{ route('affiliate.mcqs.destroy', $mcq->id) }}"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        id="delete-mcq-{{ $mcq->id }}"
                                                                        class="btn btn-danger btn-sm">Delete</button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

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
            const deleteButtons = document.querySelectorAll('[id^="delete-mcq-"]');
            deleteButtons.forEach(button => {
                button.addEventListener('click', e => {
                    const mcqId = button.id.split('-')[2];
                    e.preventDefault();

                    Swal.fire({
                        title: 'Delete MCQ',
                        text: 'Are you sure you want to delete this MCQ?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Delete',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6'
                    }).then(result => {
                        if (result.isConfirmed) {
                            document.getElementById('delete-form-' + mcqId).submit();
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
