<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    /**
     * Menampilkan daftar riwayat pendaftaran pasien.
     */
    public function index()
    {
        $riwayats = Pendaftaran::where('pasien_id', Auth::id())
                                ->with(['dokter', 'poli', 'antrian']) // Eager load relasi
                                ->latest('tgl_kunjungan') // Urutkan dari yg terbaru
                                ->paginate(10);
                                
        return view('pasien.riwayat.index', compact('riwayats'));
    }
    
    /**
     * Menampilkan detail satu riwayat (opsional)
     */
    public function show(Pendaftaran $pendaftaran)
    {
        // Pastikan ini punya pasien yg login
        if ($pendaftaran->pasien_id != Auth::id()) {
            abort(403);
        }
        
        $pendaftaran->load(['dokter', 'poli', 'antrian']);
        return view('pasien.riwayat.show', compact('pendaftaran'));
    }
}