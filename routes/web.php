<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'Welcome to Employee Management System';
});

Route::get('/contact', function () {
    return 'Contact Employee Management System';
});

Route::get('/employees',[EmployeeController::class,'index'])->name('employees.index');
Route::get('/departments',[DepartmentController::class,'index'])->name('departments.index');


Route::get('/flash-demo', function () {

    return redirect()
        ->route('employees.index')
        ->with('error', 'Unable to save employee. Please try again!');

});

