@extends('layouts.app')
@section('title', 'Kode OTP')

@section('content')
<div class="mx-auto" style="max-width: 28rem">
    <div class="card">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Masukkan kode OTP</h1>
            @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
            <p class="text-body-secondary">Kode 6 angka sudah dikirim ke email kamu.</p>
            <form method="POST" action="{{ route('otp.cek') }}">
                @csrf
                <label for="kode" class="form-label">Kode OTP</label>
                <input type="text" id="kode" name="kode" inputmode="numeric" autocomplete="one-time-code" maxlength="6" autofocus required class="form-control mb-3 @error('kode') is-invalid @enderror">
                @error('kode') <div class="text-danger small mb-3">{{ $message }}</div> @enderror
                <button class="btn btn-primary w-100">Masuk</button>
            </form>
            <p class="text-center mt-3 mb-0"><a href="{{ route('login') }}">Masuk ulang untuk kode baru</a></p>
        </div>
    </div>
</div>
@endsection
