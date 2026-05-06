@extends('layouts.app')

@section('title', 'Kuesioner Penilaian Dosen')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white pb-0 border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="card-title text-primary fw-bold mb-0">
            <i class="fas fa-clipboard-list me-2 text-primary"></i> Daftar Penilaian Kuesioner Dosen
        </h5>
    </div>
    
    <div class="card-body px-4 pb-4 mt-3">
        <!-- Notifikasi Sukses Pemrosesan Evaluasi -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="alert alert-info border-0 shadow-sm mb-4">
            <i class="fas fa-info-circle me-2"></i> Silakan mengisi parameter kuesioner bagi para dosen. Nilai ini hanya valid secara terisolasi berdasarkan profil akun tempat Anda melakukan login saat ini ({{ auth()->user()->username ?? 'Tamu' }}).
        </div>

        <div class="table-responsive mt-2">
            <table class="table table-hover table-striped align-middle border rounded overflow-hidden">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center py-3" width="5%">No</th>
                        <th class="py-3" width="20%">NIP Akademik</th>
                        <th class="py-3" width="30%">Nama Dosen</th>
                        <th class="text-center py-3" width="20%">Status Penilaian Anda</th>
                        <th class="text-center py-3" width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dosens as $dosen)
                        @php
                            // Mengecek relasi penilaian berdasarkan filter yang ditarik dari Auth Controller
                            $isEvaluated = $dosen->penilaianKuesioner->isNotEmpty();
                        @endphp
                        <tr>
                            <td class="text-center py-3">{{ $loop->iteration }}</td>
                            <td class="fw-bold py-3 text-secondary font-monospace">{{ $dosen->nip }}</td>
                            <td class="py-3 fw-bold text-primary">{{ $dosen->user->name ?? 'Identitas Dosen Patah' }}</td>
                            <td class="text-center py-3">
                                @if($isEvaluated)
                                    <span class="badge w-75 py-2 text-success" style="background-color: #d1e7dd;">
                                        <i class="fas fa-check-double me-1"></i> Sudah Dinilai
                                    </span>
                                @else
                                    <span class="badge w-75 py-2 text-danger" style="background-color: #f8d7da;">
                                        <i class="fas fa-clock me-1"></i> Belum Dinilai
                                    </span>
                                @endif
                            </td>
                            <td class="text-center py-3">
                                <a href="{{ route('penilaian.form', $dosen->id) }}" class="btn btn-sm shadow-sm fw-bold {{ $isEvaluated ? 'btn-outline-info text-dark border-2' : 'btn-primary' }}">
                                    <i class="fas {{ $isEvaluated ? 'fa-edit' : 'fa-pencil-alt' }} me-1"></i> {{ $isEvaluated ? 'Ubah Nilai' : 'Beri Nilai Baru' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-user-times mb-3 fs-1 text-light"></i><br>
                                Data referensi Dosen untuk sistem belum tersedia sehingga belum ada bahan kuesioner.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
