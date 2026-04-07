<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [HomeController::class, 'index']);
Route::get('/dashboard', function() {
    $usertype = auth()->user()->usertype;
    if($usertype === 'student') return redirect('/student/home');
    if($usertype === 'teacher') return redirect('/teacher/home');
    if($usertype === 'admin') return redirect('/admin/home');
    return redirect('/');
})->middleware('auth')->name('dashboard');

Route::get('/profile', function() {
    $usertype = auth()->user()->usertype;
    if($usertype === 'student') return redirect('/student/profile');
    if($usertype === 'teacher') return redirect('/teacher/profile');
    return redirect('/');
})->middleware('auth')->name('profile.edit');

// Student Routes
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/home', [StudentController::class, 'home']);
    Route::get('/student/courses', [StudentController::class, 'courses']);
    Route::get('/student/assignments', [StudentController::class, 'assignments']);
    Route::get('/student/profile', [StudentController::class, 'profile']);
});

// Teacher Routes
Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/teacher/home', [TeacherController::class, 'home']);
    Route::get('/teacher/courses', [TeacherController::class, 'courses']);
    Route::post('/teacher/courses', [TeacherController::class, 'storeCourse']);
    Route::get('/teacher/courses/{id}/edit', [TeacherController::class, 'editCourse']);
    Route::put('/teacher/courses/{id}', [TeacherController::class, 'updateCourse']);
    Route::get('/teacher/assignments', [TeacherController::class, 'assignments']);
    Route::post('/teacher/assignments', [TeacherController::class, 'storeAssignment']);
    Route::get('/teacher/assignments/{id}/edit', [TeacherController::class, 'editAssignment']);
    Route::put('/teacher/assignments/{id}', [TeacherController::class, 'updateAssignment']);
    Route::get('/teacher/profile', [TeacherController::class, 'profile']);
});

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/home', [AdminController::class, 'home']);
    Route::get('/admin/students', [AdminController::class, 'students']);
    Route::get('/admin/students/{id}/edit', [AdminController::class, 'editStudent']);
    Route::put('/admin/students/{id}', [AdminController::class, 'updateStudent']);
    Route::delete('/admin/students/{id}', [AdminController::class, 'deleteStudent']);
    Route::get('/admin/teachers', [AdminController::class, 'teachers']);
    Route::get('/admin/teachers/create', [AdminController::class, 'createTeacher']);
    Route::post('/admin/teachers', [AdminController::class, 'storeTeacher']);
    Route::get('/admin/teachers/{id}/edit', [AdminController::class, 'editTeacher']);
    Route::put('/admin/teachers/{id}', [AdminController::class, 'updateTeacher']);
    Route::get('/admin/admissions', [AdminController::class, 'admissions']);
});
// Admission Routes (Public)
Route::get('/admission', function() {
    return view('admission');
});
Route::post('/admission', function(\Illuminate\Http\Request $request) {
    \App\Models\Admission::create($request->all());
    return redirect('/admission')->with('success', 'Your admission request has been submitted!');
});

Route::get('/admin/admissions/{id}/accept', [AdminController::class, 'acceptAdmission']);
Route::post('/admin/admissions/{id}/confirm', [AdminController::class, 'confirmAdmission']);

Route::get('/student/change-password', [StudentController::class, 'changePasswordForm']);
Route::post('/student/change-password', [StudentController::class, 'changePassword']);
require __DIR__.'/auth.php';