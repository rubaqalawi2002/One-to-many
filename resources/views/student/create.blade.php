@extends('layout.layout')


@section('content')
    <div class="container mt-5">

        <div class="card shadow" style="background: transparent;color:white;">

            <div class="card-header" style="background: transparent;color:white;">
                <h4 class="m-0">Add Student</h4>
            </div>

            <div class="card-body" style="background: transparent;color:white;">

                <form action="{{ route('students.store') }}" method="POST" style="background: transparent;color:white;">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Student Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter student name" required>
                    </div>

                  
                    <div class="mb-3">
                        <label class="form-label">Select Teacher</label>
                        <select name="teacher_id" class="form-control" required>
                            <option value="">-- Choose Teacher --</option>

                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}">
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn btn-primary">Save</button>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>

                </form>

            </div>

        </div>

    </div>
@endsection
