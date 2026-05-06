@extends('layouts.app')

@section('title', 'Perhitungan Weighted Product')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
        <h5 class="card-title text-primary fw-bold mb-0">
            <i class="fas fa-trophy me-2 text-warning"></i> Hasil Seleksi dan Perankingan Dosen
        </h5>
        <p class="text-muted small mt-1">Sistem otomatis menghitung dan mengupdate nilai Vektor S dan Vektor V berdasarkan data terbaru.</p>
    </div>
    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle border rounded overflow-hidden">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center py-3" width="10%">Ranking</th>
                        <th class="py-3" width="35%">Nama Dosen</th>
                        @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                        <th class="text-center py-3" width="20%">Vektor S</th>
                        <th class="text-center py-3" width="20%">Vektor V</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rankingDosen as $index => $dosen)
                        <tr>
                            <td class="text-center py-3">
                                @if($index == 0)
                                    <span class="badge bg-warning text-dark fs-6 w-75 py-2"><i class="fas fa-medal me-1"></i> 1</span>
                                @elseif($index == 1)
                                    <span class="badge bg-secondary text-white fs-6 w-75 py-2"><i class="fas fa-medal me-1"></i> 2</span>
                                @elseif($index == 2)
                                    <span class="badge text-white fs-6 w-75 py-2" style="background-color: #cd7f32;"><i class="fas fa-medal me-1"></i> 3</span>
                                @else
                                    <span class="fw-bold fs-6">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="fw-medium text-dark py-3">{{ $dosen->user->name ?? 'Dosen Tidak Ditemukan' }}</td>
                            
                            
                            @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                                {{-- Pengecekan ada tidaknya relasi hasilWp untuk mencegah error --}}
                                @if($dosen->hasilWp)
                                    <td class="text-center font-monospace py-3">{{ number_format($dosen->hasilWp->vektor_s, 6) }}</td>
                                    <td class="text-center font-monospace fw-bold text-success py-3">{{ number_format($dosen->hasilWp->vektor_v, 6) }}</td>
                                @else
                                    <td class="text-center text-muted fst-italic py-3">Belum dihitung</td>
                                    <td class="text-center text-muted fst-italic py-3">Belum dihitung</td>
                                @endif
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ in_array(auth()->user()->role, ['admin', 'pimpinan']) ? 4 : 2 }}" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open mb-3 fs-1 text-light"></i><br>
                                Belum ada data perhitungan yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
