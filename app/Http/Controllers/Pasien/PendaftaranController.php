<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Antrian;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan form pendaftaran (di Dashboard Pasien)
     */
    public function create()
    {
        $polis = Poli::orderBy('nama_poli', 'asc')->get();
        
        // Cek apakah pasien sudah punya pendaftaran hari ini
        $antrianHariIni = $this->getAntrianHariIni();

        return view('pasien.dashboard', compact('polis', 'antrianHariIni'));
    }

    /**
     * Menyimpan pendaftaran baru dan membuat nomor antrian.
     */
    public function store(Request $request)
    {
        $request->validate([
            'poli_id' => 'required|exists:polis,id',
            'dokter_id' => 'required|exists:dokters,id',
            'tgl_kunjungan' => 'required|date|after_or_equal:today',
            'keluhan' => 'nullable|string',
        ]);
        
        $pasienId = Auth::id();
        $tglKunjungan = Carbon::parse($request->tgl_kunjungan);

        // Cek apakah pasien sudah mendaftar di tanggal tersebut
        $sudahMendaftar = Pendaftaran::where('pasien_id', $pasienId)
                                     ->where('tgl_kunjungan', $tglKunjungan->format('Y-m-d'))
                                     ->exists();
                                     
        if ($sudahMendaftar) {
             return redirect()->back()
                             ->with('error', 'Anda sudah terdaftar untuk kunjungan di tanggal tersebut.');
        }
        
        // TODO: Cek apakah dokter libur/tidak ada jadwal di hari itu
        // ...

        // 1. Buat Pendaftaran
        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasienId,
            'dokter_id' => $request->dokter_id,
            'poli_id' => $request->poli_id,
            'tgl_kunjungan' => $tglKunjungan,
            'keluhan' => $request->keluhan,
            'status' => 'direncanakan',
        ]);

        // 2. Buat Nomor Antrian
        // Cari nomor antrian terakhir untuk dokter & tgl tersebut
        $nomorTerakhir = Antrian::where('tgl_antrian', $tglKunjungan->format('Y-m-d'))
                                ->whereHas('pendaftaran', function($q) use ($request) {
                                    $q->where('dokter_id', $request->dokter_id);
                                })
                                ->max('nomor_antrian');
                                
        $nomorBaru = $nomorTerakhir + 1;

        Antrian::create([
            'pendaftaran_id' => $pendaftaran->id,
            'nomor_antrian' => $nomorBaru,
            'tgl_antrian' => $tglKunjungan,
            'status' => 'menunggu',
        ]);

        return redirect()->route('dashboard') // (atau route('pasien.riwayat.index'))
                         ->with('success', 'Pendaftaran berhasil. Nomor antrian Anda: ' . $nomorBaru);
    }
    
    
    // --- Helper AJAX (Opsional tapi sangat direkomendasikan) ---
    
    /**
     * API kecil untuk get dokter berdasarkan poli
     */
    public function getDokterByPoli(Request $request)
    {
        $dokters = Dokter::where('poli_id', $request->poli_id)->orderBy('nama_lengkap', 'asc')->get();
        return response()->json($dokters);
    }
    
    /**
     * API kecil untuk get jadwal dokter
     */
    public function getJadwalByDokter(Request $request)
    {
        // Konversi tgl_kunjungan (misal: 2025-11-06) menjadi nama hari (Kamis)
        $namaHari = Carbon::parse($request->tgl_kunjungan)->translatedFormat('l'); // 'l' = nama hari
        
        $jadwal = JadwalDokter::where('dokter_id', $request->dokter_id)
                               ->where('hari', $namaHari)
                               ->first();
                               
        return response()->json($jadwal);
    }
    
    /**
     * Helper untuk cek antrian hari ini
     */
    private function getAntrianHariIni()
    {
        return Antrian::where('tgl_antrian', Carbon::today())
                      ->whereHas('pendaftaran', function($q) {
                          $q->where('pasien_id', Auth::id());
                      })
                      ->with(['pendaftaran.dokter', 'pendaftaran.poli'])
                      ->first();
    }
}