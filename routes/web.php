<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/students');

// Only for logged-OUT visitors (logged-in users get redirected away)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Only for logged-IN users (logged-out visitors get sent to the 'login' route)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Workshop 5: these MUST come before the resource routes
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');

    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
});