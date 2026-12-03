<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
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
            <a href="{{ route('petugas.dashboard') }}" class="nav-link active">
                ◈ Dashboard
            </a>

            <a href="{{ route('petugas.reports') }}" class="nav-link">
                ▤ Laporan Masuk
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
                <strong>Panel Petugas Keamanan</strong>
                <small>Verifikasi dan penanganan insiden</small>
            </div>

            <div class="user-chip">
                <div class="avatar">P</div>
                <div>
                    {{ auth()->user()->name }}
                    <small>Petugas Keamanan</small>
                </div>
            </div>
        </header>

        <div class="dashboard-content">

            <section class="welcome-banner">
                <h1>Selamat datang, {{ auth()->user()->name }}!</h1>
                <p>
                    Periksa laporan yang masuk, lakukan penanganan,
                    dan perbarui status setiap insiden.
                </p>

                <a href="{{ route('petugas.reports') }}" class="button">
                    Lihat Laporan Masuk →
                </a>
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

            </section>

            <div class="panel">
                <div class="panel-header">
                    <h2>Akses Cepat</h2>
                </div>

                <div class="action-grid">

                    <a href="{{ route('petugas.reports') }}" class="action-card">
                        <div class="stat-icon">▤</div>
                        <h3>Daftar Laporan</h3>
                        <p>
                            Lihat laporan dari seluruh Pelapor
                            dan periksa detail insidennya.
                        </p>
                        <span class="action-arrow">Buka menu →</span>
                    </a>

                    <a href="{{ route('petugas.reports') }}" class="action-card">
                        <div class="stat-icon">⌁</div>
                        <h3>Penanganan Insiden</h3>
                        <p>
                            Ubah status laporan dan tambahkan
                            catatan hasil penanganan.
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