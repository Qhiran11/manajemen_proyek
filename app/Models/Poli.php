<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_poli',
        'deskripsi',
    ];

    /**
     * Relasi one-to-many ke Dokter
     */
    public function dokters()
    {
        return $this->hasMany(Dokter::class);
    }
    
    /**
     * Relasi one-to-many ke Pendaftaran
     */
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }
}