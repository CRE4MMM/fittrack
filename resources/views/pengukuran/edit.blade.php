@extends('layouts.app')
@section('title', 'Ubah pengukuran')

@section('content')
<h1 class="h3 mb-3">Ubah pengukuran</h1>
@include('partials.prototipe')
@include('pengukuran._form', ['d' => ['tanggal' => '2026-12-19', 'berat' => 66.5, 'pinggang' => 78, 'catatan' => 'Pagi, sebelum sarapan']])
@endsection
