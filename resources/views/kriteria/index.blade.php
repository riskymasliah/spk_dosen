@extends('layouts.app')

@section('title', 'Data Kriteria')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white pb-0 border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="card-title text-primary fw-bold mb-0">
            <i class="fas fa-list-alt me-2 text-primary"></i> Data Kriteria
        </h5>
        <a href="{{ route('kriteria.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Kriteria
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
                        <th class="py-3" width="15%">Kode</th>
                        <th class="py-3">Nama Kriteria</th>
                        <th class="text-center py-3" width="15%">Jenis</th>
                        <th class="text-center py-3" width="15%">Bobot</th>
                        <th class="text-center py-3" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriterias as $kriteria)
                        <tr>
                            <td class="text-center py-3">{{ $loop->iteration }}</td>
                            <td class="fw-bold py-3 text-secondary">{{ $kriteria->kode }}</td>
                            <td class="py-3 fw-medium">{{ $kriteria->nama_kriteria }}</td>
                            <td class="text-center py-3">
                                @if(strtolower($kriteria->jenis) == 'benefit')
                                    <span class="badge w-75 py-2 text-success" style="background-color: #d1e7dd;">Benefit</span>
                                @else
                                    <span class="badge w-75 py-2 text-danger" style="background-color: #f8d7da;">Cost</span>
                                @endif
                            </td>
                            <td class="text-center py-3 font-monospace fw-bold">{{ $kriteria->bobot }}</td>
                            <td class="text-center py-3">
                                <a href="{{ route('kriteria.edit', $kriteria->id) }}" class="btn btn-sm btn-warning shadow-sm me-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('kriteria.destroy', $kriteria->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Peringatan: Apakah Anda yakin ingin menghapus kriteria ({{ $kriteria->kode }}) beserta referensinya jika ada?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open mb-3 fs-1 text-light"></i><br>
                                Belum ada data Kriteria yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
