<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Department;
use App\Models\Employee;

class EmployeeImportController extends Controller
{
    // Display employee import page
    public function create()
    {
        return view('employees.import');
    }

    // Upload and validate employee CSV file
    public function store(Request $request)
    {
        // Validate uploaded file
        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:2048',
            ],
        ]);

        // Open uploaded CSV file
        $file = fopen($request->file('file')->getRealPath(), 'r');

        if ($file === false) {
            return back()->with('error', 'Unable to read the uploaded CSV file.');
        }

        // Expected CSV headings
        $expectedHeaders = [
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
        ];

        // Read CSV headings
        $headers = fgetcsv($file, 0, ',', '"', '\\');

        // Validate CSV headings
        if ($headers !== $expectedHeaders) {
            fclose($file);

            return back()->with(
                'error',
                'Invalid CSV format. Please download and use the provided template.'
            );
        }

        // Read employee rows
        $rows = [];

        while (($row = fgetcsv($file, 0, ',', '"', '\\')) !== false) {

            // Skip empty rows
            if (
                $row === [null] ||
                $row === [] ||
                count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0
            ) {
                continue;
            }

            // Check column count
            if (count($row) !== count($headers)) {
                fclose($file);

                return back()->with(
                    'error',
                    'Invalid number of columns in an employee record.'
                );
            }

            // Combine headings with row values
            $rows[] = array_combine($headers, $row);
        }

        fclose($file);

        // Get departments for matching
        $departments = Department::pluck('id', 'name');

        // Get existing employee codes
        $existingEmployeeCodes = Employee::pluck('employee_code')
            ->map(fn ($code) => strtolower(trim($code)))
            ->toArray();

        // Get existing employee emails
        $existingEmails = Employee::pluck('email')
            ->map(fn ($email) => strtolower(trim($email)))
            ->toArray();

        // Track duplicate records
        $seenEmployeeCodes = [];
        $seenEmails = [];

        // Store validation errors
        $invalidDepartments = [];
        $duplicateRecords = [];
        $invalidEmployeeRows = [];

        // Validate each employee row
        foreach ($rows as $index => $row) {

            $rowNumber = $index + 2;

            // Normalize values
            $employeeCode = strtolower(trim($row['Employee Code'] ?? ''));
            $email = strtolower(trim($row['Email'] ?? ''));
            $departmentName = trim($row['Department'] ?? '');

            // Check department
            if (!$departments->has($departmentName)) {
                $invalidDepartments[] =
                    "Row {$rowNumber}: Department '{$departmentName}' does not exist.";
            }

            // Check duplicate employee code
            if ($employeeCode !== '') {

                if (
                    in_array($employeeCode, $existingEmployeeCodes) ||
                    isset($seenEmployeeCodes[$employeeCode])
                ) {
                    $duplicateRecords[] =
                        "Row {$rowNumber}: Duplicate employee code '{$employeeCode}'.";
                }

                $seenEmployeeCodes[$employeeCode] = true;
            }

            // Check duplicate email
            if ($email !== '') {

                if (
                    in_array($email, $existingEmails) ||
                    isset($seenEmails[$email])
                ) {
                    $duplicateRecords[] =
                        "Row {$rowNumber}: Duplicate email '{$email}'.";
                }

                $seenEmails[$email] = true;
            }

            // Prepare employee information
            $employeeData = [
                'employee_code' => trim($row['Employee Code'] ?? ''),
                'first_name' => trim($row['First Name'] ?? ''),
                'last_name' => trim($row['Last Name'] ?? ''),
                'email' => trim($row['Email'] ?? ''),
                'phone' => trim($row['Phone'] ?? '') ?: null,
                'gender' => trim($row['Gender'] ?? '') ?: null,
                'designation' => trim($row['Designation'] ?? ''),
                'joining_date' => trim($row['Joining Date'] ?? ''),
                'status' => strtolower(trim($row['Status'] ?? '')),
            ];

            // Validate employee information
            $validator = Validator::make($employeeData, [
                'employee_code' => 'required|string|max:255',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:255',
                'gender' => 'nullable|in:Male,Female,Other',
                'designation' => 'required|string|max:255',
                'joining_date' => 'required|date',
                'status' => 'required|in:active,inactive',
            ]);

            // Collect validation errors
            if ($validator->fails()) {

                foreach ($validator->errors()->all() as $message) {
                    $invalidEmployeeRows[] =
                        "Row {$rowNumber}: {$message}";
                }
            }
        }

        // Check all validation errors
        if (
            !empty($invalidDepartments) ||
            !empty($duplicateRecords) ||
            !empty($invalidEmployeeRows)
        ) {
            $errors = array_merge(
                $invalidDepartments,
                $duplicateRecords,
                $invalidEmployeeRows
            );

            return back()->with('error', implode(' | ', $errors));
        }

        // Save all employees in a database transaction
DB::transaction(function () use ($rows, $departments) {

    foreach ($rows as $row) {

        $departmentName = trim($row['Department']);

        // Create employee
        $employee = Employee::create([
            'employee_code' => trim($row['Employee Code']),
            'first_name' => trim($row['First Name']),
            'last_name' => trim($row['Last Name']),
            'email' => trim($row['Email']),
            'phone' => trim($row['Phone']) ?: null,
            'gender' => trim($row['Gender']) ?: null,
            'designation' => trim($row['Designation']),
            'department_id' => $departments->get($departmentName),
            'joining_date' => trim($row['Joining Date']),
            'status' => strtolower(trim($row['Status'])),
        ]);

        // Create initial employment history
        $employee->employmentHistories()->create([
            'designation' => $employee->designation,
            'department_id' => $employee->department_id,
            'start_date' => $employee->joining_date,
            'end_date' => null,
        ]);
    }
});

// Show success message
return back()->with(
    'success',
    'Successfully imported ' . count($rows) . ' employees.'
);
    }

    // Download employee import template
    public function template()
    {
        return response()->streamDownload(function () {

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
            ]);

            fclose($file);

        }, 'employee-import-template.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
