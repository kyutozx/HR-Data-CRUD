@extends('layouts.app')

@section('title', 'Preview Import Absensi')
@section('page-title', 'Preview Import Absensi')
@section('page-subtitle', 'Periksa data valid dan data yang masih bermasalah sebelum disimpan.')

@section('content')
    <div class="mb-6 grid gap-4 md:grid-cols-3">
        <div class="panel panel-body">
            <p class="text-sm text-slate-500">Total Baris</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $summary['total'] }}</p>
        </div>
        <div class="panel panel-body">
            <p class="text-sm text-slate-500">Baris Valid</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-600">{{ $summary['valid'] }}</p>
        </div>
        <div class="panel panel-body">
            <p class="text-sm text-slate-500">Baris Bermasalah</p>
            <p class="mt-2 text-2xl font-semibold text-red-600">{{ $summary['invalid'] }}</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-semibold text-slate-800">Hasil Preview</h3>
                <p class="mt-1 text-sm text-slate-500">Baris yang bermasalah ditandai warna merah dan tidak ikut disimpan.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('attendances.import.form') }}" class="btn-muted">Ganti File</a>
                <form action="{{ route('attendances.confirm') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary" {{ $summary['valid'] === 0 ? 'disabled' : '' }}>Simpan Data Valid</button>
                </form>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table-default">
                <thead>
                    <tr>
                        <th>Baris</th>
                        <th>Status</th>
                        <th>Employee ID</th>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @foreach ($previewRows as $row)
                        <tr class="{{ $row['is_valid'] ? '' : 'bg-red-50' }}">
                            <td>{{ $row['row_number'] }}</td>
                            <td>
                                <span class="{{ $row['is_valid'] ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }} inline-flex rounded-full px-2.5 py-1 text-xs font-semibold">
                                    {{ $row['is_valid'] ? 'Valid' : 'Invalid' }}
                                </span>
                            </td>
                            <td class="font-mono text-xs text-slate-700">{{ $row['employee_id'] ?: '-' }}</td>
                            <td>{{ $row['employee_name'] ?: '-' }}</td>
                            <td>{{ $row['department_name'] ?: '-' }}</td>
                            <td>{{ $row['time_in'] ?: $row['time_in_raw'] ?: '-' }}</td>
                            <td>{{ $row['time_out'] ?: $row['time_out_raw'] ?: '-' }}</td>
                            <td>
                                @if (count($row['errors']) > 0)
                                    <ul class="list-disc pl-5 text-sm text-red-700">
                                        @foreach ($row['errors'] as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-slate-500">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
