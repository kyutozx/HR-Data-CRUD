<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index()
    {
        $filters = request()->only(['nik', 'full_name', 'department', 'designation']);

        $employees = Employee::with('department')
            ->when($filters['nik'] ?? null, function ($query, $nik) {
                $query->where('nik', 'like', '%' . trim($nik) . '%');
            })
            ->when($filters['full_name'] ?? null, function ($query, $fullName) {
                $keyword = Str::lower(trim($fullName));

                $query->whereRaw('LOWER(full_name) LIKE ?', ['%' . $keyword . '%']);
            })
            ->when($filters['department'] ?? null, function ($query, $department) {
                $keyword = Str::lower(trim($department));

                $query->whereHas('department', function ($departmentQuery) use ($keyword) {
                    $departmentQuery->whereRaw('LOWER(dept_name) LIKE ?', ['%' . $keyword . '%']);
                });
            })
            ->when($filters['designation'] ?? null, function ($query, $designation) {
                $keyword = Str::lower(trim($designation));

                $query->whereRaw('LOWER(designation) LIKE ?', ['%' . $keyword . '%']);
            })
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', compact('employees', 'filters'));
    }

    public function create()
    {
        $employee = new Employee();
        $departments = Department::latest('created_at')->get();

        return view('employees.create', compact('employee', 'departments'));
    }

    public function store(EmployeeRequest $request)
    {
        Employee::create($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan baru sudah disimpan.');
    }

    public function edit(Employee $employee)
    {
        $departments = Department::latest('created_at')->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $employee->update($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Perubahan data karyawan sudah disimpan.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan sudah dihapus.');
    }
}
