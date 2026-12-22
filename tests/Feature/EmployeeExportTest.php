<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_export_employees_as_csv(): void
    {
        $user = User::factory()->create([
            'role' => 'hr',
        ]);

        $department = Department::factory()->create([
            'name' => 'Development',
        ]);

        Employee::factory()->create([
            'department_id' => $department->id,
            'employee_code' => 'EMP-EXPORT-001',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.export@example.com',
            'designation' => 'Laravel Developer',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)
            ->get(route('employees.export'));

        $response->assertOk();

        $content = $response->streamedContent();

$this->assertStringContainsString('EMP-EXPORT-001', $content);
$this->assertStringContainsString('john.export@example.com', $content);
$this->assertStringContainsString('Development', $content);
$this->assertStringContainsString('Employee Code', $content);
    }

    public function test_guest_cannot_export_employees(): void
{
    $response = $this->get(route('employees.export'));

    $response->assertRedirect(route('login'));
}

public function test_export_generates_csv_with_headings_when_no_employees_exist(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.export'));

    $response->assertOk();
    $response->assertDownload('employees.csv');

    $content = $response->streamedContent();

    $this->assertStringContainsString('Employee Code', $content);
    $this->assertStringContainsString('First Name', $content);
    $this->assertStringContainsString('Department', $content);
}

public function test_admin_can_export_employees_as_csv(): void
{
    $user = User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.export'));

    $response->assertOk();
    $response->assertDownload('employees.csv');
}

public function test_export_includes_multiple_employees(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create([
        'name' => 'Development',
    ]);

    Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@example.com',
    ]);

    Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-002',
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane@example.com',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.export'));

    $response->assertOk();

    $content = $response->streamedContent();

    $this->assertStringContainsString('EMP-001', $content);
    $this->assertStringContainsString('EMP-002', $content);
    $this->assertStringContainsString('john@example.com', $content);
    $this->assertStringContainsString('jane@example.com', $content);
}

public function test_export_includes_correct_department_name(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create([
        'name' => 'Quality Assurance',
    ]);

    Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-QA-001',
        'first_name' => 'Alex',
        'last_name' => 'Morgan',
        'email' => 'alex.qa@example.com',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.export'));

    $content = $response->streamedContent();

    $this->assertStringContainsString('Quality Assurance', $content);
    $this->assertStringNotContainsString(
    ',"' . $department->id . '",',
    $content
);
}

public function test_export_orders_employees_by_id(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-002',
        'first_name' => 'Second',
        'last_name' => 'Employee',
        'email' => 'second@example.com',
    ]);

    Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-001',
        'first_name' => 'First',
        'last_name' => 'Employee',
        'email' => 'first@example.com',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.export'));

    $content = $response->streamedContent();

    $this->assertLessThan(
        strpos($content, 'EMP-001'),
        strpos($content, 'EMP-002')
    );
}
}