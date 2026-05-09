<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_department_can_be_created()
    {
        $response = $this->post(route('departments.store'), [
            'dept_name' => 'Procurement',
        ]);

        $response->assertRedirect(route('departments.index'));
        $this->assertDatabaseHas('departments', [
            'dept_name' => 'Procurement',
        ]);
    }

    public function test_department_cannot_be_deleted_when_it_is_still_used_by_employee()
    {
        $department = Department::create([
            'dept_name' => 'Engineering',
        ]);

        Employee::create([
            'nik' => '3174011403920',
            'full_name' => 'Andi Pratama',
            'dept_id' => $department->id,
            'designation' => 'Backend Engineer',
            'gender' => 'Male',
            'birth_place' => 'Jakarta',
            'birth_date' => '1992-03-14',
            'phone_no' => '0812345678901',
            'join_date' => '2021-01-10',
            'join_end' => null,
        ]);

        $response = $this->delete(route('departments.destroy', $department));

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
        ]);
    }
}
