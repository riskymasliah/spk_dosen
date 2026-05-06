@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Dashboard Utama</h2>
    <p class="text-muted">Selamat Datang, {{ auth()->user()->name ?? auth()->user()->username }}! Anda login sebagai {{ ucfirst(auth()->user()->role ?? 'Guest') }}.</p>
</div>

<div class="row">
    <!-- Card 1: Total Pengguna -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 bg-primary text-white h-100 rounded-3">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-bold mb-1 text-white-50">Total Pengguna</h6>
                    <h2 class="mb-0 fw-bold">{{ $totalUser ?? 0 }}</h2>
                </div>
                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                    <i class="fas fa-user fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 2: Total Dosen -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 bg-success text-white h-100 rounded-3">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-bold mb-1 text-white-50">Total Dosen</h6>
                    <h2 class="mb-0 fw-bold">{{ $totalDosen ?? 0 }}</h2>
                </div>
                <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                    <i class="fas fa-graduation-cap fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 3: Total Kriteria -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 bg-warning text-dark h-100 rounded-3">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-bold mb-1 text-dark-50" style="opacity: 0.7;">Total Kriteria</h6>
                    <h2 class="mb-0 fw-bold">{{ $totalKriteria ?? 0 }}</h2>
                </div>
                <div class="bg-white text-warning rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                    <i class="fas fa-list fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 4: Total Penilaian -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 bg-info text-white h-100 rounded-3">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-bold mb-1 text-white-50">Total Penilaian</h6>
                    <h2 class="mb-0 fw-bold">{{ $totalPenilaian ?? 0 }}</h2>
                </div>
                <div class="bg-white text-info rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                    <i class="fas fa-check fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
