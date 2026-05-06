@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
        <h5 class="card-title text-primary fw-bold mb-0">
            <i class="fas fa-plus-circle me-2 text-primary"></i> Tambah Kriteria Baru
        </h5>
    </div>
    
    <div class="card-body px-4 pb-4 mt-3">
        <form action="{{ route('kriteria.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kode" class="form-label fw-bold text-secondary">Kode Kriteria</label>
                    <input type="text" class="form-control form-control-lg bg-light @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode') }}" placeholder="Ex: C1" required>
                    @error('kode')
                        <div class="invalid-feedback fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="jenis" class="form-label fw-bold text-secondary">Jenis Kriteria</label>
                    <select class="form-select form-select-lg bg-light @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                        <option value="" disabled selected>-- Pilih Jenis Atribut --</option>
                        <option value="benefit" {{ old('jenis') == 'benefit' ? 'selected' : '' }}>Benefit (Keuntungan)</option>
                        <option value="cost" {{ old('jenis') == 'cost' ? 'selected' : '' }}>Cost (Biaya)</option>
                    </select>
                    @error('jenis')
                        <div class="invalid-feedback fw-bold">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="nama_kriteria" class="form-label fw-bold text-secondary">Nama Kriteria</label>
                <input type="text" class="form-control form-control-lg bg-light @error('nama_kriteria') is-invalid @enderror" id="nama_kriteria" name="nama_kriteria" value="{{ old('nama_kriteria') }}" placeholder="Mewakili nama elemen penilaian..." required>
                @error('nama_kriteria')
                    <div class="invalid-feedback fw-bold">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-5">
                <label for="bobot" class="form-label fw-bold text-secondary">Bobot (Kepentingan)</label>
                <input type="number" step="0.01" class="form-control form-control-lg bg-light w-50 @error('bobot') is-invalid @enderror" id="bobot" name="bobot" value="{{ old('bobot') }}" placeholder="Ex: 0.15, 3, atau 5" required>
                @error('bobot')
                    <div class="invalid-feedback fw-bold">{{ $message }}</div>
                @enderror
                <div class="form-text mt-2"><i class="fas fa-info-circle"></i> Gunakan titik untuk nilai desimal pada bobot.</div>
            </div>
            
            <div class="d-flex justify-content-end border-top pt-4">
                <a href="{{ route('kriteria.index') }}" class="btn btn-secondary btn-lg me-2 shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                    <i class="fas fa-save me-1"></i> Simpan Kriteria
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
