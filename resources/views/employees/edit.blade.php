@extends('layouts.app')

@section('title', 'Ubah Karyawan')
@section('page-title', 'Ubah Karyawan')
@section('page-subtitle', 'Perbarui data yang sudah ada lalu simpan kembali.')

@section('content')
    <div class="panel">
        <div class="panel-body">
            <form action="{{ route('employees.update', $employee) }}" method="POST">
                @method('PUT')
                @include('employees._form', ['submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
