@extends('layout.layout')

@section('content')

<div style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div class="card shadow mb-4" style="background: transparent; color: white; width: 400px;">
        <div class="card-header">
            <h4 class="m-0">Student Details</h4>
        </div>

        <div class="card-body">
            <p><strong>Student Name:</strong> {{ $student->name }}</p>
           
            <p><strong>Teacher:</strong> {{ $student->teacher->name }}</p>

            <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">Back</a>
        </div>
    </div>
</div>


@endsection
