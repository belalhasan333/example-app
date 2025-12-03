<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;


Route::get('/', [EmployeeController::class, 'index']);
Route::get('/employees/data', [EmployeeController::class, 'getEmployees'])->name('employees.data');

Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit']);
Route::post('/employees', [EmployeeController::class, 'store']);
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);
