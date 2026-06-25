<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Menentukan nama tabel (opsional, Laravel otomatis membaca 'mahasiswas')
    protected $table = 'mahasiswas';

    // Field yang boleh diisi secara massal
    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'terdaftar_resmi'
    ];

    // Casting tipe data
    protected $casts = [
        'terdaftar_resmi' => 'boolean', // Memastikan nilainya selalu true/false (1/0)
    ];

    /**
     * Relasi: 1 Mahasiswa hanya memiliki 1 Pendaftaran (Anggota UKM)
     */
    public function anggotaUkm()
    {
        return $this->hasOne(AnggotaUkm::class, 'mahasiswa_id', 'id');
    }
}
