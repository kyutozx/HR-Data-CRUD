@extends('layouts.app')

@section('title', 'Data Karyawan')
@section('page-title', 'Data Karyawan')
@section('page-subtitle', 'Kelola data karyawan beserta departemen dan masa kerjanya.')

@section('content')
    <div class="panel">
        <div class="panel-header flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <form action="{{ route('employees.index') }}" method="GET" class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
                <div>
                    <label for="nik" class="form-label">Cari NIK</label>
                    <input id="nik" name="nik" type="text" value="{{ $filters['nik'] ?? '' }}" class="form-input" placeholder="13 digit">
                </div>
                <div>
                    <label for="full_name" class="form-label">Cari Nama</label>
                    <input id="full_name" name="full_name" type="text" value="{{ $filters['full_name'] ?? '' }}" class="form-input">
                </div>
                <div>
                    <label for="department" class="form-label">Cari Departemen</label>
                    <input id="department" name="department" type="text" value="{{ $filters['department'] ?? '' }}" class="form-input">
                </div>
                <div>
                    <label for="designation" class="form-label">Cari Jabatan</label>
                    <input id="designation" name="designation" type="text" value="{{ $filters['designation'] ?? '' }}" class="form-input">
                </div>
                <div class="md:col-span-2 xl:col-span-4 flex flex-wrap gap-3">
                    <button type="submit" class="btn-primary">Cari</button>
                    <a href="{{ route('employees.index') }}" class="btn-muted">Reset</a>
                </div>
            </form>
            <a href="{{ route('employees.create') }}" class="btn-primary">Tambah Karyawan</a>
        </div>
        <div class="table-wrap">
            <table class="table-default">
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Gender</th>
                        <th>Tanggal Masuk</th>
                        <th class="w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($employees as $employee)
                        <tr>
                            <td class="font-mono text-xs text-slate-700">{{ $employee->id }}</td>
                            <td class="font-medium text-slate-900">{{ $employee->nik }}</td>
                            <td>
                                <div>{{ $employee->full_name }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $employee->phone_no }}</div>
                            </td>
                            <td>{{ optional($employee->department)->dept_name ?: '-' }}</td>
                            <td>{{ $employee->designation }}</td>
                            <td>{{ $employee->gender }}</td>
                            <td>{{ optional($employee->join_date)->format('d M Y') }}</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn-secondary">Ubah</a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Hapus data karyawan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-slate-500">Belum ada data karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-6 py-4">
            {{ $employees->links() }}
        </div>
    </div>
@endsection
