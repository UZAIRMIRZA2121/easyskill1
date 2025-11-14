@extends('layouts.student.master')
@section('main')
    @php
        $courses = App\Models\Courses::all();

    @endphp
    <!-- Main Body - Start
          ================================================== -->
    <main class="page_content">

    </main>
    <!-- Main Body - End
          ================================================== -->
@endsection
