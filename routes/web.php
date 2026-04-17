<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'home'])->name('home');

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');