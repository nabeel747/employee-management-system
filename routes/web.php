<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard',[DashboardController::class,'index'])
    ->name('dashboard');

Route::get('/about', function () {
    return 'Welcome to Employee Management System';
});

Route::get('/contact', function () {
    return 'Contact Employee Management System';
});

Route::get('/employees',[EmployeeController::class,'index'])->name('employees.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']) ->name('employees.destroy');    
Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('employees.show');
Route::get('/departments',[DepartmentController::class,'index'])->name('departments.index');


Route::get('/flash-demo', function () {

    return redirect()
        ->route('employees.index')
        ->with('error', 'Unable to save employee. Please try again!');

});

