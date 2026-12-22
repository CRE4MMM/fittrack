<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SheetData implements FromArray, WithHeadings, WithTitle
{
    public function __construct(private string $judul, private array $kolom, private array $baris) {}

    public function array(): array
    {
        // Teks berawalan = + - @ diberi petik agar tidak dibaca sebagai rumus
        return array_map(fn ($b) => array_map(
            fn ($v) => is_string($v) && $v !== '-' && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v,
            $b
        ), $this->baris);
    }

    public function headings(): array
    {
        return $this->kolom;
    }

    public function title(): string
    {
        return $this->judul;
    }
}