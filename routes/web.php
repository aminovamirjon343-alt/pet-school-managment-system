<?php

use App\Http\Controllers\ClassesController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GradController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.layouts.app');
});
//Route::prefix('admin')->group(function () {
//    Route::resource('students', StudentController::class);
//});
//Route::get('/students', function () {
//    return view('admin.student.index', [
//        'students' => \App\Models\Student::all()
//    ]);
//});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('schools', SchoolController::class);
Route::resource('users', UserController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('students', StudentController::class);
Route::resource('subjects', SubjectController::class);
Route::resource('classes',ClassesController::class);
Route::resource('grads', GradController::class);
Route::resource('news', NewsController::class);
Route::resource('galleries', GalleryController::class);
Route::resource('schedules', ScheduleController::class);
require __DIR__.'/auth.php';
