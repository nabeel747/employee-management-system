<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_code' => fake()->unique()->numerify('EMP-####'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'gender' => fake()->randomElement(['Male', 'Female', 'Other']),
            'designation' => fake()->randomElement([
                'PHP Developer',
                'Laravel Developer',
                'Web Developer',
                'Frontend Developer',
                'Backend Developer',
            ]),
            'department_id' => Department::query()->inRandomOrder()->value('id'),
            'joining_date' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
            'profile_image' => null,
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}
