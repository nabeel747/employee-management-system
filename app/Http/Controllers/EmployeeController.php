<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Display all employees
    public function index()
    {
        $employees = Employee::with('department')->get();

        return view('employees.index', [
            'employees' => $employees
        ]);
    }

    // Display the Add Employee form
    public function create()
    {
        $departments = Department::all();

        return view('employees.create', [
            'departments' => $departments
        ]);
    }

    // Save a new employee
    public function store(Request $request)
    {
        // Validate submitted information
        $validated = $request->validate([
            'employee_code' => 'required|string|max:255|unique:employees,employee_code',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email',
            'phone' => 'nullable|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'designation' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'joining_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        // Save employee in MySQL
        Employee::create($validated);

        // Redirect to employee listing
        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully!');
    }

    public function edit($id)
{
    // Find employee by ID
    $employee = Employee::findOrFail($id);

    // Get all departments
    $departments = Department::all();

    // Send data to Edit page
    return view('employees.edit', [
        'employee' => $employee,
        'departments' => $departments
    ]);
}

// Update existing employee
public function update(Request $request, $id)
{
    // Find employee
    $employee = Employee::findOrFail($id);

    // Validate submitted information
    $validated = $request->validate([
        'employee_code' => 'required|string|max:255|unique:employees,employee_code,' . $employee->id,
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:employees,email,' . $employee->id,
        'phone' => 'nullable|string|max:255',
        'gender' => 'nullable|in:Male,Female,Other',
        'designation' => 'required|string|max:255',
        'department_id' => 'required|exists:departments,id',
        'joining_date' => 'required|date',
        'status' => 'required|in:active,inactive',
    ]);

    // Update employee information
    $employee->update($validated);

    // Redirect with success message
    return redirect()
        ->route('employees.index')
        ->with('success', 'Employee updated successfully!');
}
   
    
// Delete an employee
public function destroy($id)
{
    // Find employee by ID
    $employee = Employee::findOrFail($id);

    // Delete employee from MySQL
    $employee->delete();

    // Redirect with success message
    return redirect()
        ->route('employees.index')
        ->with('success', 'Employee deleted successfully!');
}

}

