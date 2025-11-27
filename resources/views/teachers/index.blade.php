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

        <div class="card shadow " style="background: transparent; box-shadow: none;color:white;">
            <div class="card-header d-flex justify-content-between align-items-center" style="background: transparent;">
                <h4 class="m-0">Teachers</h4>
                <a href="{{ route('teachers.create') }}" class="btnn " style="text-decoration: none; color: inherit;">Add
                    Teacher</a>
            </div>

            <div class="card-body" style="background: transparent;">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif



                <input type="text" id="searchInput" onkeyup="searchStudent()" placeholder="Search Student Name..."
                    class="form-control w-25 mb-3"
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


                <table class="table table-bordered table-striped" style="background: transparent; color:white">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Teacher Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody  id="studentsTableBody">
                        @foreach ($teachers as $teacher)
                            <tr style="color: white">
                                <td>{{ $teacher->id }}</td>
                                <td>{{ $teacher->name }}</td>
                                <td>
                                    <a href="{{ route('teachers.show', $teacher->id) }}" class="btnn "
                                        style="text-decoration: none; color: inherit;">Show</a>
                                    <a href="{{ route('teachers.edit', $teacher->id) }}" class="btnn"
                                        style="text-decoration: none; color: inherit;">Edit</a>
                                    <a href="{{ route('teachers.destroy', $teacher->id) }}"
                                        class="btnn"style="text-decoration: none; color: inherit;"
                                        onclick="return confirm('Are you sure you want to delete this teacher?')">
                                        Delete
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
        url: "{{ route('teachers.search') }}",
        type: "GET",
        data: { query: query },
        success: function(response) {

            let rows = "";

            response.forEach(teacher => {
                rows += `
                    <tr style="color:white">
                        <td>${teacher.id}</td>
                        <td>${teacher.name}</td>

                        <td>
                            <a href="/teachers/${teacher.id}" class="btnn">Show</a>
                            <a href="/teachers/${teacher.id}/edit" class="btnn">Edit</a>
                            <a href="/teachers/${teacher.id}/delete" class="btnn"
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
