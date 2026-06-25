<?php

namespace App\Exports;

use App\Models\AnggotaUkm;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class AnggotaExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;

    public function collection()
    {
        // Panggil relasinya juga supaya tidak error N+1
        return AnggotaUkm::with(['mahasiswa', 'ukm'])->get();
    }

    public function headings(): array
    {
        return ['No', 'NIM', 'Nama Mahasiswa', 'UKM Pilihan', 'Tanggal Daftar'];
    }

    public function map($anggota): array
    {
        return [
            ++$this->row,
            $anggota->mahasiswa->nim,
            $anggota->mahasiswa->nama,
            $anggota->ukm->nama_ukm,
            Carbon::parse($anggota->tanggal_daftar)->format('d M Y'),
        ];
    }
}
