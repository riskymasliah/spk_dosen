<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SPK Dosen</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: #fff;
            flex-shrink: 0;
            padding-top: 1.5rem;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 600;
            text-align: center;
            padding-bottom: 1.5rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid #4f5962;
        }
        .sidebar-nav {
            flex-grow: 1;
            padding-left: 0;
            list-style: none;
        }
        .sidebar-nav a {
            color: #c2c7d0;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .sidebar-nav a i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            color: #fff;
            background-color: #007bff;
        }
        .main-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        .top-header {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .top-header-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 500;
            color: #333;
        }
        .user-profile {
            display: flex;
            align-items: center;
            color: #555;
            font-weight: 500;
        }
        .content {
            padding: 2rem;
            flex-grow: 1;
        }
    </style>
</head>
<body>

    <!-- Sidebar (Eksklusif Navigation) -->
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand text-decoration-none text-white d-block">
            <i class="fas fa-cube text-primary me-2"></i> Kinerja Dosen
            <i class="fas fa-cube text-primary me-2"></i> Program Studi Sistem Informasi
            <i></i> Universitas Mulawarman
        </a>
        <ul class="sidebar-nav">
            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'pimpinan']))
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') || request()->is('/') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="mt-2 mb-2 border-top border-secondary"></li>
            @endif
            <li class="mt-2 mb-2 border-top border-secondary"></li>

            <li>
                <a href="{{ route('perhitungan.index') }}" class="{{ request()->routeIs('perhitungan.*') || (in_array(auth()->user()->role, ['dosen', 'mahasiswa']) && request()->is('/')) ? 'active' : '' }}">
                    <i class="fas fa-calculator"></i> Hasil Ranking 
                </a>
            </li>
            <li class="mt-2 mb-2 border-top border-secondary"></li>

            @if(auth()->check() && auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('dosen.index') }}" class="{{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i> Data Dosen
                </a>
            </li>
            <li>
                <a href="{{ route('kriteria.index') }}" class="{{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
                    <i class="fas fa-list-alt"></i> Data Kriteria
                </a>
            </li>
            <li>
                <a href="{{ route('sub_kriteria.index') }}" class="{{ request()->routeIs('sub_kriteria.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i> Bobot Kriteria
                </a>
            </li>
            @endif
            <!-- Tambahkan menu lain di sini -->
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <!-- Header (Hanya Judul dan Profile, TANPA navigasi) -->
        <header class="top-header">
            <h1 class="top-header-title">@yield('title', 'Dashboard')</h1>
            <div class="user-profile dropdown">
                <a href="#" class="text-decoration-none text-secondary dropdown-toggle" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle fa-lg me-2"></i> {{ auth()->check() ? auth()->user()->nama ?? auth()->user()->username : 'Admin' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="userMenuDropdown">
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger fw-bold"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <!-- Content Page -->
        <main class="content">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
