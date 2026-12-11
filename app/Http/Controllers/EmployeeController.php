<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    // Display all employees
    
public function index(Request $request)
{
    // Start the employee query and load department information.
    $query = Employee::with('department');

    // Search employees by name, email, or employee code.
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('employee_code', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // Filter employees by department.
    if ($request->filled('department')) {
        $query->where('department_id', $request->department);
    }

    // Filter employees by employment status.
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Retrieve 10 employees per page.
    $employees = $query->latest()->paginate(10)->withQueryString();

    // Get departments for the filter dropdown.
    $departments = Department::orderBy('name')->get();

    return view('employees.index', compact('employees', 'departments'));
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
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'joining_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        // Save employee in MySQL
        if ($request->hasFile('profile_image')) {
    $validated['profile_image'] = $request->file('profile_image')
        ->store('employees', 'public');
}

$employee = Employee::create($validated);

// Create initial employment history
$employee->employmentHistories()->create([
    'designation' => $employee->designation,
    'department_id' => $employee->department_id,
    'start_date' => $employee->joining_date,
    'end_date' => null,
]);

\Log::info('New employee created.', [
    'employee_id' => $employee->id,
    'employee_code' => $employee->employee_code,
]);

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
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Remember existing information
    $oldImage = $employee->profile_image;
    $oldDesignation = $employee->designation;
    $oldDepartmentId = $employee->department_id;

    // Check whether designation or department changed
    $employmentChanged =
        $oldDesignation !== $validated['designation'] ||
        (int) $oldDepartmentId !== (int) $validated['department_id'];

    // Upload new image if provided
    $newImage = null;

    if ($request->hasFile('profile_image')) {
        $newImage = $request->file('profile_image')
            ->store('employees', 'public');

        $validated['profile_image'] = $newImage;
    }

    try {
        DB::transaction(function () use (
            $employee,
            $validated,
            $employmentChanged,
            $oldDesignation,
            $oldDepartmentId
        ) {
            if ($employmentChanged) {
                $today = now()->toDateString();

                // Find the employee's current open history record
                $currentHistory = $employee->employmentHistories()
                    ->whereNull('end_date')
                    ->latest('start_date')
                    ->first();

                if ($currentHistory) {
                    // Close the previous employment period
                    $currentHistory->update([
                        'end_date' => $today,
                    ]);
                } else {
                    // Create previous history if no record exists
                    $employee->employmentHistories()->create([
                        'designation' => $oldDesignation,
                        'department_id' => $oldDepartmentId,
                        'start_date' => $employee->joining_date,
                        'end_date' => $today,
                    ]);
                }
            }

            // Update employee information
            $employee->update($validated);

            if ($employmentChanged) {
                // Create history for the new position
                $employee->employmentHistories()->create([
                    'designation' => $employee->designation,
                    'department_id' => $employee->department_id,
                    'start_date' => now()->toDateString(),
                    'end_date' => null,
                ]);
            }
        });

        // Delete old image after successful database update
        if ($request->hasFile('profile_image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        // Log successful update
        \Log::info('Employee updated.', [
            'employee_id' => $employee->id,
            'employee_code' => $employee->employee_code,
            'department_id' => $employee->department_id,
        ]);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully!');

    } catch (\Throwable $e) {
        // Delete newly uploaded image if update fails
        if ($newImage) {
            Storage::disk('public')->delete($newImage);
        }

        \Log::error('Employee update failed: ' . $e->getMessage());

        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Unable to update employee. Please try again.');
    }
}


   
    
// Delete an employee
// Delete an employee
public function destroy($id)
{
    try {

        // Find employee by ID
        $employee = Employee::findOrFail($id);

        // Delete employee from MySQL
        $employee->delete();
        
        // Logs Information
        $logData = [
    'employee_id' => $employee->id,
    'employee_code' => $employee->employee_code,
    'department_id' => $employee->department_id,
];

\Log::info('Employee Deleted.', $logData);

        // Redirect with success message
        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully!');

    } catch (\Exception $e) {

        // Record the technical error in Laravel logs
        \Log::error('Employee deletion failed: ' . $e->getMessage());

        // Show a friendly message to the user
        return redirect()
            ->route('employees.index')
            ->with('error', 'Unable to delete employee. Please try again.');

    }
}


// Export employees to CSV
public function export()
{
    // Retrieve employees with their department information
    $employees = Employee::with('department')
        ->orderBy('id')
        ->get();

    // Download CSV file
    return response()->streamDownload(function () use ($employees) {

        $file = fopen('php://output', 'w');

        // CSV column headings
        fputcsv($file, [
            'Employee Code',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Gender',
            'Designation',
            'Department',
            'Joining Date',
            'Status',
        ], ',', '"', '\\');

        // Add employee records
        foreach ($employees as $employee) {
            fputcsv($file, [
                $employee->employee_code,
                $employee->first_name,
                $employee->last_name,
                $employee->email,
                $employee->phone,
                $employee->gender,
                $employee->designation,
                $employee->department?->name,
                $employee->joining_date,
                $employee->status,
            ], ',', '"', '\\');
        }

        fclose($file);

    }, 'employees.csv', [
        'Content-Type' => 'text/csv',
    ]);
}


public function show($id)
{
    $employee = Employee::with('department')->findOrFail($id);

    return view('employees.show', compact('employee'));
}

}

