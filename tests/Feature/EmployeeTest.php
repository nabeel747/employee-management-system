<?php 

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmploymentHistory;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_user_can_access_employee_list(): void
    {
        $user = User::factory()->create([
            'role' => 'hr',
        ]);

        $response = $this->actingAs($user)
            ->get(route('employees.index'));

        $response->assertOk();
    }

    public function test_guest_cannot_access_employee_list(): void
{
    $response = $this->get(route('employees.index'));

    $response->assertRedirect(route('login'));
}

public function test_admin_can_access_employee_list(): void
{
    $user = User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->actingAs($user)
        ->get(route('employees.index'));

    $response->assertOk();
}


public function test_hr_can_create_employee_successfully(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    $employeeData = [
        'employee_code' => 'EMP-TEST-001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.test@example.com',
        'phone' => '03001234567',
        'gender' => 'Male',
        'designation' => 'Laravel Developer',
        'department_id' => $department->id,
        'joining_date' => '2026-12-18',
        'status' => 'active',
    ];

    $response = $this->actingAs($user)
        ->post(route('employees.store'), $employeeData);

    $response->assertRedirect(route('employees.index'));

    $this->assertDatabaseHas('employees', [
        'employee_code' => 'EMP-TEST-001',
        'email' => 'john.test@example.com',
    ]);

    $employee = Employee::where('employee_code', 'EMP-TEST-001')->firstOrFail();

    $this->assertDatabaseHas('employment_histories', [
        'employee_id' => $employee->id,
        'designation' => 'Laravel Developer',
        'department_id' => $department->id,
    ]);
}


public function test_employee_creation_rejects_invalid_email(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    $employeeData = [
        'employee_code' => 'EMP-TEST-002',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'invalid-email',
        'designation' => 'Laravel Developer',
        'department_id' => $department->id,
        'joining_date' => '2026-12-18',
        'status' => 'active',
    ];

    $response = $this->actingAs($user)
        ->post(route('employees.store'), $employeeData);

    $response->assertSessionHasErrors('email');

    $this->assertDatabaseMissing('employees', [
        'employee_code' => 'EMP-TEST-002',
    ]);
}


public function test_employee_creation_rejects_duplicate_email(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->create([
        'department_id' => $department->id,
        'email' => 'existing@example.com',
    ]);

    $employeeData = [
        'employee_code' => 'EMP-TEST-003',
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'existing@example.com',
        'designation' => 'PHP Developer',
        'department_id' => $department->id,
        'joining_date' => '2026-12-18',
        'status' => 'active',
    ];

    $response = $this->actingAs($user)
        ->post(route('employees.store'), $employeeData);

    $response->assertSessionHasErrors('email');

    $this->assertDatabaseMissing('employees', [
        'employee_code' => 'EMP-TEST-003',
    ]);
}


public function test_employee_creation_rejects_duplicate_employee_code(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $department = Department::factory()->create();

    Employee::factory()->create([
        'department_id' => $department->id,
        'employee_code' => 'EMP-EXISTING-001',
    ]);

    $employeeData = [
        'employee_code' => 'EMP-EXISTING-001',
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane.unique@example.com',
        'designation' => 'PHP Developer',
        'department_id' => $department->id,
        'joining_date' => '2026-12-18',
        'status' => 'active',
    ];

    $response = $this->actingAs($user)
        ->post(route('employees.store'), $employeeData);

    $response->assertSessionHasErrors('employee_code');

    $this->assertDatabaseMissing('employees', [
        'email' => 'jane.unique@example.com',
    ]);
}


public function test_employee_creation_requires_mandatory_fields(): void
{
    $user = User::factory()->create([
        'role' => 'hr',
    ]);

    $response = $this->actingAs($user)
        ->post(route('employees.store'), []);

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

    $this->assertDatabaseCount('employees', 0);
}



}
