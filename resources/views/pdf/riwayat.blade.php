<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h2>Riwayat FitTrack</h2>
    <p>{{ $pengguna }} | Dicetak {{ now()->format('d/m/Y') }}</p>

    @foreach ($bagian as $judul => [$kolom, $baris])
        <h3>{{ $judul }}</h3>
        <table>
            <thead>
                <tr>@foreach ($kolom as $k)<th>{{ $k }}</th>@endforeach</tr>
            </thead>
            <tbody>
                @forelse ($baris as $b)
                    <tr>@foreach ($b as $sel)<td>{{ $sel }}</td>@endforeach</tr>
                @empty
                    <tr><td colspan="{{ count($kolom) }}">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endforeach
</body>
</html>