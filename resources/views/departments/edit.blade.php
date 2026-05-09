@extends('layouts.app')

@section('title', 'Ubah Departemen')
@section('page-title', 'Ubah Departemen')
@section('page-subtitle', 'Perbarui nama departemen bila memang ada perubahan.')

@section('content')
    <div class="panel max-w-2xl">
        <div class="panel-body">
            <form action="{{ route('departments.update', $department) }}" method="POST">
                @method('PUT')
                @include('departments._form', ['submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
