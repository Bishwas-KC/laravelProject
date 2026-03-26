<?php

use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/welcome', function () { return view('welcome'); });

Route::get('/login', [UserController::class, 'getLogin'])->name('login');
Route::post('/signin', [UserController::class, 'login']);

Route::get('/signup', [UserController::class, 'getSignup'])->name('signup');
Route::post('/signup', [UserController::class,'signup']);

// Users CRUD routes
Route::get('/users/list', [UserController::class, 'list'])->name('users.list'); // list users
Route::get('/users/create', [UserController::class, 'create'])->name('users.create'); // show form
Route::post('/users', [UserController::class, 'store'])->name('users.store'); // store new user
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit'); // edit form
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update'); // update
Route::delete('/users/delete/{id}', [UserController::class, 'delete'])->name('users.delete'); // delete

// Home
Route::get('/home', [UserController::class, 'home'])->name('home');



// for enrollments
Route::view('/enrollments', 'enrollments.index')->name('enrollments.index');
Route::view('/grades', 'grades.index')->name('grades.index');
// Grade CRUD
Route::resource('grades', GradeController::class);

// Enrollment CRUD
Route::resource('enrollments', EnrollmentController::class);

// Extra routes
Route::get('/users/{id}/enrollments', [EnrollmentController::class, 'showUserEnrollments'])->name('users.enrollments');
Route::get('/grades/{id}/students',   [EnrollmentController::class, 'showGradeEnrollments'])->name('grades.students');
