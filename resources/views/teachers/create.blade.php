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
                <h4 class="m-0">Add Teacher</h4>
            </div>

            <div class="card-body" style="background: transparent;color:white">

                <form action="{{ route('teachers.store') }}" method="POST"
                    style="background: transparent; box-shadow: none;color:white;">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Teacher Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter teacher name" required>
                    </div>
                    <button class="btnn" style="text-decoration: none; color: inherit;">
                        Save
                    </button>
                    {{-- <button class="" ></button> --}}
                    <a href="{{ route('teachers.index') }}"class="btnn"
                        style="text-decoration: none; color: inherit;">Cancel</a>

                </form>

            </div>
        </div>

    </div>
@endsection
