@extends('layouts.app')

@section('title', 'Import Absensi')
@section('page-title', 'Import Absensi')
@section('page-subtitle', 'Unggah file Excel, cek dulu hasilnya, lalu simpan jika sudah sesuai.')

@section('content')
    <div class="grid gap-6 xl:grid-cols-[2fr,1fr]">
        <div class="panel">
            <div class="panel-body">
                <form action="{{ route('attendances.preview') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label for="attendance_file" class="form-label">File Excel Absensi</label>
                        <input id="attendance_file" name="attendance_file" type="file" accept=".xlsx" class="form-file">
                        @error('attendance_file')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <button type="submit" class="btn-primary">Tampilkan Preview</button>
                        <a href="{{ route('attendances.index') }}" class="btn-muted">Kembali</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3 class="text-base font-semibold text-slate-800">Format File</h3>
            </div>
            <div class="panel-body text-sm text-slate-600">
                <p class="font-medium text-slate-800">Kolom wajib:</p>
                <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-mono text-xs text-slate-700">
                    employee_id | time_in | time_out
                </div>
                <ul class="mt-4 list-disc space-y-2 pl-5">
                    <li><code>employee_id</code> harus sesuai dengan kolom <code>id</code> pada data employee.</li>
                    <li><code>time_in</code> wajib dan harus valid sebagai tanggal/jam.</li>
                    <li><code>time_out</code> boleh kosong.</li>
                    <li>Data hanya disimpan setelah tombol confirm ditekan pada halaman preview.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
