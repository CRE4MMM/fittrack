@extends('layouts.app')
@section('title', 'Ubah latihan')

@section('content')
<a href="{{ route('log-latihan.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a>
<div class="d-flex align-items-center gap-3 my-3">
    <span class="stat-icon"><i class="bi bi-pencil"></i></span>
    <h1 class="fit-title h3 mb-0">Ubah log latihan</h1>
</div>
@include('log._form')
@endsection
