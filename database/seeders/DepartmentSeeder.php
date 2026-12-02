<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::updateOrCreate(
            [
                'name' => 'Development',
            ],
            [
                'description' => 'Software development department',
                'status' => 'active',
            ]
        );
    }
}