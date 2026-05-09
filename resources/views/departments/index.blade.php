@extends('layouts.app')

@section('title', 'Data Departemen')
@section('page-title', 'Data Departemen')
@section('page-subtitle', 'Kelola daftar departemen yang dipakai di data karyawan.')

@section('content')
    <div class="panel">
        <div class="panel-header flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-semibold text-slate-800">Daftar Departemen</h3>
                <p class="mt-1 text-sm text-slate-500">Departemen yang masih dipakai karyawan tidak bisa dihapus.</p>
            </div>
            <a href="{{ route('departments.create') }}" class="btn-primary">Tambah Departemen</a>
        </div>
        <div class="table-wrap">
            <table class="table-default">
                <thead>
                    <tr>
                        <th>Nama Departemen</th>
                        <th>Jumlah Karyawan</th>
                        <th>Terakhir Diubah</th>
                        <th class="w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($departments as $department)
                        <tr>
                            <td class="font-medium text-slate-900">{{ $department->dept_name }}</td>
                            <td>{{ $department->employees_count }}</td>
                            <td>{{ $department->updated_at->format('d M Y H:i') }}</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('departments.edit', $department) }}" class="btn-secondary">Ubah</a>
                                    <form action="{{ route('departments.destroy', $department) }}" method="POST" onsubmit="return confirm('Hapus departemen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-slate-500">Belum ada data departemen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-6 py-4">
            {{ $departments->links() }}
        </div>
    </div>
@endsection
