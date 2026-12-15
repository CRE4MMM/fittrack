@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="h3 mb-3">Daftar</h1>
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="text" name="nama" value="{{ old('nama') }}" class="form-control mb-3" placeholder="Nama" required>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password (min. 8 karakter)" required>
            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Ulangi password" required>
            <button class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="mt-3">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
