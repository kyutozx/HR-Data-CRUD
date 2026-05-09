<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $employee = $this->route('employee');
        $employeeId = $employee ? $employee->getKey() : null;

        return [
            'nik' => ['required', 'digits:13', Rule::unique('employees', 'nik')->ignore($employeeId)],
            'full_name' => ['required', 'string', 'max:50'],
            'dept_id' => ['required', 'uuid', 'exists:departments,id'],
            'designation' => ['required', 'string', 'max:50'],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'birth_place' => ['required', 'string', 'max:50'],
            'birth_date' => ['required', 'date'],
            'phone_no' => ['required', 'string', 'max:13'],
            'join_date' => ['required', 'date'],
            'join_end' => ['nullable', 'date', 'after_or_equal:join_date'],
        ];
    }
}
