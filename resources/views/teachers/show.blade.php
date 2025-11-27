@extends('layout.layout')
@section('content')

<div class="container mt-5">

    <!-- Teacher Info Card -->
    <div class="card shadow mb-4" style="background: transparent; box-shadow: none;color:white;">
        <div class="card-header">
            <h4 class="m-0">Teacher Details</h4>
        </div>

        <div class="card-body">
            <p><strong>Name:</strong> {{ $teacher->name }}</p>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <!-- Students List Card -->
    <div class="card shadow mb-3" style="background: transparent; box-shadow: none;color:white;">
        <div class="card-header">
            <h5 class="m-0">Students List</h5>
        </div>

        <div class="card-body" >

            @if ($teacher->students->count() == 0)
                <p class="text-muted">No students assigned to this teacher.</p>
            @else

                <table class="table table-bordered table-striped" style="background: transparent; box-shadow: none;color:white;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                           
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($teacher->students as $student)
                            <tr style="color:white">
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->name }}</td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>

            @endif

        </div>
    </div>

</div>


@endsection
