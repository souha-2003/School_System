@extends('layouts.dashboard')

@section('title', 'Teachers')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.classrooms.create') }}">Classrooms</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.classrooms.index') }}">Create</a>
    </li>
@endsection

@section('content')
    {{-- Component --}}
    <x-flash-message />


    {{-- Filter --}}
    <form action="{{ URL::current() }}" method="get" class="row g-3 mb-3 align-items-start">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Search by name"
                value="{{ request()->query('name') }}">
        </div>

        <button type="submit" class="ml-2 btn btn-info mt-2 mt-md-0">
            Search
        </button>

        <button type="reset" id="resetBtn" class="btn btn-danger mx-2 mt-2 mt-md-0">
            Reset
        </button>
    </form>


    <a href="{{ route('dashboard.teachers.create') }}" class="btn btn-info mb-3">
        Create Teacher
    </a>
    <div class="table-responsive">

        <table class="table table-bordered">

            <thead>
                <tr>
                    {{-- <th>ID</th> --}}
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Specialization</th>
                    <th>Classroom</th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($teachers as $item)
                    <tr>

                        {{-- <td>{{ $item->id }}</td> --}}
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->specialization }}</td>
                        <td>{{ $item->classroom->name }}</td>

                        <td>
                            <a class="btn btn-info" href="{{ route('dashboard.teachers.edit', $item->id) }}">
                                Edit
                            </a>
                        </td>

                        <td>
                            <form action="{{ route('dashboard.teachers.destroy', $item->id) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Delete
                                </button>

                            </form>
                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>
    {{ $teachers->links() }}

@endsection




@push('scripts')
    <script>
        document.getElementById('resetBtn').addEventListener('click', function() {
            window.location.href = "{{ route('dashboard.classrooms.index') }}"
        })
    </script>
@endpush
