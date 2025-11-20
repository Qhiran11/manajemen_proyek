<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $polis = Poli::latest()->paginate(10);
        return view('admin.poli.index', compact('polis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.poli.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_poli' => 'required|string|max:255|unique:polis',
            'deskripsi' => 'nullable|string',
        ]);

        Poli::create($request->all());

        return redirect()->route('admin.poli.index')
                         ->with('success', 'Data Poli berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Poli $poli)
    {
        // Menampilkan detail poli, mungkin dengan daftar dokternya
        $poli->load('dokters'); // Eager load dokternya
        return view('admin.poli.show', compact('poli'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Poli $poli)
    {
        return view('admin.poli.edit', compact('poli'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Poli $poli)
    {
        $request->validate([
            'nama_poli' => 'required|string|max:255|unique:polis,nama_poli,' . $poli->id,
            'deskripsi' => 'nullable|string',
        ]);

        $poli->update($request->all());

        return redirect()->route('admin.poli.index')
                         ->with('success', 'Data Poli berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Poli $poli)
    {
        try {
            $poli->delete();
            return redirect()->route('admin.poli.index')
                             ->with('success', 'Data Poli berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Tangani error jika poli masih terikat (misal: oleh dokter)
            return redirect()->route('admin.poli.index')
                             ->with('error', 'Data Poli tidak dapat dihapus karena masih digunakan oleh data lain.');
        }
    }
}