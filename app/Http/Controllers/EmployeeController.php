<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
{
    $employees = [
        [
            'name' => 'Ali Ahmed',
            'email' => 'ali@example.com',
            'department' => 'Development',
            'designation' => 'Ceo'
        ],
        [
            'name' => 'Usman Khan',
            'email' => 'usman@example.com',
            'department' => 'Marketing',
            'designation' => 'Founder'
        ],
        [
            'name' => 'Sara Malik',
            'email' => 'sara@example.com',
            'department' => 'HR',
            'designation' => 'Worker'
        ],
        [
            'name' => 'Nabeel',
            'email' => 'nabeel@example.com',
            'department' => 'Dev',
            'designation' => 'Team'
        ]
    ];

    return view('employees.index', [
        'employees' => $employees
    ]);
}
}
