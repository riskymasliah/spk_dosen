<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriterias = Kriteria::all();
        return view('kriteria.index', compact('kriterias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kriteria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Ketat
        $validated = $request->validate([
            'kode' => 'required|unique:kriteria,kode',
            'nama_kriteria' => 'required',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric',
        ]);

        // 2. Simpan Data
        Kriteria::create($validated);

        // 3. Flash Message & Redirect
        return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kriteria $kriterium)
    {
        // Parameter Laravel router default menjadi $kriterium jika mengikut konvensi
        // Kita binding $kriterium ke view sebagai $kriteria
        return view('kriteria.edit', ['kriteria' => $kriterium]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kriteria $kriterium)
    {
        // 1. Validasi Ketat, perhatikan pengecualian unique untuk ID yg sedang diupdate
        $validated = $request->validate([
            'kode' => 'required|unique:kriteria,kode,' . $kriterium->id,
            'nama_kriteria' => 'required',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric',
        ]);

        // 2. Update Data
        $kriterium->update($validated);

        // 3. Flash Message & Redirect
        return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kriteria $kriterium)
    {
        try {
            // Blok mencoba hapus
            $kriterium->delete();
            return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil dihapus!');
        } catch (\Exception $e) {
            // Tangkap exception (misal: foreign key constraint fail / data dipakai)
            return redirect()->route('kriteria.index')->with('error', 'Gagal menghapus! Data Kriteria ini mungkin sedang digunakan atau terkait dengan tabel lain.');
        }
    }
}
