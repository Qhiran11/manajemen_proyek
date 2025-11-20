<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasienDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'no_ktp',
        'tgl_lahir',
        'alamat',
        'no_hp',
    ];

    /**
     * Relasi one-to-one (inverse) ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}