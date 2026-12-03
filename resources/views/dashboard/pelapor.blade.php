<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelapor</title>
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
            <a href="{{ route('pelapor.dashboard') }}" class="nav-link active">
                ◈ Dashboard
            </a>

            <a href="{{ route('reports.create') }}" class="nav-link">
                + Buat Laporan
            </a>

            <a href="{{ route('reports.index') }}" class="nav-link">
                ▤ Laporan Saya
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
                <strong>Portal Pelaporan Insiden</strong>
                <small>Laporkan dan pantau insiden keamanan digital</small>
            </div>

            <div class="user-chip">
                <div class="avatar">P</div>
                <div>
                    {{ auth()->user()->name }}
                    <small>Pelapor</small>
                </div>
            </div>
        </header>

        <div class="dashboard-content">

            <section class="welcome-banner">
                <h1>Halo, {{ auth()->user()->name }}!</h1>
                <p>
                    Temukan aktivitas mencurigakan?
                    Laporkan insiden keamanan digital melalui sistem ini
                    agar dapat segera ditindaklanjuti.
                </p>

                <a href="{{ route('reports.create') }}" class="button">
                    + Buat Laporan Baru
                </a>
            </section>

            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">▤</div>
                    <div class="stat-label">Total Laporan</div>
                    <p class="stat-value">{{ $totalLaporan }}</p>
                    <p>Seluruh laporan yang pernah Anda kirim.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⌛</div>
                    <div class="stat-label">Menunggu</div>
                    <p class="stat-value">{{ $laporanMenunggu }}</p>
                    <p>Laporan yang belum ditangani Petugas.</p>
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

                    <a href="{{ route('reports.create') }}" class="action-card">
                        <div class="stat-icon">+</div>
                        <h3>Buat Laporan Baru</h3>
                        <p>
                            Isi formulir untuk melaporkan insiden
                            keamanan digital.
                        </p>
                        <span class="action-arrow">Buat laporan →</span>
                    </a>

                    <a href="{{ route('reports.index') }}" class="action-card">
                        <div class="stat-icon">▤</div>
                        <h3>Laporan Saya</h3>
                        <p>
                            Periksa laporan yang telah dikirim,
                            status, dan catatan penanganannya.
                        </p>
                        <span class="action-arrow">Lihat laporan →</span>
                    </a>

                </div>
            </div>

        </div>
    </main>

</div>

</body>
</html>