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
        {{ app()->getLocale() }}


        <div class="card shadow" style="background: transparent; box-shadow: none;color:white;">

            <div class="card-header d-flex justify-content-between align-items-center">

                  <div class="d-flex gap-2">
                <a href="{{ route('change.lang', 'ar') }}" class="btnn" style="text-decoration:none;color:white;">AR</a>
                <a href="{{ route('change.lang', 'en') }}" class="btnn" style="text-decoration:none;color:white;">EN</a>
            </div>

                <h4 class="m-0">{{ __('messages.students') }}
                </h4>
                <a href="{{ route('students.create') }}" class="btnn " style="text-decoration: none; color: inherit;">
                    {{ __('messages.add_student') }}
                </a>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <input type="text" id="searchInput" onkeyup="searchStudent()"
                    placeholder="{{ __('messages.search_placeholder') }}" class="form-control w-25 mb-3"
                    style="
           background: transparent;
           border: 1px solid #ffffff88;
           color: white;
           padding: 10px;
           border-radius: 6px;
           outline: none !important;
           box-shadow: none !important;
       "
                    onfocus="this.style.outline='none'; this.style.boxShadow='none';">

                <table
                    class="table table-bordered table-striped mt-3"style="background: transparent; box-shadow: none;color:white;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>{{ __('messages.student_name') }}</th>

                            <th>{{ __('messages.teacher') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>

                    <tbody id="studentsTableBody">
                        @foreach ($students as $student)
                            <tr style="color:white">
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->name }}</td>

                                <td>{{ $student->teacher->name }}</td>

                                <td>
                                    <a href="{{ route('students.show', $student->id) }}" class="btnn "
                                        style="text-decoration: none; color: inherit;"> {{ __('messages.show') }}</a>

                                    <a href="{{ route('students.edit', $student->id) }}" class="btnn "
                                        style="text-decoration: none; color: inherit;">{{ __('messages.edit') }}</a>

                                    <a href="{{ route('students.destroy', $student->id) }}" class="btnn "
                                        style="text-decoration: none; color: inherit;"
                                        onclick="return confirm('Are you sure you want to delete this student?')">
                                        {{ __('messages.delete') }}
                                    </a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection



@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function searchStudent() {
            let query = $('#searchInput').val();

            $.ajax({
                url: "{{ route('students.search') }}",
                type: "GET",
                data: {
                    query: query
                },
                success: function(response) {

                    let rows = "";

                    response.forEach(student => {
                        rows += `
                    <tr style="color:white">
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.teacher_name}</td>

                        <td>
                            <a href="/students/${student.id}" class="btnn">Show</a>
                            <a href="/students/${student.id}/edit" class="btnn">Edit</a>
                            <a href="/students/${student.id}/delete" class="btnn"
                               onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                `;
                    });

                    $("#studentsTableBody").html(rows);
                }
            });
        }
    </script>
@endsection
