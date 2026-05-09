<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use Illuminate\Database\QueryException;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $department = new Department();

        return view('departments.create', compact('department'));
    }

    public function store(DepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()
            ->route('departments.index')
            ->with('success', 'Departemen baru sudah disimpan.');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(DepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return redirect()
            ->route('departments.index')
            ->with('success', 'Perubahan departemen sudah disimpan.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Departemen ini masih dipakai di data karyawan, jadi belum bisa dihapus.');
        }

        try {
            $department->delete();
        } catch (QueryException $exception) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Departemen tidak berhasil dihapus.');
        }

        return redirect()
            ->route('departments.index')
            ->with('success', 'Departemen sudah dihapus.');
    }
}
