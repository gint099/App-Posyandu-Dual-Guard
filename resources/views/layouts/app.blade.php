<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kader - Posyandu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: #2C3E50;
            color: white;
        }

        .sidebar a {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            padding: 12px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #34495E;
            color: white;
            border-left: 4px solid #3498DB;
        }

        .content {
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <!-- Sidebar -->
        <div class="sidebar p-3" style="width: 250px;">
            <h4 class="text-center mb-4 fw-bold">POSYANDU</h4>

            {{-- MENU UNTUK ADMIN --}}
            @if (Auth::guard('admin')->check())
                <small class="text-muted text-uppercase ms-2" style="font-size: 0.7rem;">Admin Kelurahan</small>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                </a>
                <a href="{{ route('admin.kader.index') }}" class="{{ request()->is('admin/kader*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users-gear me-2"></i> Data Kader
                </a>
                <a href="{{ route('admin.jadwal.index') }}"
                    class="{{ request()->is('admin/jadwal*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-alt me-2"></i> Jadwal Kegiatan
                </a>

                {{-- MENU UNTUK KADER --}}
            @elseif(Auth::guard('web')->check())
                <small class="text-muted text-uppercase ms-2" style="font-size: 0.7rem;">Menu Kader</small>
                <a href="{{ route('kader.dashboard') }}" class="{{ request()->is('kader/dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-home me-2"></i> Dashboard
                </a>
                <a href="{{ route('balita.index') }}" class="{{ request()->is('kader/balita*') ? 'active' : '' }}">
                    <i class="fa-solid fa-baby me-2"></i> Data Balita
                </a>
                <a href="{{ route('lansia.index') }}" class="{{ request()->is('kader/lansia*') ? 'active' : '' }}">
                    <i class="fa-solid fa-person-cane me-2"></i> Data Lansia
                </a>
            @endif

            <hr>
            <form action="{{ route('logout') }}" method="POST" class="mt-auto">
                @csrf
                <button type="submit" class="btn btn-danger w-100 btn-sm">
                    <i class="fa-solid fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 content">
            <nav class="navbar navbar-light bg-white shadow-sm mb-4 rounded">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1">Halo, {{ Auth::user()->name ?? 'Kader' }}</span>
                </div>
            </nav>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
