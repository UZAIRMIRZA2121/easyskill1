@extends('layouts.admin.master')

@section('admin')
<div class="d-flex flex-column flex-column-fluid">
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
            <div class="page-title">
                <h1 class="fw-bold fs-3">Add MCQ</h1>
            </div>
        </div>
    </div>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div class="container-xxl">
            <div class="card mb-5">
                <div class="card-body">
                    <form action="{{ route('affiliate.mcqs.store') }}" method="POST">
                        @csrf
                        <div class="row pt-6">
                            <div class="col-lg-6 mb-10">
                                <label class="form-label">Select Module</label>
                                <select name="module_id" class="form-control form-control-solid" required>
                                    <option value="">-- Select Module --</option>
                                    @foreach ($modules as $module)
                                        <option value="{{ $module->id }}">{{ $module->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-10">
                                <label class="form-label">Question</label>
                                <textarea name="question" class="form-control form-control-solid" rows="3" required></textarea>
                            </div>

                            <div class="col-lg-6 mb-10">
                                <label class="form-label">Option A</label>
                                <input type="text" name="option_a" class="form-control form-control-solid" required>
                            </div>

                            <div class="col-lg-6 mb-10">
                                <label class="form-label">Option B</label>
                                <input type="text" name="option_b" class="form-control form-control-solid" required>
                            </div>

                            <div class="col-lg-6 mb-10">
                                <label class="form-label">Option C</label>
                                <input type="text" name="option_c" class="form-control form-control-solid">
                            </div>

                            <div class="col-lg-6 mb-10">
                                <label class="form-label">Option D</label>
                                <input type="text" name="option_d" class="form-control form-control-solid">
                            </div>

                            <div class="col-lg-6 mb-10">
                                <label class="form-label">Correct Option</label>
                                <select name="correct_option" class="form-control form-control-solid" required>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('affiliate.mcqs.index') }}" class="btn btn-light">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
