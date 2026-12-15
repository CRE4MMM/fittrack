@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="h3 mb-3">Masuk</h1>
        @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="mt-3">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
</div>
@endsection
