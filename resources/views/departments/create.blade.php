@extends('layouts.app')

@section('title', 'Tambah Departemen')
@section('page-title', 'Tambah Departemen')
@section('page-subtitle', 'Tambahkan departemen baru sebelum dipakai di data karyawan.')

@section('content')
    <div class="panel max-w-2xl">
        <div class="panel-body">
            <form action="{{ route('departments.store') }}" method="POST">
                @include('departments._form', ['submitLabel' => 'Simpan'])
            </form>
        </div>
    </div>
@endsection
