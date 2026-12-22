@php
    $katalog = \App\Models\KategoriLatihan::with('latihan')->orderBy('nama')->get();
    $dipilih = $dipilih ?? null;
@endphp
<option value="">Pilih latihan</option>
@foreach ($katalog as $kategori)
    <optgroup label="{{ $kategori->nama }}">
        @foreach ($kategori->latihan->sortBy('nama_latihan') as $latihan)
            <option value="{{ $latihan->id }}" data-kalori="{{ $latihan->kalori_per_menit }}" data-isian="{{ implode(' ', $latihan->isian()) }}" @selected((string) $dipilih === (string) $latihan->id)>
                {{ $latihan->nama_latihan }}
            </option>
        @endforeach
    </optgroup>
@endforeach
