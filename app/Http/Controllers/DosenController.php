<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\User;
use App\Models\DataLppm;
use App\Models\SubKriteria;
use App\Models\Kriteria;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Exception;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load relasi yang diperlukan secara komprehensif
        $dosens = Dosen::with(['user', 'dataLppm'])->orderBy('id', 'desc')->get();
        return view('dosen.index', compact('dosens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kriterias = Kriteria::with('subKriteria')->get()->keyBy('kode');
        return view('dosen.create', compact('kriterias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Validasi Akun
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|unique:users,username',
            'password'   => 'required|string|min:6',
            
            // Validasi Profil Dosen
            'nip'                => 'required|numeric|unique:dosen,nip',
            'alamat'             => 'required|string',
            // Validasi Input Kriteria (K1 - K7)
            'k1_id' => 'required|exists:sub_kriteria,id',
            'k2_id' => 'required|exists:sub_kriteria,id',
            'k3_id' => 'required|exists:sub_kriteria,id',
            'k4_id' => 'required|exists:sub_kriteria,id',
            'k5_id' => 'required|exists:sub_kriteria,id',
            'k6_id' => 'required|exists:sub_kriteria,id',
            'k7_id' => 'required|exists:sub_kriteria,id',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Tarik Objek SubKriteria
                $k1 = SubKriteria::find($validated['k1_id']);
                $k2 = SubKriteria::find($validated['k2_id']);
                $k3 = SubKriteria::find($validated['k3_id']);
                $k4 = SubKriteria::find($validated['k4_id']);
                $k5 = SubKriteria::find($validated['k5_id']);
                $k6 = SubKriteria::find($validated['k6_id']);
                $k7 = SubKriteria::find($validated['k7_id']);

                // 1. Create User
                $user = User::create([
                    'name'     => $validated['name'],
                    'username' => $validated['username'],
                    'password' => Hash::make($validated['password']),
                    'role'     => 'dosen',
                ]);

                // 2. Create Dosen
                $dosen = Dosen::create([
                    'user_id'              => $user->id,
                    'nip'                  => $validated['nip'],
                    'alamat'               => $validated['alamat'],
                    'kualifikasi_akademik' => $k2->himpunan,
                    'jabatan'              => $k1->himpunan,
                    'pedom'                => $k7->himpunan,
                ]);

                // 3. Create DataLPPM (Matriks WP)
                DataLppm::create([
                    'dosen_id'    => $dosen->id,
                    'jabatan'     => $k1->nilai,
                    'kualifikasi' => $k2->nilai,
                    'pendidikan'  => $k3->nilai,
                    'penelitian'  => $k4->nilai,
                    'pengabdian'  => $k5->nilai,
                    'penunjang'   => $k6->nilai,
                    'pedom'       => $k7->nilai,
                ]);
            });

            return redirect()->route('dosen.index')->with('success', 'Data Terpadu Dosen (User, Profil, LPPM) berhasil ditambahkan secara serempak!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data sistem integrasi: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        $dosen->load(['user', 'dataLppm']);
        $kriterias = Kriteria::with('subKriteria')->get()->keyBy('kode');
        return view('dosen.edit', compact('dosen', 'kriterias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $dosen->load(['user', 'dataLppm']);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|unique:users,username,' . $dosen->user->id,
            'password'   => 'nullable|string|min:6',
            
            'nip'                => 'required|numeric|unique:dosen,nip,' . $dosen->id,
            'alamat'             => 'required|string',
            // Validasi Input Kriteria (K1 - K7)
            'k1_id' => 'required|exists:sub_kriteria,id',
            'k2_id' => 'required|exists:sub_kriteria,id',
            'k3_id' => 'required|exists:sub_kriteria,id',
            'k4_id' => 'required|exists:sub_kriteria,id',
            'k5_id' => 'required|exists:sub_kriteria,id',
            'k6_id' => 'required|exists:sub_kriteria,id',
            'k7_id' => 'required|exists:sub_kriteria,id',
        ]);

        try {
            DB::transaction(function () use ($validated, $dosen) {
                // Tarik Objek SubKriteria
                $k1 = SubKriteria::find($validated['k1_id']);
                $k2 = SubKriteria::find($validated['k2_id']);
                $k3 = SubKriteria::find($validated['k3_id']);
                $k4 = SubKriteria::find($validated['k4_id']);
                $k5 = SubKriteria::find($validated['k5_id']);
                $k6 = SubKriteria::find($validated['k6_id']);
                $k7 = SubKriteria::find($validated['k7_id']);

                // 1. Build Update untuk User
                $userData = [
                    'name'     => $validated['name'],
                    'username' => $validated['username'],
                ];
                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }
                $dosen->user->update($userData);

                // 2. Build Update untuk Dosen
                $dosen->update([
                    'nip'                  => $validated['nip'],
                    'alamat'               => $validated['alamat'],
                    'kualifikasi_akademik' => $k2->himpunan,
                    'jabatan'              => $k1->himpunan,
                    'pedom'                => $k7->himpunan,
                ]);

                // 3. Build Update untuk LPPM (atau buat jika kebetulan hilang/belum ada)
                $lppmPayload = [
                    'jabatan'     => $k1->nilai,
                    'kualifikasi' => $k2->nilai,
                    'pendidikan'  => $k3->nilai,
                    'penelitian'  => $k4->nilai,
                    'pengabdian'  => $k5->nilai,
                    'penunjang'   => $k6->nilai,
                    'pedom'       => $k7->nilai,
                ];

                if ($dosen->dataLppm) {
                    $dosen->dataLppm->update($lppmPayload);
                } else {
                    $lppmPayload['dosen_id'] = $dosen->id;
                    DataLppm::create($lppmPayload);
                }
            });

            return redirect()->route('dosen.index')->with('success', 'Perubahan Terpadu berhasil disimpan ke database!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update data tersinkronisasi: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        try {
            // Karena migration diset CASCADE ON DELETE, mendeletenya via entity User
            // Akan meluluhlantakkan record turunan (Dosen & DataLPPM) secara terotomatisasi di level DB.
            $dosen->user->delete();
            return redirect()->route('dosen.index')->with('success', 'Data Dosen, Akun, dan LPPM secara utuh berhasil dihapus permanen!');
        } catch (\Exception $e) {
            return redirect()->route('dosen.index')->with('error', 'Gagal menghapus entitas Dosen! Kendala basis relasional tertahan.');
        }
    }
}
