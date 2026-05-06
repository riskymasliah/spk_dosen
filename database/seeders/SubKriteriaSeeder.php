<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kriteria;
use App\Models\SubKriteria;

class SubKriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $k1 = Kriteria::where('kode', 'K1')->first();
        if ($k1) {
            SubKriteria::insert([
                ['kriteria_id' => $k1->id, 'himpunan' => 'Asisten Ahli', 'keterangan' => 'Asisten Ahli', 'nilai' => 2],
                ['kriteria_id' => $k1->id, 'himpunan' => 'Lektor', 'keterangan' => 'Lektor', 'nilai' => 3],
                ['kriteria_id' => $k1->id, 'himpunan' => 'Lektor Kepala', 'keterangan' => 'Lektor Kepala', 'nilai' => 4],
                ['kriteria_id' => $k1->id, 'himpunan' => 'Profesor', 'keterangan' => 'Profesor', 'nilai' => 5],
            ]);
        }

        $k2 = Kriteria::where('kode', 'K2')->first();
        if ($k2) {
            SubKriteria::insert([
                ['kriteria_id' => $k2->id, 'himpunan' => 'Magister', 'keterangan' => 'S2', 'nilai' => 3],
                ['kriteria_id' => $k2->id, 'himpunan' => 'Doktor', 'keterangan' => 'S3', 'nilai' => 5],
            ]);
        }

        $k3 = Kriteria::where('kode', 'K3')->first();
        if ($k3) {
            SubKriteria::insert([
                ['kriteria_id' => $k3->id, 'himpunan' => '0-2', 'keterangan' => 'Sangat Kurang', 'nilai' => 1],
                ['kriteria_id' => $k3->id, 'himpunan' => '3-5', 'keterangan' => 'Kurang', 'nilai' => 2],
                ['kriteria_id' => $k3->id, 'himpunan' => '6-8', 'keterangan' => 'Cukup', 'nilai' => 3],
                ['kriteria_id' => $k3->id, 'himpunan' => '9-11', 'keterangan' => 'Baik', 'nilai' => 4],
                ['kriteria_id' => $k3->id, 'himpunan' => '12-13', 'keterangan' => 'Sangat Baik', 'nilai' => 5],
            ]);
        }

        $k4 = Kriteria::where('kode', 'K4')->first();
        if ($k4) {
            SubKriteria::insert([
                ['kriteria_id' => $k4->id, 'himpunan' => '0-1', 'keterangan' => 'Sangat Kurang', 'nilai' => 1],
                ['kriteria_id' => $k4->id, 'himpunan' => '2-3', 'keterangan' => 'Kurang', 'nilai' => 2],
                ['kriteria_id' => $k4->id, 'himpunan' => '4-5', 'keterangan' => 'Cukup', 'nilai' => 3],
                ['kriteria_id' => $k4->id, 'himpunan' => '6-7', 'keterangan' => 'Baik', 'nilai' => 4],
                ['kriteria_id' => $k4->id, 'himpunan' => '8', 'keterangan' => 'Sangat Baik', 'nilai' => 5],
            ]);
        }

        $k5 = Kriteria::where('kode', 'K5')->first();
        if ($k5) {
            SubKriteria::insert([
                ['kriteria_id' => $k5->id, 'himpunan' => '0-1', 'keterangan' => 'Sangat Kurang', 'nilai' => 1],
                ['kriteria_id' => $k5->id, 'himpunan' => '2', 'keterangan' => 'Kurang', 'nilai' => 2],
                ['kriteria_id' => $k5->id, 'himpunan' => '3-4', 'keterangan' => 'Cukup', 'nilai' => 3],
                ['kriteria_id' => $k5->id, 'himpunan' => '5', 'keterangan' => 'Baik', 'nilai' => 4],
                ['kriteria_id' => $k5->id, 'himpunan' => '6-7', 'keterangan' => 'Sangat Baik', 'nilai' => 5],
            ]);
        }

        $k6 = Kriteria::where('kode', 'K6')->first();
        if ($k6) {
            SubKriteria::insert([
                ['kriteria_id' => $k6->id, 'himpunan' => '0-2', 'keterangan' => 'Sangat Kurang', 'nilai' => 1],
                ['kriteria_id' => $k6->id, 'himpunan' => '3-4', 'keterangan' => 'Kurang', 'nilai' => 2],
                ['kriteria_id' => $k6->id, 'himpunan' => '5-6', 'keterangan' => 'Cukup', 'nilai' => 3],
                ['kriteria_id' => $k6->id, 'himpunan' => '7-8', 'keterangan' => 'Baik', 'nilai' => 4],
                ['kriteria_id' => $k6->id, 'himpunan' => '9-10', 'keterangan' => 'Sangat Baik', 'nilai' => 5],
            ]);
        }

        $k7 = Kriteria::where('kode', 'K7')->first();
        if ($k7) {
            SubKriteria::insert([
                ['kriteria_id' => $k7->id, 'himpunan' => 'Sangat Tidak Baik', 'keterangan' => 'Skor 1', 'nilai' => 1],
                ['kriteria_id' => $k7->id, 'himpunan' => 'Kurang Baik', 'keterangan' => 'Skor 2', 'nilai' => 2],
                ['kriteria_id' => $k7->id, 'himpunan' => 'Cukup', 'keterangan' => 'Skor 3', 'nilai' => 3],
                ['kriteria_id' => $k7->id, 'himpunan' => 'Baik', 'keterangan' => 'Skor 4', 'nilai' => 4],
                ['kriteria_id' => $k7->id, 'himpunan' => 'Sangat Baik', 'keterangan' => 'Skor 5', 'nilai' => 5],
            ]);
        }
    }
}
