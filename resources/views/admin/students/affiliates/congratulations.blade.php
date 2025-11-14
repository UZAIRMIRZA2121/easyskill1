@extends('layouts.admin.master')
@section('admin')
<div class="container py-5 text-center">
    <div class="card shadow-lg border-0 p-5">
        <h1 class="text-success fw-bold mb-4">🎉 Congratulations!</h1>
        <h3 class="mb-3">You are now an <span class="text-primary">Official Affiliate</span></h3>

        <p class="lead">
            Well done {{ $user->f_name }}! You’ve successfully completed all modules and tests.
        </p>

        @if($allReports->count())
            <div class="mt-5">
                <h4 class="mb-3">📊 Your Test Performance</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Module</th>
                            <th>Total Questions</th>
                            <th>Correct</th>
                            <th>Score</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allReports as $report)
                            <tr>
                                <td>{{ $report->module_id }}</td>
                                <td>{{ $report->total_questions }}</td>
                                <td>{{ $report->correct_answers }}</td>
                                <td>{{ $report->score }}%</td>
                                <td>
                                    @if($report->status == 'Pass')
                                        <span class="badge bg-success">Pass</span>
                                    @else
                                        <span class="badge bg-danger">Fail</span>
                                    @endif
                                </td>
                                <td>{{ $report->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <a href="{{ route('affiliates.index') }}" class="btn btn-primary mt-4">
            Go to Affiliate Dashboard
        </a>
    </div>
</div>
@endsection
