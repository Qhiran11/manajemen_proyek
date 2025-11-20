<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'poli_id',
        'nama_lengkap',
        'spesialisasi',
        'no_sip',
    ];

    /**
     * Relasi one-to-one (inverse) ke User (untuk login)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi many-to-one (inverse) ke Poli
     */
    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }

    /**
     * Relasi one-to-many ke JadwalDokter
     */
    public function jadwalDokters()
    {
        return $this->hasMany(JadwalDokter::class);
    }
    
    /**
     * Relasi one-to-many ke Pendaftaran
     */
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'dokter_id');
    }
}