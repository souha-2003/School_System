@extends('layouts.dashboard')

@section('title', 'Classroom Students & Teachers')

@section('content')
    <div class="container-fluid">
        <a class="btn btn-info mb-4" href="{{ route('dashboard.classrooms.index') }}" class="btn btn-primary mb-3">
            Back
        </a>
<br>
        <h3 class="d-inline-block text-info border-bottom border-info pb-2">
            Students
        </h3>
        <div class="table-responsive mb-5">
            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($classroom->students as $student)
                        <tr>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <h3 class="d-inline-block text-info border-bottom border-info pb-2">
            Teachers
        </h3>

        <div class="table-responsive">
            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($classroom->teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->name }}</td>
                            <td>{{ $teacher->email }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>


@endsection
