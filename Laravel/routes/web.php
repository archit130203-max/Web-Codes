<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentController::class, 'dashboard'])->name('dashboard');

// Small web API: returns JSON, used by JavaScript fetch()
Route::get('/api/students', [StudentController::class, 'api'])->name('students.api');

// CRUD routes: index, create, store, edit, update, destroy
Route::resource('students', StudentController::class)->except('show');
