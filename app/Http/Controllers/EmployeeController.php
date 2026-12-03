<?php

namespace App\Http\Controllers;
use App\Models\Employee;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
{
     $employees = Employee::with('department')->get();

        return view('employees.index', [
            'employees' => $employees
        ]);

    
}
}
