@extends('layouts.dashboard')

@section('title', 'Create Teacher')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.teachers.create') }}">Create</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.teachers.index') }}">Teachers</a>
    </li>
@endsection

@section('content')

    <div class="container-fluid">

        <a class="btn btn-info mb-3" href="{{ route('dashboard.teachers.index') }}">
            Teachers
        </a>

        <div class="card card-info">

            <div class="card-header">
                <h3 class="card-title">Create Teacher</h3>
            </div>

            <form method="POST" action="{{ route('dashboard.teachers.store') }}">

                @csrf

                @include('dashboard.teachers._form')

                <div class="card-footer">
                    <button type="submit" class="btn btn-info">
                        Save
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection
