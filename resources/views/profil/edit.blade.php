@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<h1 class="h3 mb-3">Profil</h1>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if ($user->foto_profil)
                            <img src="{{ asset('storage/'.$user->foto_profil) }}" alt="Foto profil" class="rounded-circle object-fit-cover" width="96" height="96">
                        @else
                            <i class="bi bi-person-circle display-1 text-body-secondary"></i>
                        @endif
                        <div class="flex-grow-1">
                            <label for="foto" class="form-label">Foto profil</label>
                            <input type="file" id="foto" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror">
                            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB.</div>
                        </div>
                    </div>

                    @foreach ([
                        'nama' => ['Nama', 'text', $user->nama],
                        'email' => ['Email', 'email', $user->email],
                        'tanggal_lahir' => ['Tanggal lahir', 'date', $user->tanggal_lahir?->format('Y-m-d')],
                    ] as $field => [$label, $type, $nilai])
                        <div class="mb-3">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $nilai) }}" class="form-control @error($field) is-invalid @enderror">
                            @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach

                    <button class="btn btn-primary">Simpan profil</button>
                </form>

                @if ($user->foto_profil)
                    <form method="POST" action="{{ route('profil.foto.hapus') }}" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus foto</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3">Ganti password</h2>
                <form method="POST" action="{{ route('profil.password') }}">
                    @csrf
                    @method('PUT')

                    @foreach (array_merge($user->punya_password ? ['password_lama' => 'Password lama'] : [], ['password' => 'Password baru (min. 8 karakter)', 'password_confirmation' => 'Ulangi password baru']) as $field => $label)
                        <div class="mb-3">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input type="password" id="{{ $field }}" name="{{ $field }}" class="form-control @error($field, 'password') is-invalid @enderror">
                            @error($field, 'password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach

                    <button class="btn btn-outline-primary">Ganti password</button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Cara masuk</h2>
                @php
                    $daftarCara = ['email' => ['Email dan password', 'envelope'], 'google' => ['Google', 'google'], 'github' => ['GitHub', 'github']];
                    $cara = $daftarCara[request()->cookie('masuk_via')] ?? null;
                @endphp
                @if ($cara)
                    <p class="mb-2">Kamu masuk lewat <strong><i class="bi bi-{{ $cara[1] }}"></i> {{ $cara[0] }}</strong></p>
                @else
                    <p class="mb-2">Keluar lalu masuk lagi untuk melihat cara masukmu.</p>
                @endif
                <p class="small text-body-secondary mb-0">
                    Google: {{ $user->google_id ? 'tersambung' : 'belum tersambung' }}.
                    GitHub: {{ $user->github_id ? 'tersambung' : 'belum tersambung' }}.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
