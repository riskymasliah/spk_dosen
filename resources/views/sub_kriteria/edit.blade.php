@extends('layouts.app')

@section('title', 'Edit Sub Kriteria')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
        <h5 class="card-title text-warning fw-bold mb-0">
            <i class="fas fa-edit me-2"></i> Perbarui Sub Kriteria
        </h5>
    </div>
    
    <div class="card-body px-4 pb-4 mt-3">
        <form action="{{ route('sub_kriteria.update', $subKriteria->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="kriteria_id" class="form-label fw-bold text-secondary">Kriteria Induk</label>
                <select class="form-select form-select-lg bg-light @error('kriteria_id') is-invalid @enderror" id="kriteria_id" name="kriteria_id" required>
                    <option value="" disabled>-- Pilih Kriteria Utama --</option>
                    @foreach($kriterias as $kriteria)
                        <option value="{{ $kriteria->id }}" {{ old('kriteria_id', $subKriteria->kriteria_id) == $kriteria->id ? 'selected' : '' }}>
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
                    <input type="text" class="form-control form-control-lg bg-light @error('himpunan') is-invalid @enderror" id="himpunan" name="himpunan" value="{{ old('himpunan', $subKriteria->himpunan) }}" required>
                    @error('himpunan')
                        <div class="invalid-feedback fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="nilai" class="form-label fw-bold text-secondary">Bobot Nilai Relatif</label>
                    <select class="form-select form-select-lg bg-light @error('nilai') is-invalid @enderror" id="nilai" name="nilai" required>
                        <option value="" disabled>Pilih Nilai...</option>
                        <option value="1" {{ old('nilai', $subKriteria->nilai) == '1' ? 'selected' : '' }}>1</option>
                        <option value="2" {{ old('nilai', $subKriteria->nilai) == '2' ? 'selected' : '' }}>2</option>
                        <option value="3" {{ old('nilai', $subKriteria->nilai) == '3' ? 'selected' : '' }}>3</option>
                        <option value="4" {{ old('nilai', $subKriteria->nilai) == '4' ? 'selected' : '' }}>4</option>
                        <option value="5" {{ old('nilai', $subKriteria->nilai) == '5' ? 'selected' : '' }}>5</option>
                    </select>
                    @error('nilai')
                        <div class="invalid-feedback fw-bold">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-5">
                <label for="keterangan" class="form-label fw-bold text-secondary">Keterangan Deskriptif</label>
                <select class="form-select form-select-lg bg-light @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" required>
                    <option value="" disabled>Pilih Keterangan...</option>
                    <option value="Sangat Kurang" {{ old('keterangan', $subKriteria->keterangan) == 'Sangat Kurang' ? 'selected' : '' }}>Sangat Kurang</option>
                    <option value="Kurang" {{ old('keterangan', $subKriteria->keterangan) == 'Kurang' ? 'selected' : '' }}>Kurang</option>
                    <option value="Cukup" {{ old('keterangan', $subKriteria->keterangan) == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                    <option value="Baik" {{ old('keterangan', $subKriteria->keterangan) == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Sangat Baik" {{ old('keterangan', $subKriteria->keterangan) == 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                </select>
                @error('keterangan')
                    <div class="invalid-feedback fw-bold">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex justify-content-end border-top pt-4">
                <a href="{{ route('sub_kriteria.index') }}" class="btn btn-secondary btn-lg me-2 shadow-sm">
                    <i class="fas fa-times me-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-warning btn-lg shadow-sm text-dark fw-bold">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
