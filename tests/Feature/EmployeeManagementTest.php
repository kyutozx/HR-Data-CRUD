<?php

namespace Tests\Feature;

use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_be_created_with_valid_payload()
    {
        $department = Department::create([
            'dept_name' => 'Finance',
        ]);

        $response = $this->post(route('employees.store'), [
            'nik' => '3273012207940',
            'full_name' => 'Siti Rahmawati',
            'dept_id' => $department->id,
            'designation' => 'Finance Analyst',
            'gender' => 'Female',
            'birth_place' => 'Bandung',
            'birth_date' => '1994-07-22',
            'phone_no' => '0812345678902',
            'join_date' => '2022-05-02',
            'join_end' => null,
        ]);

        $response->assertRedirect(route('employees.index'));
        $this->assertDatabaseHas('employees', [
            'nik' => '3273012207940',
            'full_name' => 'Siti Rahmawati',
        ]);
    }

    public function test_employee_join_end_must_not_be_earlier_than_join_date()
    {
        $department = Department::create([
            'dept_name' => 'Operations',
        ]);

        $response = $this->from(route('employees.create'))->post(route('employees.store'), [
            'nik' => '3471013001890',
            'full_name' => 'Dewi Lestari',
            'dept_id' => $department->id,
            'designation' => 'Operations Supervisor',
            'gender' => 'Female',
            'birth_place' => 'Yogyakarta',
            'birth_date' => '1989-01-30',
            'phone_no' => '0812345678904',
            'join_date' => '2024-05-10',
            'join_end' => '2024-05-01',
        ]);

        $response->assertRedirect(route('employees.create'));
        $response->assertSessionHasErrors(['join_end']);
        $this->assertDatabaseMissing('employees', [
            'nik' => '3471013001890',
        ]);
    }
}
