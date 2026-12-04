@extends('layouts.admin')

@section('title', 'Tambah Motor')

@section('content')
    @include('admin.motors._form', [
        'title' => 'Tambah Motor Baru',
        'description' => 'Lengkapi informasi unit baru untuk ditampilkan pada katalog rental.',
        'action' => route('admin.motors.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Motor',
    ])
@endsection
