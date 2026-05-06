<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\Kriteria;
use App\Models\HasilWp;
use Illuminate\Support\Collection;

class WpCalculationService
{
    /**
     * Entry point untuk menjankan seluruh proses algoritma WP.
     */
    public function calculate(): void
    {
        $dosenList = Dosen::with(['dataLppm', 'penilaianKuesioner'])->get();
        if ($dosenList->isEmpty()) {
            return;
        }

        $normalizedWeights = $this->getNormalizedWeights();
        $vektorSList = $this->calculateVectorS($dosenList, $normalizedWeights);
        $this->calculateVectorV($vektorSList);
    }

    /**
     * Menghitung total seluruh bobot kriteria, lalu menormalisasinya.
     * Jika jenis kriteria adalah cost, kalikan hasil normalisasi dengan -1.
     */
    private function getNormalizedWeights(): Collection
    {
        $kriteriaList = Kriteria::all();
        $totalBobot = $kriteriaList->sum('bobot');

        // Menghindari division by zero jika bobot tidak ada
        if ($totalBobot == 0) {
            return collect();
        }

        return $kriteriaList->mapWithKeys(function ($kriteria) use ($totalBobot) {
            $bobotNormalisasi = $kriteria->bobot / $totalBobot;

            if ($kriteria->jenis === 'cost') {
                $bobotNormalisasi = $bobotNormalisasi * -1;
            }

            return [$kriteria->kode => $bobotNormalisasi];
        });
    }

    private function mapDosenCriteriaValues(Dosen $dosen): array
    {
        // Membaca relasi parameter lppm
        $lppm = $dosen->dataLppm;

        // Implementasi Zero-Value Protection menggunakan fungsi max() memastikan output minimum bernilai 1.
        // Jika 0 masuk ke pemangkatan berbobot, algoritma WP akan mematikan nilai Vector S.
        return [
            'K1' => max($lppm->jabatan ?? 0, 1),
            'K2' => max($lppm->kualifikasi ?? 0, 1),
            'K3' => max($lppm->pendidikan ?? 0, 1),
            'K4' => max($lppm->penelitian ?? 0, 1),
            'K5' => max($lppm->pengabdian ?? 0, 1),
            'K6' => max($lppm->penunjang ?? 0, 1),
            'K7' => max($lppm->pedom ?? 0, 1),
        ];
    }

    /**
     * Menghitung Vektor S = Perkalian seluruh nilai pangkat bobot ternormalisasi.
     */
    private function calculateVectorS(Collection $dosenList, Collection $normalizedWeights): Collection
    {
        return $dosenList->map(function ($dosen) use ($normalizedWeights) {
            $criteriaValues = $this->mapDosenCriteriaValues($dosen);
            $vektorS = 1.0;

            foreach ($criteriaValues as $kode => $nilai) {
                $weight = $normalizedWeights->get($kode, 0);
                
                // Logika dasar WP: Nilai Kriteria dipangkatkan dengan bobot ter-normalisasi
                $vektorS *= pow((float) $nilai, (float) $weight);
            }

            return collect([
                'dosen_id' => $dosen->id,
                'vektor_s' => $vektorS
            ]);
        });
    }

    /**
     * Menghitung nilai Relatif Vektor V dan memutasi ke tabel database.
     */
    private function calculateVectorV(Collection $vektorSList): void
    {
        $totalVektorS = $vektorSList->sum('vektor_s');

        $vektorSList->each(function ($item) use ($totalVektorS) {
            $vektorS = $item->get('vektor_s');
            
            // Rumus Vektor V = S / Total S
            $vektorV = $totalVektorS > 0 ? ($vektorS / $totalVektorS) : 0;

            HasilWp::updateOrCreate(
                ['dosen_id' => $item->get('dosen_id')],
                [
                    'vektor_s' => $vektorS,
                    'vektor_v' => $vektorV
                ]
            );
        });
    }
}
