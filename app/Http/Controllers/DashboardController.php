<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        // Count all employees
        $totalEmployees = Employee::count();

        // Count active employees
        $activeEmployees = Employee::where('status', 'active')->count();

        // Count inactive employees
        $inactiveEmployees = Employee::where('status', 'inactive')->count();

        // Count departments
        $totalDepartments = Department::count();

        // Get the five newest employees
        $recentEmployees = Employee::with('department')
            ->latest()
            ->take(5)
            ->get();

        // Count employees in each department
        $departmentStats = Department::withCount('employees')
            ->orderBy('name')
            ->get();

        // Return dashboard view with data
        return view('dashboard.index', compact(
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',
            'totalDepartments',
            'recentEmployees',
            'departmentStats'
        ));
    }
}
