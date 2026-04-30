@extends('layouts.app')

@section('content')
<h2 class="mb-3">Student Details</h2>

<div class="card">
    <div class="card-body">
        <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
        <p><strong>Full Name:</strong> {{ $student->full_name }}</p>
        <p><strong>Course:</strong> {{ $student->course }}</p>
        <p><strong>Year Level:</strong> {{ $student->year_level }}</p>
        <p><strong>Email Address:</strong> {{ $student->email }}</p>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection