<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;

class DepartmentController extends Controller
{
    public function index(Request $request){
    // Get search and status filter values
    $search = $request->input('search');
    $status = $request->input('status');

    // Get departments and count their employees
    $departments = Department::withCount('employees')

        // Search by department name
        ->when($search, function ($query, $search) {
            $query->where('name', 'like', '%' . $search . '%');
        })

        // Filter by department status
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })

        ->get();

    // Pass data to the Blade view
    return view('departments.index', compact('departments', 'search', 'status'));
}

    public function create()
    {
        return view('departments.create');
    }

    public function store(StoreDepartmentRequest $request)
    {
        $validated = $request->validated();

        Department::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully!');
    }

    public function edit($id)
{
    $department = Department::findOrFail($id);

    return view('departments.edit', compact('department'));
}

public function update(UpdateDepartmentRequest $request, $id)
    {
        // Find the department
        $department = Department::findOrFail($id);

        // Validate submitted data
        $validated = $request->validated();

        // Update department
        $department->update($validated);

        // Redirect back with success message
        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully!');
    }

    public function destroy($id)
{
    // Find the department
    $department = Department::findOrFail($id);

    // Check whether employees are assigned to this department
    if ($department->employees()->exists()) {
        return redirect()
            ->route('departments.index')
            ->with('error', 'This department cannot be deleted because employees are assigned to it.');
    }

    // Delete the department
    $department->delete();

    return redirect()
        ->route('departments.index')
        ->with('success', 'Department deleted successfully!');
}
}
