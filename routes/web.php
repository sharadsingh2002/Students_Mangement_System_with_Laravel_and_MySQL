<?php

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentController::class, 'index']);
Route::post('/add-student', [StudentController::class, 'store']);
Route::get('/edit-student/{id}', [StudentController::class, 'edit']);
Route::put('/update-student/{id}', [StudentController::class, 'update']);
Route::delete('/delete-student/{id}', [StudentController::class, 'destroy']);
Route::post('/add-subject', [StudentController::class, 'addSubject']);
Route::delete('/delete-subject/{id}', [StudentController::class, 'deleteSubject']);
