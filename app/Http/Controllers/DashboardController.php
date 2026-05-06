<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Kriteria;
use App\Models\User;
use App\Models\PenilaianKuesioner;

class DashboardController extends Controller
{
    /**
     * Mengumpulkan ringkasan agregat data dari relasi utama database dan meramunya untuk Dashboard
     */
    public function index()
    {
        $totalDosen = Dosen::count();
        $totalKriteria = Kriteria::count();
        $totalUser = User::count();
        $totalPenilaian = PenilaianKuesioner::count();

        return view('dashboard', compact(
            'totalDosen',
            'totalKriteria',
            'totalUser',
            'totalPenilaian'
        ));
    }
}
