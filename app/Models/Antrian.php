<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    protected $fillable = [
        'pendaftaran_id',
        'nomor_antrian',
        'tgl_antrian',
        'status',
    ];

    /**
     * Relasi one-to-one (inverse) ke Pendaftaran
     */
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}