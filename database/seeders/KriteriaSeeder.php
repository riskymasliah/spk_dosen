<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kriteria;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kriteriaList = [
            ['kode' => 'K1', 'nama_kriteria' => 'Jabatan', 'jenis' => 'benefit', 'bobot' => 15],
            ['kode' => 'K2', 'nama_kriteria' => 'Kualifikasi Akademik', 'jenis' => 'benefit', 'bobot' => 15],
            ['kode' => 'K3', 'nama_kriteria' => 'Pelaksanaan Pendidikan', 'jenis' => 'benefit', 'bobot' => 20],
            ['kode' => 'K4', 'nama_kriteria' => 'Pelaksanaan Penelitian', 'jenis' => 'benefit', 'bobot' => 15],
            ['kode' => 'K5', 'nama_kriteria' => 'Pelaksanaan Pengabdian Masyarakat', 'jenis' => 'benefit', 'bobot' => 15],
            ['kode' => 'K6', 'nama_kriteria' => 'Kegiatan Penunjang', 'jenis' => 'benefit', 'bobot' => 10],
            ['kode' => 'K7', 'nama_kriteria' => 'Penilaian Dosen Oleh Mahasiswa / PEDOM', 'jenis' => 'benefit', 'bobot' => 10],
        ];

        foreach ($kriteriaList as $kriteria) {
            Kriteria::create($kriteria);
        }
    }
}
