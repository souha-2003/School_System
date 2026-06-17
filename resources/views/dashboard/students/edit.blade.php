@extends('layouts.dashboard')

@section('title', 'Edit Classroom')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.students.index') }}">Students</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.students.edit', $student->id) }}">{{ $student->name }}</a>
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
                    <form method="post" action="{{ route('dashboard.students.update', $student->id) }}">
                        @csrf
                        @method('PUT')

                        @include('dashboard.students._form')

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
