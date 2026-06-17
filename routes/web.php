<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Dashboard\ClassroomController;
use App\Http\Controllers\Dashboard\StudentController;
use App\Http\Controllers\Dashboard\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('/welcome');
});

Route::get('/dashboard/index',[DashboardController::class,'index']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

    Route::group([
        'prefix' => '/dashboard',
        'as' => 'dashboard.'
    ], function(){

    Route::get('/index',[DashboardController::class,'index'])->name('index');

    Route::get('/classrooms/index', [ClassroomController::class, 'index'])->name('classrooms.index');
    Route::get('/classrooms/create', [ClassroomController::class, 'create'])->name('classrooms.create');
    Route::post('/classrooms/store', [ClassroomController::class, 'store'])->name('classrooms.store');
    Route::get('/classrooms/edit/{id}', [ClassroomController::class, 'edit'])->name('classrooms.edit');
    Route::put('/classrooms/update/{id}', [ClassroomController::class, 'update'])->name('classrooms.update');
    Route::delete('/classrooms/delete/{id}', [ClassroomController::class, 'destroy'])->name('classrooms.destroy');
    Route::get('/classrooms/show/{id}', [ClassroomController::class, 'show'])
    ->name('classrooms.show');


    // Teachers
    Route::get('/teachers/index', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers/store', [TeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/edit/{id}', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/teachers/update/{id}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/delete/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

    // Students
    Route::get('/students/index', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/edit/{id}', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/update/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/delete/{id}', [StudentController::class, 'destroy'])->name('students.destroy');

    }
);


require __DIR__.'/auth.php';
