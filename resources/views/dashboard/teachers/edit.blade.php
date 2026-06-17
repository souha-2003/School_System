@extends('layouts.dashboard')

@section('title', 'Edit Teacher')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.teachers.index') }}">Teachers</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.teachers.edit', $teacher->id) }}">{{ $teacher->name }}</a>
    </li>
@endsection

@section('content')

    <div class="container-fluid">

        <a class="btn btn-info mb-3" href="{{ route('dashboard.teachers.index') }}">
            Teachers
        </a>

        <div class="card card-info">

            <div class="card-header">
                <h3 class="card-title">Edit Teacher</h3>
            </div>

            <form method="POST" action="{{ route('dashboard.teachers.update', $teacher->id) }}">

                @csrf
                @method('PUT')

                @include('dashboard.teachers._form')

                <div class="card-footer">
                    <button type="submit" class="btn btn-info">
                        Update
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection
