@extends('layouts.app')
@section('title', 'Ubah latihan')

@section('content')
<h1 class="h3 mb-3">Ubah log latihan</h1>
@include('partials.prototipe')
@include('log._form', ['d' => [
    'latihan' => 'Lari', 'tanggal' => '2026-12-19', 'durasi' => 30, 'jarak' => 4.5,
    'kalori' => 300, 'catatan' => 'Lari pagi di taman.', 'foto' => 'bukti-lari.jpg',
]])
@endsection
