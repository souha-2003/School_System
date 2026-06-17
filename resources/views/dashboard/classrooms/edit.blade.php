@extends('layouts.dashboard')

@section('title', 'Edit Student')
@section('breadcrumb')

    <li class="breadcrumb-item"><a href="{{ route('dashboard.classrooms.index') }}">Classroom</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.classrooms.edit', $classroom->id) }}">{{ $classroom->name }}</a>
    </li>
@endsection

@section('content')
    <div class="container-fluid">
        <a class="btn btn-info mb-3" href="{{ route('dashboard.students.index') }}">Students</a>

        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Edit Student</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="post" action="{{ route('dashboard.classrooms.update', $classroom->id) }}">
                        @csrf
                        @method('PUT')

                        @include('dashboard.classrooms._form')

                        <div class="card-footer">
                            <button type="submit" class="btn btn-info">Update</button>
                        </div>
                    </form>
                </div>
                <!-- /.card -->


            </div>

        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
    </div>
@endsection

@push('styles')
@endpush
