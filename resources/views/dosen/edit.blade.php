@extends('layouts.app')

@section('title', 'Perbarui Profil Dosen Terpadu')

@section('content')
<form action="{{ route('dosen.update', $dosen->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">
        <!-- Kolom Kiri: Akun & Profil User -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-warning text-dark pb-3 pt-4 px-4 border-0">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="fas fa-id-badge me-2"></i> Bagian 1: Akun & Profil Sistem
                    </h5>
                </div>
                <div class="card-body px-4 pb-4 mt-2">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">NIP</label>
                        <input type="number" class="form-control form-control-lg bg-light @error('nip') is-invalid @enderror" name="nip" value="{{ old('nip', $dosen->nip) }}" required>
                        @error('nip') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-lg bg-light @error('name') is-invalid @enderror" name="name" value="{{ old('name', $dosen->user->name ?? '') }}" required>
                        @error('name') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">Username</label>
                            <input type="text" class="form-control bg-light @error('username') is-invalid @enderror" name="username" value="{{ old('username', $dosen->user->username ?? '') }}" required>
                            @error('username') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">Password (Opsional)</label>
                            <input type="password" class="form-control text-primary @error('password') is-invalid @enderror" name="password" placeholder="Biarkan kosong jika tidak ubah">
                            @error('password') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        @php
                            $current_k1_id = $kriterias['K1']->subKriteria->where('himpunan', $dosen->jabatan)->first()->id ?? '';
                            $current_k2_id = $kriterias['K2']->subKriteria->where('himpunan', $dosen->kualifikasi_akademik)->first()->id ?? '';
                            $current_k7_id = $kriterias['K7']->subKriteria->where('himpunan', $dosen->pedom)->first()->id ?? '';
                        @endphp
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">Kualifikasi Akademik</label>
                            <select class="form-select bg-light @error('k2_id') is-invalid @enderror" name="k2_id" required>
                                <option value="" disabled {{ old('k2_id', $current_k2_id) == '' ? 'selected' : '' }}>Pilih Kualifikasi...</option>
                                @foreach($kriterias['K2']->subKriteria as $sub)
                                    <option value="{{ $sub->id }}" {{ old('k2_id', $current_k2_id) == $sub->id ? 'selected' : '' }}>{{ $sub->himpunan }}</option>
                                @endforeach
                            </select>
                            @error('k2_id') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">Jabatan Fungsional</label>
                            <select class="form-select bg-light @error('k1_id') is-invalid @enderror" name="k1_id" required>
                                <option value="" disabled {{ old('k1_id', $current_k1_id) == '' ? 'selected' : '' }}>Pilih Jabatan...</option>
                                @foreach($kriterias['K1']->subKriteria as $sub)
                                    <option value="{{ $sub->id }}" {{ old('k1_id', $current_k1_id) == $sub->id ? 'selected' : '' }}>{{ $sub->himpunan }}</option>
                                @endforeach
                            </select>
                            @error('k1_id') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Penilaian Dosen Oleh Mahasiswa (PEDOM)</label>
                        <select class="form-select bg-light @error('k7_id') is-invalid @enderror" name="k7_id" required>
                            <option value="" disabled {{ old('k7_id', $current_k7_id) == '' ? 'selected' : '' }}>Pilih PEDOM...</option>
                            @foreach($kriterias['K7']->subKriteria as $sub)
                                <option value="{{ $sub->id }}" {{ old('k7_id', $current_k7_id) == $sub->id ? 'selected' : '' }}>{{ $sub->himpunan }}</option>
                            @endforeach
                        </select>
                        @error('k7_id') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold text-secondary">Alamat Rumah</label>
                        <textarea class="form-control bg-light @error('alamat') is-invalid @enderror" name="alamat" rows="2" required>{{ old('alamat', $dosen->alamat) }}</textarea>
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
                        <i class="fas fa-chart-line me-2 text-warning"></i> Bagian 2: Data Penilaian
                    </h5>
                </div>
                <div class="card-body px-4 pb-4 mt-2">
                    <div class="row">
                        @php
                            $matriksFields = [
                                'k3_id' => ['label' => 'Pelaksanaan Pendidikan', 'kode' => 'K3', 'db_col' => 'pendidikan'],
                                'k4_id' => ['label' => 'Pelaksanaan Penelitian', 'kode' => 'K4', 'db_col' => 'penelitian'],
                                'k5_id' => ['label' => 'Pelaksanaan Pengabdian', 'kode' => 'K5', 'db_col' => 'pengabdian'],
                                'k6_id' => ['label' => 'Kegiatan Penunjang', 'kode' => 'K6', 'db_col' => 'penunjang'],
                            ];
                        @endphp

                        @foreach($matriksFields as $name => $data)
                        @php
                            $db_val = $dosen->dataLppm->{$data['db_col']} ?? null;
                            $current_id = $kriterias[$data['kode']]->subKriteria->where('nilai', $db_val)->first()->id ?? '';
                        @endphp
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-secondary">{{ $data['label'] }}</label>
                            <select class="form-select bg-light @error($name) is-invalid @enderror" name="{{ $name }}" required>
                                <option value="" disabled {{ old($name, $current_id) == '' ? 'selected' : '' }}>Pilih {{ $data['label'] }}...</option>
                                @foreach($kriterias[$data['kode']]->subKriteria as $sub)
                                    <option value="{{ $sub->id }}" {{ old($name, $current_id) == $sub->id ? 'selected' : '' }}>{{ $sub->keterangan }} (Bobot: {{ $sub->nilai }})</option>
                                @endforeach
                            </select>
                            @error($name) <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="alert alert-warning mt-3 border-0 shadow-sm text-dark">
                        <i class="fas fa-exclamation-triangle me-2"></i> Perubahan pada nilai matriks akan serta merta merekonstruksi hasil komputasi SPK Weighted Product sistem.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Simpan -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body d-flex justify-content-end align-items-center py-4 bg-white rounded">
            <a href="{{ route('dosen.index') }}" class="btn btn-secondary btn-lg me-3 shadow-sm">
                <i class="fas fa-times me-1"></i> Batal / Keluar
            </a>
            <button type="submit" class="btn btn-warning btn-lg shadow-sm text-dark fw-bold px-5">
                <i class="fas fa-save me-1"></i> Timpa & Pembaruan
            </button>
        </div>
    </div>

</form>
@endsection
