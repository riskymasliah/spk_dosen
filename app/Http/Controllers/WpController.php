<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WpCalculationService;
use App\Models\Dosen;

class WpController extends Controller
{
    /**
     * Display a ranking of Dosen based on WP calculation.
     */
    public function index()
    {
        // 1. Jalankan perhitungan WP untuk memastikan data hasil_wp selalu up-to-date
        (new WpCalculationService())->calculate();

        // 2. Ambil data dosen beserta relasi hasilWp-nya menggunakan Eloquent
        // 3. Urutkan berdasarkan kolom vektor_v dari tabel hasil_wp secara Descending
        $rankingDosen = Dosen::select('dosen.*')
            ->join('hasil_wp', 'dosen.id', '=', 'hasil_wp.dosen_id')
            ->with(['hasilWp', 'user'])
            ->orderBy('hasil_wp.vektor_v', 'desc')
            ->get();

        // 4. Lempar data tersebut ke view perhitungan.index
        return view('perhitungan.index', compact('rankingDosen'));
    }
}
