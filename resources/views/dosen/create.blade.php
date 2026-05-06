@extends('layouts.app')

@section('title', 'Registrasi Dosen Baru')

@section('content')
<form action="{{ route('dosen.store') }}" method="POST">
    @csrf

    <div class="row">
        <!-- Kolom Kiri: Akun & Profil User -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-primary text-white pb-3 pt-4 px-4 border-0">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="fas fa-id-badge me-2"></i> Bagian 1: Akun & Profil
                    </h5>
                </div>
                <div class="card-body px-4 pb-4 mt-2">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">NIP</label>
                        <input type="number" class="form-control form-control-lg bg-light @error('nip') is-invalid @enderror" name="nip" value="{{ old('nip') }}" required>
                        @error('nip') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-lg bg-light @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
                        @error('name') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">Username</label>
                            <input type="text" class="form-control bg-light @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required>
                            @error('username') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">Password Awal</label>
                            <input type="password" class="form-control bg-light @error('password') is-invalid @enderror" name="password" required>
                            @error('password') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">Kualifikasi Akademik</label>
                            <select class="form-select bg-light @error('k2_id') is-invalid @enderror" name="k2_id" required>
                                <option value="" disabled {{ old('k2_id') == null ? 'selected' : '' }}>Pilih Kualifikasi...</option>
                                @foreach($kriterias['K2']->subKriteria as $sub)
                                    <option value="{{ $sub->id }}" {{ old('k2_id') == $sub->id ? 'selected' : '' }}>{{ $sub->himpunan }}</option>
                                @endforeach
                            </select>
                            @error('k2_id') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">Jabatan Fungsional</label>
                            <select class="form-select bg-light @error('k1_id') is-invalid @enderror" name="k1_id" required>
                                <option value="" disabled {{ old('k1_id') == null ? 'selected' : '' }}>Pilih Jabatan...</option>
                                @foreach($kriterias['K1']->subKriteria as $sub)
                                    <option value="{{ $sub->id }}" {{ old('k1_id') == $sub->id ? 'selected' : '' }}>{{ $sub->himpunan }}</option>
                                @endforeach
                            </select>
                            @error('k1_id') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Penilaian Dosen Oleh Mahasiswa (PEDOM)</label>
                        <select class="form-select bg-light @error('k7_id') is-invalid @enderror" name="k7_id" required>
                            <option value="" disabled {{ old('k7_id') == null ? 'selected' : '' }}>Pilih PEDOM...</option>
                            @foreach($kriterias['K7']->subKriteria as $sub)
                                <option value="{{ $sub->id }}" {{ old('k7_id') == $sub->id ? 'selected' : '' }}>{{ $sub->himpunan }}</option>
                            @endforeach
                        </select>
                        @error('k7_id') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold text-secondary">Alamat Rumah</label>
                        <textarea class="form-control bg-light @error('alamat') is-invalid @enderror" name="alamat" rows="2" required>{{ old('alamat') }}</textarea>
                        @error('alamat') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Parameter LPPM -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-dark text-white pb-3 pt-4 px-4 border-0">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="fas fa-chart-line me-2"></i> Bagian 2: Data Penilaian
                    </h5>
                </div>
                <div class="card-body px-4 pb-4 mt-2">
                    <div class="row">
                        @php
                            $matriksFields = [
                                'k3_id' => ['label' => 'Pelaksanaan Pendidikan', 'kode' => 'K3'],
                                'k4_id' => ['label' => 'Pelaksanaan Penelitian', 'kode' => 'K4'],
                                'k5_id' => ['label' => 'Pelaksanaan Pengabdian', 'kode' => 'K5'],
                                'k6_id' => ['label' => 'Kegiatan Penunjang', 'kode' => 'K6'],
                            ];
                        @endphp

                        @foreach($matriksFields as $name => $data)
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">{{ $data['label'] }}</label>
                            <select class="form-select bg-light @error($name) is-invalid @enderror" name="{{ $name }}" required>
                                <option value="" disabled {{ old($name) == null ? 'selected' : '' }}>Pilih {{ $data['label'] }}...</option>
                                @foreach($kriterias[$data['kode']]->subKriteria as $sub)
                                    <option value="{{ $sub->id }}" {{ old($name) == $sub->id ? 'selected' : '' }}>{{ $sub->keterangan }} (Bobot: {{ $sub->nilai }})</option>
                                @endforeach
                            </select>
                            @error($name) <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="alert alert-info mt-3 border-0 shadow-sm">
                        <i class="fas fa-info-circle me-2"></i> Parameter Penilaian digunakan dalam perhitungan analitik matriks Weighted Product secara langsung.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Simpan -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body d-flex justify-content-end align-items-center py-4 bg-white rounded">
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary btn-lg me-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
            </a>
            <button type="submit" class="btn btn-primary btn-lg shadow-sm fw-bold px-5">
                <i class="fas fa-save me-1"></i> Simpan Data Lengkap Dosen
            </button>
        </div>
    </div>

</form>
@endsection
