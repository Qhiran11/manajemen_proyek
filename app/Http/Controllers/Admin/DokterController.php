<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load relasi poli dan user
        $dokters = Dokter::with(['poli', 'user'])->latest()->paginate(10);
        return view('admin.dokter.index', compact('dokters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $polis = Poli::orderBy('nama_poli', 'asc')->get();
        
        // Ambil user dengan role 'dokter' yang BELUM terikat ke data dokter manapun
        $users = User::where('role', 'dokter')
                     ->whereDoesntHave('dokter')
                     ->get();

        return view('admin.dokter.create', compact('polis', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:dokters,user_id',
            'poli_id' => 'required|exists:polis,id',
            'nama_lengkap' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_sip' => 'required|string|max:255|unique:dokters,no_sip',
        ]);

        Dokter::create($request->all());

        return redirect()->route('admin.dokter.index')
                         ->with('success', 'Data Dokter berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dokter $dokter)
    {
        // Menampilkan detail dokter, lengkap dengan user, poli, dan jadwal
        $dokter->load(['user', 'poli', 'jadwalDokters']);
        return view('admin.dokter.show', compact('dokter'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dokter)
    {
        $polis = Poli::orderBy('nama_poli', 'asc')->get();
        
        // Ambil user 'dokter' yang belum terikat, ATAU user yang saat ini terikat ke dokter ini
        $users = User::where('role', 'dokter')
                     ->whereDoesntHave('dokter')
                     ->orWhere('id', $dokter->user_id)
                     ->get();

        return view('admin.dokter.edit', compact('dokter', 'polis', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokter $dokter)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:dokters,user_id,' . $dokter->id,
            'poli_id' => 'required|exists:polis,id',
            'nama_lengkap' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_sip' => 'required|string|max:255|unique:dokters,no_sip,' . $dokter->id,
        ]);

        $dokter->update($request->all());

        return redirect()->route('admin.dokter.index')
                         ->with('success', 'Data Dokter berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokter $dokter)
    {
         try {
            $dokter->delete();
            return redirect()->route('admin.dokter.index')
                             ->with('success', 'Data Dokter berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.dokter.index')
                             ->with('error', 'Data Dokter tidak dapat dihapus karena masih digunakan (misal: oleh jadwal atau pendaftaran).');
        }
    }
}