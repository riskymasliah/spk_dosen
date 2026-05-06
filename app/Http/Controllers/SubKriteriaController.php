<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubKriteria;
use App\Models\Kriteria;

class SubKriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Menghindari N+1 Query Problem dengan menerapkan eager loading
        $subKriterias = SubKriteria::with('kriteria')->get();
        return view('sub_kriteria.index', compact('subKriterias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menarik semua data kriteria untuk digunakan pada Dropdown
        $kriterias = Kriteria::all();
        return view('sub_kriteria.create', compact('kriterias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi Relasional Ketat
        $validated = $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'himpunan'    => 'required|string',
            'keterangan'  => 'required|in:Sangat Kurang,Kurang,Cukup,Baik,Sangat Baik',
            'nilai'       => 'required|in:1,2,3,4,5',
        ]);

        SubKriteria::create($validated);

        return redirect()->route('sub_kriteria.index')->with('success', 'Data Sub Kriteria berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Menggunakan manual parametering untuk perlindungan penamaan route binding
        $subKriteria = SubKriteria::findOrFail($id);
        $kriterias   = Kriteria::all();
        
        return view('sub_kriteria.edit', compact('subKriteria', 'kriterias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $subKriteria = SubKriteria::findOrFail($id);

        $validated = $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'himpunan'    => 'required|string',
            'keterangan'  => 'required|in:Sangat Kurang,Kurang,Cukup,Baik,Sangat Baik',
            'nilai'       => 'required|in:1,2,3,4,5',
        ]);

        $subKriteria->update($validated);

        return redirect()->route('sub_kriteria.index')->with('success', 'Data Sub Kriteria berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $subKriteria = SubKriteria::findOrFail($id);
        
        try {
            $subKriteria->delete();
            return redirect()->route('sub_kriteria.index')->with('success', 'Data Sub Kriteria berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('sub_kriteria.index')->with('error', 'Gagal menghapus! Data Sub Kriteria ini mungkin tertahan akibat kewajiban relasi asing pada tabel lain.');
        }
    }
}
