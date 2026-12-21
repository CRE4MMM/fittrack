@extends('layouts.app')
@section('title', 'Ubah template')

@section('content')
<h1 class="h3 mb-3">Ubah template</h1>
@include('partials.prototipe')
@include('template._form', ['d' => [
    'nama' => 'Lari pagi + peregangan',
    'deskripsi' => 'Rutinitas pagi hari kerja.',
    'item' => [
        ['latihan' => 'Lari', 'durasi' => 30, 'jarak' => 4, 'repetisi' => ''],
        ['latihan' => 'Peregangan', 'durasi' => 10, 'jarak' => '', 'repetisi' => ''],
    ],
]])
@endsection
