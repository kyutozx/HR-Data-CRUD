<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            'Human Resources',
            'Finance',
            'Engineering',
            'Operations',
            'Sales',
        ];

        foreach ($departments as $departmentName) {
            Department::updateOrCreate(
                ['dept_name' => $departmentName],
                ['dept_name' => $departmentName]
            );
        }
    }
}
