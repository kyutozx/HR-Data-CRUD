@extends('layouts.app')

@section('title', 'Tambah Karyawan')
@section('page-title', 'Tambah Karyawan')
@section('page-subtitle', 'Isi data karyawan baru sesuai kebutuhan tabel employee.')

@section('content')
    <div class="panel">
        <div class="panel-body">
            <form action="{{ route('employees.store') }}" method="POST">
                @include('employees._form', ['submitLabel' => 'Simpan'])
            </form>
        </div>
    </div>
@endsection
