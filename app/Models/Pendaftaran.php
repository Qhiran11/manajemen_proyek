<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'poli_id',
        'tgl_kunjungan',
        'keluhan',
        'status',
    ];

    /**
     * Relasi many-to-one (inverse) ke User (Pasien)
     */
    public function pasien()
    {
        return $this->belongsTo(User::class, 'pasien_id');
    }

    /**
     * Relasi many-to-one (inverse) ke Dokter
     */
    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    /**
     * Relasi many-to-one (inverse) ke Poli
     */
    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }

    /**
     * Relasi one-to-one ke Antrian
     */
    public function antrian()
    {
        return $this->hasOne(Antrian::class);
    }
}