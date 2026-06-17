@extends('layouts.dashboard')

@section('title', 'Classrooms')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.classrooms.create') }}">Classrooms</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.classrooms.index') }}">Create</a>
    </li>
@endsection

@section('content')
    <div class="container-fluid">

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


        <a href="{{ route('dashboard.classrooms.create') }}" class="btn btn-info mb-3">Create Classrooms</a>
        <div class="table-responsive">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        {{-- <th>ID</th> --}}
                        <th>Name</th>
                        <th>Description</th>
                        <th>Capacity</th>
                        <th colspan="3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($classrooms as $item)
                        <tr>
                            {{-- <td>{{ $item->id }}</td> --}}
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->capacity }}</td>

                            <td>
                                <a class="btn btn-info" href="{{ route('dashboard.classrooms.edit', $item->id) }}">
                                    Edit
                                </a>
                            </td>
                            <td>
                                <a class="btn btn-primary" href="{{ route('dashboard.classrooms.show', $item->id) }}">
                                    View
                                </a>
                            </td>

                            <td>
                                <form action="{{ route('dashboard.classrooms.destroy', $item->id) }}" method="POST">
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
    </div>
    {{ $classrooms->links() }}
@endsection



@push('scripts')
    <script>
        document.getElementById('resetBtn').addEventListener('click', function() {
            window.location.href = "{{ route('dashboard.classrooms.index') }}"
        })
    </script>
@endpush
