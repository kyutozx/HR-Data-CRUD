<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $departments = Department::pluck('id', 'dept_name');

        $employees = [
            [
                'id' => '09bbf244-e987-4424-98b9-9ef40b4e8a7f',
                'nik' => '3174011403920',
                'full_name' => 'Andi Pratama',
                'dept_id' => $departments->get('Human Resources'),
                'designation' => 'HR Officer',
                'gender' => 'Male',
                'birth_place' => 'Jakarta',
                'birth_date' => '1992-03-14',
                'phone_no' => '0812345678901',
                'join_date' => '2021-01-10',
                'join_end' => null,
            ],
            [
                'id' => 'fe637116-3aa0-4afd-802e-d80e8fdedeca',
                'nik' => '3273012207940',
                'full_name' => 'Siti Rahmawati',
                'dept_id' => $departments->get('Finance'),
                'designation' => 'Finance Analyst',
                'gender' => 'Female',
                'birth_place' => 'Bandung',
                'birth_date' => '1994-07-22',
                'phone_no' => '0812345678902',
                'join_date' => '2022-05-02',
                'join_end' => null,
            ],
            [
                'id' => '822f5ee9-ead5-4af0-bca0-8dc7f699ee3b',
                'nik' => '3374010911900',
                'full_name' => 'Budi Santoso',
                'dept_id' => $departments->get('Engineering'),
                'designation' => 'Backend Engineer',
                'gender' => 'Male',
                'birth_place' => 'Semarang',
                'birth_date' => '1990-11-09',
                'phone_no' => '0812345678903',
                'join_date' => '2020-08-17',
                'join_end' => null,
            ],
            [
                'id' => 'fb6bdad1-3e74-4801-9e48-e0b1afa62701',
                'nik' => '3471013001890',
                'full_name' => 'Dewi Lestari',
                'dept_id' => $departments->get('Operations'),
                'designation' => 'Operations Supervisor',
                'gender' => 'Female',
                'birth_place' => 'Yogyakarta',
                'birth_date' => '1989-01-30',
                'phone_no' => '0812345678904',
                'join_date' => '2019-09-01',
                'join_end' => null,
            ],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['nik' => $employee['nik']],
                $employee
            );
        }
    }
}
