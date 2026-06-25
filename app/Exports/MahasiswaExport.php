<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MahasiswaExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;

    public function collection()
    {
        return Mahasiswa::all();
    }

    public function headings(): array
    {
        return ['No', 'NIM', 'Nama', 'Jurusan', 'Status Resmi'];
    }

    public function map($mahasiswa): array
    {
        return [
            ++$this->row,
            $mahasiswa->nim,
            $mahasiswa->nama,
            $mahasiswa->jurusan,
            $mahasiswa->terdaftar_resmi ? 'Resmi' : 'Belum Resmi',
        ];
    }
}
