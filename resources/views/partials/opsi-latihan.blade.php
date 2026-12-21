@php
    $katalog = [
        'Kardio' => ['Jalan kaki', 'Lari', 'Treadmill', 'Bersepeda'],
        'Kekuatan' => ['Push up', 'Sit up', 'Squat', 'Angkat beban'],
        'Senam & Fleksibilitas' => ['Senam aerobik', 'Yoga', 'Peregangan'],
    ];
    $dipilih = $dipilih ?? null;
@endphp
<option value="">Pilih latihan</option>
@foreach ($katalog as $kategori => $daftar)
    <optgroup label="{{ $kategori }}">
        @foreach ($daftar as $nama)
            <option value="{{ $nama }}" @selected($dipilih === $nama)>{{ $nama }}</option>
        @endforeach
    </optgroup>
@endforeach
