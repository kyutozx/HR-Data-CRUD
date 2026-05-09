@extends('layouts.app')

@section('title', 'Dashboard HR')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data utama dan absensi terakhir.')

@section('content')
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="panel panel-body">
            <p class="text-sm text-slate-500">Departemen</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['departments'] }}</p>
        </div>
        <div class="panel panel-body">
            <p class="text-sm text-slate-500">Karyawan</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['employees'] }}</p>
        </div>
        <div class="panel panel-body">
            <p class="text-sm text-slate-500">Data Absensi</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['attendances'] }}</p>
        </div>
        <div class="panel panel-body">
            <p class="text-sm text-slate-500">Absensi Hari Ini</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['today_attendances'] }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="panel">
            <div class="panel-header flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-800">Karyawan Terbaru</h3>
                <a href="{{ route('employees.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat semua</a>
            </div>
            <div class="table-wrap">
                <table class="table-default">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Departemen</th>
                            <th>Tanggal Masuk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($latestEmployees as $employee)
                            <tr>
                                <td class="font-mono text-xs text-slate-700">{{ $employee->id }}</td>
                                <td>{{ $employee->nik }}</td>
                                <td>{{ $employee->full_name }}</td>
                                <td>{{ optional($employee->department)->dept_name ?: '-' }}</td>
                                <td>{{ optional($employee->join_date)->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-slate-500">Belum ada data karyawan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-800">Absensi Terakhir</h3>
                <a href="{{ route('attendances.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat semua</a>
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
                        @forelse ($latestAttendances as $attendance)
                            <tr>
                                <td class="font-mono text-xs text-slate-700">{{ $attendance->employee_id }}</td>
                                <td>{{ optional($attendance->employee)->full_name ?: '-' }}</td>
                                <td>{{ optional(optional($attendance->employee)->department)->dept_name ?: '-' }}</td>
                                <td>{{ optional($attendance->time_in)->format('d M Y H:i') }}</td>
                                <td>{{ optional($attendance->time_out)->format('d M Y H:i') ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-slate-500">Belum ada data absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
