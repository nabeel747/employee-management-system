<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeImportController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard',[DashboardController::class,'index'])
    ->name('dashboard');

// Route::get('/about', function () {
//     return 'Welcome to Employee Management System';
// });

// Route::get('/contact', function () {
//     return 'Contact Employee Management System';
// });

// Employee Routes 
Route::get('/employees',[EmployeeController::class,'index'])->name('employees.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']) ->name('employees.destroy'); 
Route::get('/employees/import', [EmployeeImportController::class, 'create'])->name('employees.import'); 
Route::get('/employees/import/template', [EmployeeImportController::class, 'template'])->name('employees.import.template');
Route::post('/employees/import', [EmployeeImportController::class, 'store'])->name('employees.import.store');
Route::get('/employees/export', [EmployeeController::class, 'export'])->name('employees.export');   
Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('employees.show');


// Department Routes
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
Route::get('/departments/{id}/', [DepartmentController::class, 'edit'])->name('departments.edit');
Route::put('/departments/{id}', [DepartmentController::class, 'update'])->name('departments.update');
Route::delete('/departments/{id}', [DepartmentController::class, 'destroy']) ->name('departments.destroy');
Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');


Route::get('/flash-demo', function () {

    return redirect()
        ->route('employees.index')
        ->with('error', 'Unable to save employee. Please try again!');

});

