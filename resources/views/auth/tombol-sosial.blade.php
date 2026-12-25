{{-- Tombol hanya muncul kalau kredensialnya sudah diisi di .env --}}
@foreach (\App\Http\Controllers\SosialController::PENYEDIA as $kunci => $nama)
    @if (config("services.$kunci.client_id"))
        <a data-sosial href="{{ route('sosial.arahkan', $kunci) }}" class="btn btn-outline-secondary btn-lg w-100 mt-3"><i class="bi bi-{{ $kunci }} me-2"></i>Lanjutkan dengan {{ $nama }}</a>
    @endif
@endforeach
