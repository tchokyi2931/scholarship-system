<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\DashboardController;

// Dashboard page (homepage)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Resources
Route::resource('students', StudentController::class);
Route::resource('scholarships', ScholarshipController::class);
