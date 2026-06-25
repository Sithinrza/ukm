<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaUkm extends Model
{
    use HasFactory;

    protected $table = 'anggota_ukms';

    protected $fillable = [
        'mahasiswa_id',
        'ukm_id',
        'tanggal_daftar'
    ];

    protected $casts = [
        'tanggal_daftar' => 'date', // Otomatis dicast menjadi instance Carbon/Tanggal
    ];

    /**
     * Relasi: Anggota ini adalah mahasiswa siapa?
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id', 'id');
    }

    /**
     * Relasi: Anggota ini tergabung di UKM apa?
     */
    public function ukm()
    {
        return $this->belongsTo(Ukm::class, 'ukm_id', 'id');
    }
}
