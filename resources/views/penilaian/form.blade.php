@extends('layouts.app')

@section('title', 'Form Penilaian Kuesioner Dosen')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <!-- Kartu Identitas Dosen Target -->
        <div class="card shadow-sm border-0 mb-4 bg-primary text-white">
            <div class="card-body d-flex align-items-center p-4">
                <i class="fas fa-user-tie fa-3x me-4 text-white-50"></i>
                <div>
                    <h4 class="fw-bold mb-1">Objek Penilaian: {{ $dosen->user->name ?? 'Anonim' }}</h4>
                    <p class="mb-0 text-white-50 font-monospace">
                        <i class="fas fa-id-card me-1"></i> NIP: {{ $dosen->nip }} | <i class="fas fa-briefcase ms-2 me-1"></i> {{ $dosen->jabatan }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Form Kartu Kuesioner Primer -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
                <h5 class="card-title text-secondary fw-bold mb-0">
                    <i class="fas fa-list-ol me-2 text-warning"></i> Lembar Input Numerik Kuesioner
                </h5>
                <small class="text-muted mt-2 d-block">Mohon isikan angka performa (desimal diizinkan). Hasil (Avg) akan ditabulasi secara sistemik.</small>
            </div>
            
            <div class="card-body px-4 pb-4 mt-3">
                <form action="{{ route('penilaian.store', $dosen->id) }}" method="POST">
                    @csrf
                    
                    @php
                        // Mapping struktur pertanyaan referensial kuesioner dinamis
                        $questions = [
                            'q1' => 'Kategori Q1: Pedagogik dan Penguasaan Materi',
                            'q2' => 'Kategori Q2: Kompetensi Kepribadian / Sikap',
                            'q3' => 'Kategori Q3: Kompetensi Sosial dan Sosialisasi',
                            'q4' => 'Kategori Q4: Kompetensi Etos Kerja dan Profesionalisme',
                            'q5' => 'Kategori Q5: Disiplin Kehadiran dan Tata Tertib',
                        ];
                    @endphp

                    @foreach($questions as $key => $label)
                    <div class="mb-4">
                        <label for="{{ $key }}" class="form-label fw-bold text-secondary">{{ $label }}</label>
                        <div class="input-group input-group-lg shadow-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-pen-nib text-light"></i></span>
                            <input type="number" step="0.01" class="form-control bg-white border-start-0 text-primary fw-bold font-monospace @error($key) is-invalid @enderror" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $penilaian->$key ?? '') }}" placeholder="Berikan skor..." required min="0">
                            @error($key)
                                <div class="invalid-feedback fw-bold">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    @endforeach
                    
                    <div class="d-flex justify-content-end border-top pt-4 mt-4">
                        <a href="{{ route('penilaian.index') }}" class="btn btn-secondary btn-lg me-2 shadow-sm rounded-3">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm fw-bold px-4 rounded-3">
                            <i class="fas fa-paper-plane me-2"></i> {{ isset($penilaian) ? 'Update Evaluasi Berjalan' : 'Simpan Tabulasi Nilai' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</div>
@endsection
