@extends('layouts.app')
@section('title', 'Ubah target')

@section('content')
<h1 class="h3 mb-3">Ubah target</h1>
@include('partials.prototipe')
@include('target._form', ['d' => ['jenis' => 'total_latihan', 'nilai' => 12, 'tenggat' => '2026-12-31']])
@endsection
