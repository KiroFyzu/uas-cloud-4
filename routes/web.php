<?php

use App\Http\Controllers\LmsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LmsController::class, 'index'])->name('lms.index');
Route::get('/api/courses', [LmsController::class, 'coursesApi'])->name('lms.api.courses');
Route::get('/api/health', [LmsController::class, 'health'])->name('lms.health');
