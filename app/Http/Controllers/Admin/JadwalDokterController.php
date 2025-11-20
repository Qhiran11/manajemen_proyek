<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalDokter;
use App\Models\Dokter;
use Illuminate\Http\Request;

class JadwalDokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jadwals = JadwalDokter::with('dokter')->latest()->paginate(10);
        return view('admin.jadwal.index', compact('jadwals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dokters = Dokter::orderBy('nama_lengkap', 'asc')->get();
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        return view('admin.jadwal.create', compact('dokters', 'hari'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);
        
        // Cek agar jadwal tidak tumpang tindih (opsional tapi bagus)
        // ... (logika cek tumpang tindih) ...

        JadwalDokter::create($request->all());

        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal Dokter berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(JadwalDokter $jadwalDokter)
    {
        // Menampilkan detail jadwal, lengkap dengan dokternya
        $jadwalDokter->load('dokter.poli');
        return view('admin.jadwal.show', compact('jadwalDokter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JadwalDokter $jadwalDokter)
    {
        $dokters = Dokter::orderBy('nama_lengkap', 'asc')->get();
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        
        // $jadwalDokter sudah otomatis di-inject oleh Laravel
        return view('admin.jadwal.edit', compact('jadwalDokter', 'dokters', 'hari'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JadwalDokter $jadwalDokter)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);
        
        $jadwalDokter->update($request->all());

        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal Dokter berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JadwalDokter $jadwalDokter)
    {
        $jadwalDokter->delete();
        return redirect()->route('admin.jadwal.index')
                         ->with('success', 'Jadwal Dokter berhasil dihapus.');
    }
}