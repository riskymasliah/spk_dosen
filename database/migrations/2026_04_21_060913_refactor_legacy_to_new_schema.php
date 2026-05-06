<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $dosenMap = [];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Load legacy SQL into database directly
        $sqlPath = base_path('database_lama.sql');
        if (file_exists($sqlPath)) {
            DB::unprepared(file_get_contents($sqlPath));
        } else {
            return; // Skip if no legacy DB file
        }

        // 2. Transform `admin` -> `users`
        $admins = DB::table('admin')->get();
        foreach ($admins as $admin) {
            DB::table('users')->insert([
                'name' => $admin->nama_admin,
                'username' => $admin->user_admin,
                'password' => $admin->password_admin, // note: plain-text as agreed
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3. Transform `user` -> `users` 
        $users = DB::table('user')->whereIn('jenis', ['pimpinan', 'dosen', 'mahasiswa'])->get();
        foreach ($users as $u) {
            DB::table('users')->insert([
                'name' => $u->nama,
                'username' => $u->username,
                'password' => $u->password,
                'role' => $u->jenis,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 4. Transform `tb_kriteria` -> `kriteria`
        $kriterias = DB::table('tb_kriteria')->get();
        foreach ($kriterias as $i => $k) {
            $kode = 'C' . ($i + 1);
            DB::table('kriteria')->insert([
                'kode' => $kode,
                'nama_kriteria' => $k->nama_kriteria,
                'jenis' => 'benefit',
                'bobot' => $k->bobot,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 5. Transform `tb_hmp_kriteria` -> `sub_kriteria`
        $humps = DB::table('tb_hmp_kriteria')->get();
        foreach ($humps as $h) {
            $krit = DB::table('kriteria')->where('nama_kriteria', $h->nama_kriteria)->first();
            if ($krit) {
                DB::table('sub_kriteria')->insert([
                    'kriteria_id' => $krit->id,
                    'himpunan' => $h->himpunan,
                    'keterangan' => $h->keterangan,
                    'nilai' => $h->nilai,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 6. Transform `dosen_peserta` -> `dosen` and `hasil_wp`
        $dosen_pesertas = DB::table('dosen_peserta')->get();
        foreach ($dosen_pesertas as $dp) {
            $usr = DB::table('users')->where('username', $dp->nip)->first();
            if ($usr) {
                $insertedDosenId = DB::table('dosen')->insertGetId([
                    'user_id' => $usr->id,
                    'nip' => $dp->nip,
                    'alamat' => $dp->alamat,
                    'pendidikan' => $dp->pendidikan,
                    'jabatan' => $dp->jabatan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('hasil_wp')->insert([
                    'dosen_id' => $insertedDosenId,
                    'vektor_s' => $dp->vektor_s,
                    'vektor_v' => $dp->vektor_v,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $this->dosenMap[$dp->id_dosen] = $insertedDosenId;
            }
        }

        // 7. Transform `legacy_data_lppm` -> `data_lppm`
        $lppms = DB::table('legacy_data_lppm')->get();
        foreach ($lppms as $lp) {
            if (isset($this->dosenMap[$lp->id_dosen])) {
                DB::table('data_lppm')->insert([
                    'dosen_id' => $this->dosenMap[$lp->id_dosen],
                    'jml_pn' => $lp->jml_pn,
                    'jml_jia' => $lp->jml_jia,
                    'jml_ji' => $lp->jml_ji,
                    'jml_jna' => $lp->jml_jna,
                    'jml_jn' => $lp->jml_jn,
                    'jml_jl' => $lp->jml_jl,
                    'jml_pl' => $lp->jml_pl,
                    'jml_sm' => $lp->jml_sm,
                    'jml_pg' => $lp->jml_pg,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 8. Transform `nilai_dosen`
        $nilaiDosen = DB::table('nilai_dosen')->get();
        foreach ($nilaiDosen as $nd) {
            if (isset($this->dosenMap[$nd->id_dosen])) {
                $eval = DB::table('users')->where('username', $nd->nip)->first();
                if ($eval) {
                    DB::table('penilaian_kuesioner')->insert([
                        'dosen_id' => $this->dosenMap[$nd->id_dosen],
                        'evaluator_id' => $eval->id,
                        'q1' => $nd->q1,
                        'q2' => $nd->q2,
                        'q3' => $nd->q3,
                        'q4' => $nd->q4,
                        'q5' => $nd->q5,
                        'avg' => $nd->avg,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // 9. Transform `nilai_mhs`
        $nilaiMhs = DB::table('nilai_mhs')->get();
        foreach ($nilaiMhs as $nm) {
            if (isset($this->dosenMap[$nm->id_dosen])) {
                $eval = null;
                if ($nm->nim) {
                    $eval = DB::table('users')->where('username', $nm->nim)->first();
                }
                
                if ($eval) {
                    DB::table('penilaian_kuesioner')->insert([
                        'dosen_id' => $this->dosenMap[$nm->id_dosen],
                        'evaluator_id' => $eval->id,
                        'q1' => $nm->q1,
                        'q2' => $nm->q2,
                        'q3' => $nm->q3,
                        'q4' => $nm->q4,
                        'q5' => $nm->q5,
                        'avg' => $nm->avg,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // 10. Transform `nilai_pimpinan`
        $nilaiPimp = DB::table('nilai_pimpinan')->get();
        foreach ($nilaiPimp as $np) {
            if (isset($this->dosenMap[$np->id_dosen])) {
                $eval = DB::table('users')->where('username', $np->nip)->first();
                if ($eval) {
                    DB::table('penilaian_kuesioner')->insert([
                        'dosen_id' => $this->dosenMap[$np->id_dosen],
                        'evaluator_id' => $eval->id,
                        'q1' => $np->q1,
                        'q2' => $np->q2,
                        'q3' => $np->q3,
                        'q4' => $np->q4,
                        'q5' => $np->q5,
                        'avg' => $np->avg,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // 11. DROP LEGACY TABLES
        Schema::dropIfExists('admin');
        Schema::dropIfExists('legacy_data_lppm');
        Schema::dropIfExists('dosen_peserta');
        Schema::dropIfExists('nilai_dosen');
        Schema::dropIfExists('nilai_mhs');
        Schema::dropIfExists('nilai_pimpinan');
        Schema::dropIfExists('tb_hmp_kriteria');
        Schema::dropIfExists('tb_kriteria');
        Schema::dropIfExists('tb_pengaturan');
        Schema::dropIfExists('user');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 
    }
};
