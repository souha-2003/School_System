@extends('layouts.dashboard')

@section('title', 'Create Classroom')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.classrooms.create') }}">Create</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.classrooms.index') }}">Classrooms</a>
    </li>
@endsection

@section('content')
    @if ($errors->any())
        <ul class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    @endif
    <div class="container-fluid">
        <a class="btn btn-info mb-3" href="{{ route('dashboard.classrooms.index') }}">Classrooms</a>

        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Create Classroom</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="post" action="{{ route('dashboard.classrooms.store') }}">
                        @csrf

                        @include('dashboard.classrooms._form')

                        <div class="card-footer">
                            <button type="submit" class="btn btn-info">Send</button>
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
