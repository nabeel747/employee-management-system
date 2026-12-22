<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeImportController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SearchController;

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Employee Routes
    Route::get('/employees', [EmployeeController::class, 'index'])
        ->name('employees.index');

    Route::get('/employees/create', [EmployeeController::class, 'create'])
        ->name('employees.create');

    Route::post('/employees', [EmployeeController::class, 'store'])
        ->name('employees.store');

    Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])
        ->name('employees.edit');

    Route::put('/employees/{id}', [EmployeeController::class, 'update'])
        ->name('employees.update');

    Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
        ->name('employees.destroy');

    Route::get('/employees/import', [EmployeeImportController::class, 'create'])
        ->name('employees.import');

    Route::get('/employees/import/template', [EmployeeImportController::class, 'template'])
        ->name('employees.import.template');

    Route::post('/employees/import', [EmployeeImportController::class, 'store'])
        ->name('employees.import.store');

    Route::get('/employees/export', [EmployeeController::class, 'export'])
        ->name('employees.export');

    Route::get('/employees/{id}', [EmployeeController::class, 'show'])
        ->name('employees.show');


    // Department Routes
    Route::get('/departments', [DepartmentController::class, 'index'])
        ->name('departments.index');

    Route::get('/departments/create', [DepartmentController::class, 'create'])
        ->name('departments.create');

    Route::post('/departments', [DepartmentController::class, 'store'])
        ->name('departments.store');

    Route::get('/departments/{id}/', [DepartmentController::class, 'edit'])
        ->name('departments.edit');

    Route::put('/departments/{id}', [DepartmentController::class, 'update'])
        ->name('departments.update');

    Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])
        ->name('departments.destroy');

    
// User Management — Admin only
Route::middleware(['role:admin'])->group(function () {

    // Display users
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    // Display Add User form
    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    // Save new user
    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    // Display Edit User form
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])
    ->name('users.edit');  

    // Update User form
    Route::put('/users/{id}', [UserController::class, 'update'])
    ->name('users.update');

     // Delete User 
    Route::delete('/users/{id}', [UserController::class, 'destroy'])
    ->name('users.destroy');

    Route::get('/search', [SearchController::class, 'index'])
    ->name('search');

});





    // Flash Message Demo
    Route::get('/flash-demo', function () {
        return redirect()
            ->route('employees.index')
            ->with('error', 'Unable to save employee. Please try again!');
    });

});