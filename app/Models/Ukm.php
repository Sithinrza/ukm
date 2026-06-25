<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ukm extends Model
{
    use HasFactory;

    protected $table = 'ukms';

    protected $fillable = [
        'nama_ukm',
        'deskripsi'
    ];

    /**
     * Relasi: 1 UKM memiliki banyak Anggota
     */
    public function anggota()
    {
        return $this->hasMany(AnggotaUkm::class, 'ukm_id', 'id');
    }
}
