<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\PenilaianKuesioner;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    /**
     * Menampilkan daftar para dosen untuk dievaluasi oleh pengguna yang sedang aktif (login).
     */
    public function index()
    {
        // 1. Ambil ID relasi User dari sesi Auth yang sedang aktif
        $userId = Auth::id();
        
        // 2. Tarik daftar Dosen beserta entitas Penilaian namun dengan sub-constraint hanya bagi penilai ID terkait tadi
        $dosens = Dosen::with(['user', 'penilaianKuesioner' => function($query) use ($userId) {
            $query->where('evaluator_id', $userId);
        }])->get();

        // 3. Masukkan ke interface view utama Kuesioner
        return view('penilaian.index', compact('dosens'));
    }

    /**
     * Menampilkan formulir input kuesioner parameter Penilaian (Q1-Q5).
     */
    public function showForm($dosen_id)
    {
        // Temukan dosen secara spesifik untuk diulas relasinya
        $dosen = Dosen::with('user')->findOrFail($dosen_id);
        
        // Cek secara terpusat apakah pengguna autentik ini pernah mentabulasi penilaian terhadap dosen bersangkutan
        $penilaian = PenilaianKuesioner::where('dosen_id', $dosen_id)
                        ->where('evaluator_id', Auth::id())
                        ->first();
                        
        return view('penilaian.form', compact('dosen', 'penilaian'));
    }

    /**
     * Simpan pembaruan atau input kuesioner form dari pengguna.
     */
    public function store(Request $request, $dosen_id)
    {
        // 1. Validasi presisi format isian angka
        $validated = $request->validate([
            'q1' => 'required|numeric|min:0',
            'q2' => 'required|numeric|min:0',
            'q3' => 'required|numeric|min:0',
            'q4' => 'required|numeric|min:0',
            'q5' => 'required|numeric|min:0',
        ]);

        // 2. Komputasi angka rataan langsung dari formulir terkirim
        $avg = ($validated['q1'] + $validated['q2'] + $validated['q3'] + $validated['q4'] + $validated['q5']) / 5.0;

        // 3. Terbitkan barisan data dengan klausula `UpdateOrCreate` untuk meredam potensi ganda tabel penilai sama di ID dosen tunggal
        PenilaianKuesioner::updateOrCreate(
            [
                'dosen_id'     => $dosen_id,
                'evaluator_id' => Auth::id(),
            ],
            [
                'q1'  => (float) $validated['q1'],
                'q2'  => (float) $validated['q2'],
                'q3'  => (float) $validated['q3'],
                'q4'  => (float) $validated['q4'],
                'q5'  => (float) $validated['q5'],
                'avg' => (float) $avg,
            ]
        );

        // 4. Redirect dengan Flash Notification sukses
        return redirect()->route('penilaian.index')->with('success', 'Tindak Penilaian berhasil dikirim dan diformulasikan ke sistem!');
    }
}
