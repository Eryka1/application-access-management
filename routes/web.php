<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Display recent application + employee table
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Display all emplyees
Route::get('/employees', [EmployeeController::class, 'index'])
    ->name('employees.index');

// Display the Add Employee form
Route::get('/employees/create', [EmployeeController::class, 'create'])
    ->name('employees.create');

// Save a new employee (submitting the add employee form)
Route::post('/employees', [EmployeeController::class, 'store'])
    ->name('employees.store');

// Show an employee
Route::get('/employees/{id}', [EmployeeController::class, 'show'])
    ->name('employees.show');

// Display the Edit Employee form
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])
    ->name('employees.edit');

// Update an existing employee
Route::put('/employees/{id}', [EmployeeController::class, 'update'])
    ->name('employees.update');

// Delete an existing employee
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
    ->name('employees.destroy');