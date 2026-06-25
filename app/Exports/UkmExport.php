<?php

namespace App\Exports;

use App\Models\Ukm;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UkmExport implements FromCollection, WithHeadings, WithMapping
{
    private $row = 0;

    public function collection()
    {
        return Ukm::all();
    }

    public function headings(): array
    {
        return ['No', 'Nama UKM', 'Deskripsi'];
    }

    public function map($ukm): array
    {
        return [
            ++$this->row,
            $ukm->nama_ukm,
            $ukm->deskripsi,
        ];
    }
}
