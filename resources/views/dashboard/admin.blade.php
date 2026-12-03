<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="dashboard-layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">S</div>
            <span>SecureReport</span>
        </div>

        <div class="nav-label">Menu Utama</div>

        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-link active">
                ◈ Dashboard
            </a>

            <a href="{{ route('admin.users') }}" class="nav-link">
                ♙ Manajemen Pengguna
            </a>

            <a href="{{ route('admin.reports') }}" class="nav-link">
                ▤ Seluruh Laporan
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ Keluar dari Sistem
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <strong>Panel Administrator</strong>
                <small>Keamanan dan pengelolaan sistem</small>
            </div>

            <div class="user-chip">
                <div class="avatar">A</div>
                <div>
                    {{ auth()->user()->name }}
                    <small>Administrator</small>
                </div>
            </div>
        </header>

        <div class="dashboard-content">

            <section class="welcome-banner">
                <h1>Selamat datang, {{ auth()->user()->name }}!</h1>
                <p>
                    Kelola pengguna, pantau laporan insiden,
                    dan pastikan setiap laporan ditangani dengan baik.
                </p>
            </section>

            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">▤</div>
                    <div class="stat-label">Total Laporan</div>
                    <p class="stat-value">{{ $totalLaporan }}</p>
                    <p>Seluruh laporan insiden yang masuk.</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⌛</div>
                    <div class="stat-label">Menunggu</div>
                    <p class="stat-value">{{ $laporanMenunggu }}</p>
                    <p>Laporan yang belum ditangani.</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⌁</div>
                    <div class="stat-label">Sedang Diproses</div>
                    <p class="stat-value">{{ $laporanDiproses }}</p>
                    <p>Laporan yang sedang ditangani.</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">✓</div>
                    <div class="stat-label">Selesai</div>
                    <p class="stat-value">{{ $laporanSelesai }}</p>
                    <p>Laporan yang sudah diselesaikan.</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">♙</div>
                    <div class="stat-label">Total Pengguna</div>
                    <p class="stat-value">{{ $totalPengguna }}</p>
                    <p>Seluruh akun yang terdaftar di sistem.</p>
                </div>

            </section>

            <div class="panel">
                <div class="panel-header">
                    <h2>Akses Cepat</h2>
                </div>

                <div class="action-grid">

                    <a href="{{ route('admin.users') }}" class="action-card">
                        <div class="stat-icon">♙</div>
                        <h3>Manajemen Pengguna</h3>
                        <p>
                            Buat akun Petugas, kelola pengguna,
                            dan atur hak akses.
                        </p>
                        <span class="action-arrow">Buka menu →</span>
                    </a>

                    <a href="{{ route('admin.reports') }}" class="action-card">
                        <div class="stat-icon">▤</div>
                        <h3>Seluruh Laporan</h3>
                        <p>
                            Lihat laporan insiden beserta status
                            dan catatan penanganannya.
                        </p>
                        <span class="action-arrow">Buka menu →</span>
                    </a>

                </div>
            </div>

        </div>
    </main>

</div>

</body>
</html>