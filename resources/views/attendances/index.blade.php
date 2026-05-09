@extends('layouts.app')

@section('title', 'Data Absensi')
@section('page-title', 'Data Absensi')
@section('page-subtitle', 'Lihat data absensi dan jalankan impor file Excel bila diperlukan.')

@section('content')
    <div class="panel">
        <div class="panel-header flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <form action="{{ route('attendances.index') }}" method="GET" class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                <div>
                    <label for="employee_id" class="form-label">Cari Employee ID</label>
                    <input id="employee_id" name="employee_id" type="text" value="{{ $filters['employee_id'] ?? '' }}" class="form-input">
                </div>
                <div>
                    <label for="employee_name" class="form-label">Cari Nama Karyawan</label>
                    <input id="employee_name" name="employee_name" type="text" value="{{ $filters['employee_name'] ?? '' }}" class="form-input">
                </div>
                <div>
                    <label for="date" class="form-label">Tanggal</label>
                    <input id="date" name="date" type="date" value="{{ $filters['date'] ?? '' }}" class="form-input">
                </div>
                <div class="md:col-span-2 xl:col-span-3 flex flex-wrap gap-3">
                    <button type="submit" class="btn-primary">Cari</button>
                    <a href="{{ route('attendances.index') }}" class="btn-muted">Reset</a>
                </div>
            </form>
            <a href="{{ route('attendances.import.form') }}" class="btn-primary">Import Excel</a>
        </div>
        <div class="table-wrap">
            <table class="table-default">
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td class="font-mono text-xs text-slate-700">{{ $attendance->employee_id }}</td>
                            <td>{{ optional($attendance->employee)->full_name ?: '-' }}</td>
                            <td>{{ optional(optional($attendance->employee)->department)->dept_name ?: '-' }}</td>
                            <td>{{ optional($attendance->time_in)->format('d M Y H:i:s') }}</td>
                            <td>{{ optional($attendance->time_out)->format('d M Y H:i:s') ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-slate-500">Belum ada data absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-6 py-4">
            {{ $attendances->links() }}
        </div>
    </div>
@endsection
