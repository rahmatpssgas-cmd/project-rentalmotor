@extends('layouts.admin')

@section('title', 'Edit Motor')

@section('content')
    @include('admin.motors._form', [
        'title' => 'Edit '.$motor->nama_motor,
        'description' => 'Perbarui informasi unit, harga sewa, foto, atau status ketersediaan.',
        'action' => route('admin.motors.update', $motor),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
