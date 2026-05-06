@extends('layouts.app')

@section('title', 'Tambah Sub Kriteria')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
        <h5 class="card-title text-primary fw-bold mb-0">
            <i class="fas fa-plus-circle me-2 text-primary"></i> Tambah Sub Kriteria Baru
        </h5>
    </div>
    
    <div class="card-body px-4 pb-4 mt-3">
        <form action="{{ route('sub_kriteria.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="kriteria_id" class="form-label fw-bold text-secondary">Kriteria Induk</label>
                <select class="form-select form-select-lg bg-light @error('kriteria_id') is-invalid @enderror" id="kriteria_id" name="kriteria_id" required>
                    <option value="" disabled selected>-- Pilih Kriteria Utama --</option>
                    @foreach($kriterias as $kriteria)
                        <option value="{{ $kriteria->id }}" {{ old('kriteria_id') == $kriteria->id ? 'selected' : '' }}>
                            {{ $kriteria->kode }} - {{ $kriteria->nama_kriteria }}
                        </option>
                    @endforeach
                </select>
                @error('kriteria_id')
                    <div class="invalid-feedback fw-bold">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="himpunan" class="form-label fw-bold text-secondary">Skala</label>
                    <input type="text" class="form-control form-control-lg bg-light @error('himpunan') is-invalid @enderror" id="himpunan" name="himpunan" value="{{ old('himpunan') }}" placeholder="Ex: > 5 Tahun, dsb." required>
                    @error('himpunan')
                        <div class="invalid-feedback fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="nilai" class="form-label fw-bold text-secondary">Bobot Nilai Relatif</label>
                    <select class="form-select form-select-lg bg-light @error('nilai') is-invalid @enderror" id="nilai" name="nilai" required>
                        <option value="" disabled {{ old('nilai') == null ? 'selected' : '' }}>Pilih Nilai...</option>
                        <option value="1" {{ old('nilai') == '1' ? 'selected' : '' }}>1</option>
                        <option value="2" {{ old('nilai') == '2' ? 'selected' : '' }}>2</option>
                        <option value="3" {{ old('nilai') == '3' ? 'selected' : '' }}>3</option>
                        <option value="4" {{ old('nilai') == '4' ? 'selected' : '' }}>4</option>
                        <option value="5" {{ old('nilai') == '5' ? 'selected' : '' }}>5</option>
                    </select>
                    @error('nilai')
                        <div class="invalid-feedback fw-bold">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-5">
                <label for="keterangan" class="form-label fw-bold text-secondary">Keterangan Deskriptif</label>
                <select class="form-select form-select-lg bg-light @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" required>
                    <option value="" disabled {{ old('keterangan') == null ? 'selected' : '' }}>Pilih Keterangan...</option>
                    <option value="Sangat Kurang" {{ old('keterangan') == 'Sangat Kurang' ? 'selected' : '' }}>Sangat Kurang</option>
                    <option value="Kurang" {{ old('keterangan') == 'Kurang' ? 'selected' : '' }}>Kurang</option>
                    <option value="Cukup" {{ old('keterangan') == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                    <option value="Baik" {{ old('keterangan') == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Sangat Baik" {{ old('keterangan') == 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                </select>
                @error('keterangan')
                    <div class="invalid-feedback fw-bold">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex justify-content-end border-top pt-4">
                <a href="{{ route('sub_kriteria.index') }}" class="btn btn-secondary btn-lg me-2 shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                    <i class="fas fa-save me-1"></i> Simpan Sub Kriteria
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
