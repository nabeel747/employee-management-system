<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\User;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    
public function index(Request $request)
{
    $validated = $request->validate([
        'search' => 'nullable|string|max:100',
    ]);

    $search = trim($validated['search'] ?? '');

    $employees = collect();
    $departments = collect();
    $users = collect();

    if ($search !== '') {

        // Search Employees
        $employees = Employee::with('department')
            ->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();

        // Search Departments
        $departments = Department::where('name', 'like', "%{$search}%")
            ->limit(10)
            ->get();

        // Search Users (Admin Only)
        if (auth()->user()->role === 'admin') {
            $users = User::where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->limit(10)
                ->get();
        }
    }

    return view('search.index', compact(
        'search',
        'employees',
        'departments',
        'users'
    ));
}

}
