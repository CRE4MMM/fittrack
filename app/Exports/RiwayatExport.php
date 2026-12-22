<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RiwayatExport implements Export, WithMultipleSheets
{
    public function __construct(private array $bagian) {}

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->bagian as $judul => [$kolom, $baris]) {
            $sheets[] = new SheetData($judul, $kolom, $baris);
        }

        return $sheets;
    }
}