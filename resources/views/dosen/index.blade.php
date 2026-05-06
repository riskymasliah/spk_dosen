@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white pb-0 border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="card-title text-primary fw-bold mb-0">
            <i class="fas fa-chalkboard-teacher me-2 text-primary"></i> Data Dosen
        </h5>
        <a href="{{ route('dosen.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-user-plus me-1"></i> Tambah Dosen
        </a>
    </div>
    
    <div class="card-body px-4 pb-4 mt-3">
        <!-- Flash Session Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive mt-2">
            <table class="table table-hover table-striped align-middle border rounded overflow-hidden">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center py-3" width="5%">No</th>
                        <th class="py-3" width="15%">NIP</th>
                        <th class="py-3" width="25%">Nama Lengkap</th>
                        <th class="py-3" width="25%">Jabatan Fungsional</th>
                        <th class="text-center py-3" width="30%">Aksi Integrasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dosens as $dosen)
                        <tr>
                            <td class="text-center py-3">{{ $loop->iteration }}</td>
                            <td class="fw-bold py-3 font-monospace text-secondary">{{ $dosen->nip }}</td>
                            <td class="py-3 text-primary fw-bold">
                                {{ $dosen->user->name ?? 'Individu Terhapus' }}
                                <br><small class="text-muted fw-normal"><i class="fas fa-user-tag me-1"></i> {{ $dosen->user->username ?? '-' }}</small>
                            </td>
                            <td class="py-3 fw-medium">{{ $dosen->jabatan }}</td>
                            <td class="text-center py-3">
                                <a href="{{ route('dosen.edit', $dosen->id) }}" class="btn btn-sm btn-warning shadow-sm me-1">
                                    <i class="fas fa-user-edit"></i> Edit Dosen
                                </a>
                                <form action="{{ route('dosen.destroy', $dosen->id) }}" method="POST" class="d-inline" onsubmit="return confirm('AMARAN KRITIKAL: Menghapus Dosen juga akan menghapus AKUN LOGIN, dan DATA LPPM secara permanen (Cascade)! Yakin ingin melanjutkan?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm">
                                        <i class="fas fa-user-times"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash mb-3 fs-1 text-light"></i><br>
                                Basis Data Dosen masih kosong.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
