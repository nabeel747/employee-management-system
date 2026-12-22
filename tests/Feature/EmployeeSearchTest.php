<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_search_employee_by_name(): void
    {
        $user = User::factory()->create([
            'role' => 'hr',
        ]);

        $department = Department::factory()->create();

        $employee = Employee::factory()->create([
            'department_id' => $department->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        $response = $this->actingAs($user)
            ->get(route('employees.index', [
                'search' => 'John',
            ]));

        $response->assertOk();

        $response->assertSee('John');
        $response->assertSee('Doe');
    }

    public function test_hr_can_search_employee_by_employee_code(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-SEARCH-001',
        'first_name' => 'Michael',
        'last_name' => 'Smith',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.index', [
            'search' => 'EMP-SEARCH-001',
        ]));

    $response->assertOk();

    $response->assertSee('EMP-SEARCH-001');
    $response->assertSee('Michael');
}

public function test_hr_can_search_employee_by_email(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->create([
        'department_id' => $department->id,
        'first_name' => 'Sarah',
        'last_name' => 'Khan',
        'email' => 'sarah.khan@example.com',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.index', [
            'search' => 'sarah.khan@example.com',
        ]));

    $response->assertOk();

    $response->assertSee('sarah.khan@example.com');
    $response->assertSee('Sarah');
}

public function test_search_displays_no_results_for_unknown_employee(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->create([
        'department_id' => $department->id,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@example.com',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.index', [
            'search' => 'UnknownPerson123',
        ]));

    $response->assertOk();

    $response->assertDontSee('john@example.com');
}

public function test_hr_can_filter_employees_by_department(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $departmentOne = Department::factory()->create([
        'name' => 'Development',
    ]);

    $departmentTwo = Department::factory()->create([
        'name' => 'Marketing',
    ]);

    Employee::factory()->create([
        'department_id' => $departmentOne->id,
        'first_name' => 'John',
        'last_name' => 'Developer',
    ]);

    Employee::factory()->create([
        'department_id' => $departmentTwo->id,
        'first_name' => 'Sarah',
        'last_name' => 'Marketer',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.index', [
            'department' => $departmentOne->id,
        ]));

    $response->assertOk();

    $response->assertSee('John');
    $response->assertDontSee('Sarah');
}

public function test_hr_can_filter_employees_by_status(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->create([
        'department_id' => $department->id,
        'first_name' => 'John',
        'last_name' => 'Active',
        'status' => 'active',
    ]);

    Employee::factory()->create([
        'department_id' => $department->id,
        'first_name' => 'Sarah',
        'last_name' => 'Inactive',
        'status' => 'inactive',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.index', [
            'status' => 'active',
        ]));

    $response->assertOk();

    $response->assertSee('John');
    $response->assertDontSee('Sarah');
}

public function test_hr_can_combine_search_and_status_filter(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->create([
        'department_id' => $department->id,
        'first_name' => 'John',
        'last_name' => 'Smith',
        'status' => 'active',
    ]);

    Employee::factory()->create([
        'department_id' => $department->id,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'status' => 'inactive',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.index', [
            'search' => 'John',
            'status' => 'active',
        ]));

    $response->assertOk();

    $response->assertSee('Smith');
    $response->assertDontSee('Doe');
}

public function test_employee_list_is_paginated(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->count(15)->create([
        'department_id' => $department->id,
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.index'));

    $response->assertOk();

    $response->assertViewHas('employees', function ($employees) {
        return $employees->count() === 10
            && $employees->total() === 15;
    });
}
}