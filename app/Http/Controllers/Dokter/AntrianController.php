<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AntrianController extends Controller
{
    /**
     * Menampilkan halaman antrian hari ini.
     */
    public function index()
    {
        // Dapatkan data dokter yang sedang login
        $dokter = Auth::user()->dokter;
        
        if (!$dokter) {
            abort(403, 'Anda bukan dokter.');
        }

        $today = Carbon::today();

        // Ambil data antrian berdasarkan pendaftaran yang merujuk ke dokter ini
        $antriansQuery = Antrian::where('tgl_antrian', $today)
                                ->whereHas('pendaftaran', function($query) use ($dokter) {
                                    $query->where('dokter_id', $dokter->id);
                                });

        // Antrian yang sedang dipanggil/diproses
        $antrianDiproses = (clone $antriansQuery)
                            ->whereIn('status', ['dipanggil', 'diproses'])
                            ->orderBy('nomor_antrian', 'asc')
                            ->first();

        // Daftar antrian yang menunggu
        $antrianMenunggu = (clone $antriansQuery)
                            ->where('status', 'menunggu')
                            ->orderBy('nomor_antrian', 'asc')
                            ->paginate(10);
                            
        // Daftar antrian selesai
        $antrianSelesai = (clone $antriansQuery)
                            ->where('status', 'selesai')
                            ->orderBy('nomor_antrian', 'desc')
                            ->paginate(5);

        return view('dokter.antrian.index', compact('antrianDiproses', 'antrianMenunggu', 'antrianSelesai', 'dokter'));
    }

    /**
     * Menampilkan detail satu antrian.
     */
    public function show(Antrian $antrian)
    {
        // Otorisasi dulu
        $this->authorizeDokter($antrian);

        // Load semua relasi yang dibutuhkan
        $antrian->load(['pendaftaran.pasien.pasienDetail', 'pendaftaran.dokter', 'pendaftaran.poli']);
        
        return view('dokter.antrian.show', compact('antrian'));
    }

    /**
     * Memanggil antrian berikutnya.
     */
    public function panggil(Antrian $antrian)
    {
        // Pastikan dokter ini berhak memanggil
        $this->authorizeDokter($antrian);

        // Set semua antrian lain yang 'diproses' menjadi 'menunggu' lagi (opsional, jika ada salah panggil)
        // ... (logika ini bisa disesuaikan) ...

        $antrian->status = 'diproses';
        $antrian->save();

        return redirect()->route('dokter.antrian.index')->with('success', 'Antrian ' . $antrian->nomor_antrian . ' dipanggil.');
    }

    /**
     * Menyelesaikan antrian yang sedang diproses.
     */
    public function selesai(Antrian $antrian)
    {
        $this->authorizeDokter($antrian);

        $antrian->status = 'selesai';
        $antrian->save();
        
        // Update juga status pendaftaran
        $antrian->pendaftaran->status = 'selesai';
        $antrian->pendaftaran->save();

        return redirect()->route('dokter.antrian.index')->with('success', 'Antrian ' . $antrian->nomor_antrian . ' selesai.');
    }
    
    /**
     * Melewati antrian.
     */
    public function lewati(Antrian $antrian)
    {
        $this->authorizeDokter($antrian);

        $antrian->status = 'tidak_hadir';
        $antrian->save();

        return redirect()->route('dokter.antrian.index')->with('success', 'Antrian ' . $antrian->nomor_antrian . ' dilewati.');
    }
    
    /**
     * Helper untuk validasi dokter
     */
    private function authorizeDokter(Antrian $antrian)
    {
        $dokterId = Auth::user()->dokter->id;
        if ($antrian->pendaftaran->dokter_id != $dokterId) {
            abort(403, 'Bukan antrian Anda.');
        }
    }
}