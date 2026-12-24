@extends('layouts.app')
@section('title', 'Verifikasi email')

@section('content')
<div class="mx-auto" style="max-width: 28rem">
    <div class="card">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Verifikasi email kamu</h1>
            @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
            <p>Kami mengirim kode 6 angka ke <strong>{{ auth()->user()->email }}</strong>. Cek inbox dan folder spam.</p>
            <form method="POST" action="{{ route('verification.kode') }}" class="mb-3">
                @csrf
                <label for="kode" class="form-label">Kode verifikasi</label>
                <input type="text" id="kode" name="kode" inputmode="numeric" autocomplete="one-time-code" maxlength="6" autofocus required oninput="if (/^\d{6}$/.test(this.value)) this.form.requestSubmit()" class="form-control mb-3 @error('kode') is-invalid @enderror">
                @error('kode') <div class="text-danger small mb-3">{{ $message }}</div> @enderror
                <button class="btn btn-primary w-100">Verifikasi</button>
            </form>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button class="btn btn-outline-primary w-100">Kirim ulang kode</button>
            </form>
            <p class="text-center text-body-secondary small mt-3 mb-1">Kode berlaku 10 menit.</p>
            <details class="mt-3" @error('email') open @enderror>
                <summary class="text-center">Email salah? Ganti di sini</summary>
                <form method="POST" action="{{ route('verification.ganti') }}" class="mt-3">
                    @csrf
                    <label for="email" class="form-label">Email baru</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="form-control mb-2 @error('email') is-invalid @enderror">
                    @error('email') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                    <button class="btn btn-outline-primary w-100">Ganti dan kirim kode</button>
                </form>
            </details>
        </div>
    </div>
</div>
@endsection
