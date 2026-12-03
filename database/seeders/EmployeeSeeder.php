<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Department;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          // Find or create the Development department
        $department = Department::firstOrCreate(
            ['name' => 'Development'],
            [
                'description' => 'Software development department',
                'status' => 'active',
            ]
        );

        // Create or update the employee
        Employee::updateOrCreate(
            ['employee_code' => 'EMP-001'],
            [
                'first_name' => 'Ali',
                'last_name' => 'Ahmed',
                'email' => 'ali.ahmed@example.com',
                'phone' => '03001234567',
                'gender' => 'Male',
                'designation' => 'Senior PHP Developer',
                'department_id' => $department->id,
                'joining_date' => '2026-12-02',
                'profile_image' => null,
                'status' => 'active',
            ]
        );
    }
}
