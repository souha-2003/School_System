@extends('layouts.dashboard')

@section('title', 'Students')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.students.create') }}">Students</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.students.index') }}">Create</a>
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


    <a href="{{ route('dashboard.students.create') }}" class="btn btn-info mb-3">Create Students</a>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    {{-- <th>ID</th> --}}
                    <th>Name</th>
                    <th>Email</th>
                    <th>Birth date</th>
                    <th>Phone</th>
                    <th>Classroom</th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($students as $item)
                    <tr>
                        {{-- <td>{{ $item->id }}</td> --}}
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->birth_date }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->classroom->name }}</td>

                        <td>
                            <a class="btn btn-info" href="{{ route('dashboard.students.edit', $item->id) }}">
                                Edit
                            </a>
                        </td>

                        <td>
                            <form action="{{ route('dashboard.students.destroy', $item->id) }}" method="POST">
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
    {{ $students->links() }}
@endsection

@push('scripts')
    <script>
        document.getElementById('resetBtn').addEventListener('click', function() {
            window.location.href = "{{ route('dashboard.students.index') }}"
        })
    </script>
@endpush
