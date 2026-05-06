<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Dosen;
use App\Models\DataLppm;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dosenUsers = User::where('role', 'dosen')->get();

        $dosenProfiles = [
            [
                'nip' => '198001012005011001',
                'alamat' => 'Jl. Merdeka No. 1, Jakarta',
                'kualifikasi_akademik' => 'Doktor',
                'jabatan' => 'Lektor Kepala',
                'pedom' => 'Baik',
                'matriks' => [
                    'jabatan' => 4,
                    'kualifikasi' => 5,
                    'pendidikan' => 12,
                    'penelitian' => 6,
                    'pengabdian' => 5,
                    'penunjang' => 8,
                    'pedom' => 4,
                ]
            ],
            [
                'nip' => '198505052010121002',
                'alamat' => 'Jl. Sudirman No. 45, Bandung',
                'kualifikasi_akademik' => 'Magister',
                'jabatan' => 'Lektor',
                'pedom' => 'Cukup',
                'matriks' => [
                    'jabatan' => 3,
                    'kualifikasi' => 3,
                    'pendidikan' => 8,
                    'penelitian' => 4,
                    'pengabdian' => 6,
                    'penunjang' => 5,
                    'pedom' => 3,
                ]
            ],
            [
                'nip' => '197510102000031003',
                'alamat' => 'Jl. Gatot Subroto No. 99, Surabaya',
                'kualifikasi_akademik' => 'Doktor',
                'jabatan' => 'Profesor',
                'pedom' => 'Sangat Baik',
                'matriks' => [
                    'jabatan' => 5,
                    'kualifikasi' => 5,
                    'pendidikan' => 15,
                    'penelitian' => 10,
                    'pengabdian' => 8,
                    'penunjang' => 10,
                    'pedom' => 5,
                ]
            ],
        ];

        foreach ($dosenUsers as $index => $user) {
            if (isset($dosenProfiles[$index])) {
                $profile = $dosenProfiles[$index];

                $dosen = Dosen::create([
                    'user_id' => $user->id,
                    'nip' => $profile['nip'],
                    'alamat' => $profile['alamat'],
                    'kualifikasi_akademik' => $profile['kualifikasi_akademik'],
                    'jabatan' => $profile['jabatan'],
                    'pedom' => $profile['pedom'],
                ]);

                DataLppm::create([
                    'dosen_id' => $dosen->id,
                    'jabatan' => $profile['matriks']['jabatan'],
                    'kualifikasi' => $profile['matriks']['kualifikasi'],
                    'pendidikan' => $profile['matriks']['pendidikan'],
                    'penelitian' => $profile['matriks']['penelitian'],
                    'pengabdian' => $profile['matriks']['pengabdian'],
                    'penunjang' => $profile['matriks']['penunjang'],
                    'pedom' => $profile['matriks']['pedom'],
                ]);
            }
        }
    }
}
