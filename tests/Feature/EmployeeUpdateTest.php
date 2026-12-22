<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_user_can_update_employee_successfully(): void
    {
        $user = User::factory()->create([
            'role' => 'hr',
        ]);

        $department = Department::factory()->create();

        $employee = Employee::factory()->create([
            'department_id' => $department->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'designation' => 'Junior Developer',
        ]);

        $updatedData = [
            'employee_code' => $employee->employee_code,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '03001234567',
            'gender' => 'Male',
            'designation' => 'Laravel Developer',
            'department_id' => $department->id,
            'joining_date' => $employee->joining_date,
            'status' => 'active',
        ];

        $response = $this->actingAs($user)
            ->put(route('employees.update', $employee->id), $updatedData);

        $response->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'designation' => 'Laravel Developer',
        ]);
    }

    public function test_guest_cannot_update_employee(): void
{
    $department = Department::factory()->create();

    $employee = Employee::factory()->create([
        'department_id' => $department->id,
    ]);

    $response = $this->put(
        route('employees.update', $employee->id),
        [
            'designation' => 'Senior Developer',
        ]
    );

    $response->assertRedirect(route('login'));

    $this->assertDatabaseMissing('employees', [
        'id' => $employee->id,
        'designation' => 'Senior Developer',
    ]);
}

public function test_employee_update_rejects_another_employees_email(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    $employeeOne = Employee::factory()->create([
        'department_id' => $department->id,
        'email' => 'john@example.com',
    ]);

    Employee::factory()->create([
        'department_id' => $department->id,
        'email' => 'jane@example.com',
    ]);

    $updatedData = [
        'employee_code' => $employeeOne->employee_code,
        'first_name' => $employeeOne->first_name,
        'last_name' => $employeeOne->last_name,
        'email' => 'jane@example.com',
        'designation' => $employeeOne->designation,
        'department_id' => $department->id,
        'joining_date' => $employeeOne->joining_date,
        'status' => $employeeOne->status,
    ];

    $response = $this->actingAs($user)
        ->put(route('employees.update', $employeeOne->id), $updatedData);

    $response->assertSessionHasErrors('email');

    $this->assertDatabaseHas('employees', [
        'id' => $employeeOne->id,
        'email' => 'john@example.com',
    ]);
}

public function test_employee_update_rejects_another_employees_code(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    $employeeOne = Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-1001',
    ]);

    Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-1002',
    ]);

    $updatedData = [
        'employee_code' => 'EMP-1002',
        'first_name' => $employeeOne->first_name,
        'last_name' => $employeeOne->last_name,
        'email' => $employeeOne->email,
        'designation' => $employeeOne->designation,
        'department_id' => $department->id,
        'joining_date' => $employeeOne->joining_date,
        'status' => $employeeOne->status,
    ];

    $response = $this->actingAs($user)
        ->put(route('employees.update', $employeeOne->id), $updatedData);

    $response->assertSessionHasErrors('employee_code');

    $this->assertDatabaseHas('employees', [
        'id' => $employeeOne->id,
        'employee_code' => 'EMP-1001',
    ]);
    }

    public function test_employee_can_keep_own_email_and_employee_code(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    $employee = Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-2001',
        'email' => 'john.unique@example.com',
    ]);

    $updatedData = [
        'employee_code' => 'EMP-2001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.unique@example.com',
        'designation' => 'Senior Laravel Developer',
        'department_id' => $department->id,
        'joining_date' => $employee->joining_date,
        'status' => 'active',
    ];

    $response = $this->actingAs($user)
        ->put(route('employees.update', $employee->id), $updatedData);

    $response->assertRedirect(route('employees.index'));

    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('employees', [
        'id' => $employee->id,
        'employee_code' => 'EMP-2001',
        'email' => 'john.unique@example.com',
        'designation' => 'Senior Laravel Developer',
    ]);
}

public function test_hr_user_can_delete_employee(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    $employee = Employee::factory()->create([
        'department_id' => $department->id,
    ]);

    $response = $this->actingAs($user)
        ->delete(route('employees.destroy', $employee->id));

    $response->assertRedirect(route('employees.index'));

    $this->assertDatabaseMissing('employees', [
        'id' => $employee->id,
    ]);
}

public function test_guest_cannot_delete_employee(): void
{
    $department = Department::factory()->create();

    $employee = Employee::factory()->create([
        'department_id' => $department->id,
    ]);

    $response = $this->delete(
        route('employees.destroy', $employee->id)
    );

    $response->assertRedirect(route('login'));

    $this->assertDatabaseHas('employees', [
        'id' => $employee->id,
    ]);
}

public function test_employee_update_rejects_invalid_email(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    $employee = Employee::factory()->create([
        'department_id' => $department->id,
        'email' => 'john@example.com',
    ]);

    $response = $this->actingAs($user)
        ->put(route('employees.update', $employee->id), [
            'employee_code' => $employee->employee_code,
            'first_name' => $employee->first_name,
            'last_name' => $employee->last_name,
            'email' => 'invalid-email',
            'designation' => $employee->designation,
            'department_id' => $department->id,
            'joining_date' => $employee->joining_date,
            'status' => $employee->status,
        ]);

    $response->assertSessionHasErrors('email');

    $this->assertDatabaseHas('employees', [
        'id' => $employee->id,
        'email' => 'john@example.com',
    ]);
}

public function test_employee_update_requires_mandatory_fields(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    $employee = Employee::factory()->create([
        'department_id' => $department->id,
    ]);

    $response = $this->actingAs($user)
        ->put(route('employees.update', $employee->id), []);

    $response->assertSessionHasErrors([
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'designation',
        'department_id',
        'joining_date',
        'status',
    ]);

    $this->assertDatabaseHas('employees', [
        'id' => $employee->id,
    ]);
}
}