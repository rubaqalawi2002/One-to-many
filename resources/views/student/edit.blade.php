@extends('layout.layout')

@section('content')
    <style>
        .btnn {
            background-color: #13173C;
            color: white;
            border-radius: 8px;
            padding: 10px 10px;
            font-size: 13px;

            text-decoration: none;
            color: inherit;
        }
    </style>
    <div class="container mt-5">

        <div class="card shadow" style="background: transparent;color:white;">

            <div class="card-header">
                <h4 class="m-0">Edit Student</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Student Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Teacher</label>
                        <select name="teacher_id" class="form-control" required>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ $student->teacher_id == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btnn" style="text-decoration: none; color: inherit;">
                        Update
                    </button>
                    <a href="{{ route('students.index') }}" class="btnn"
                        style="text-decoration: none; color: inherit;">Cancel</a>

                </form>

            </div>

        </div>

    </div>
@endsection
