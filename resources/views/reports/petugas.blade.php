<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Penanganan Laporan</title>
</head>
<body class="report-page">

    <main class="report-container">
        <header class="staff-page-header">
            <div>
                <p class="staff-eyebrow">PANEL PETUGAS</p>
                <h1>Dashboard Petugas Keamanan</h1>
                <p class="staff-welcome">
                    Selamat datang, {{ auth()->user()->name }}. Kelola dan tindak lanjuti laporan yang masuk.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="staff-logout-button">Logout</button>
            </form>
        </header>

        <section class="staff-report-section">
            <div class="staff-section-heading">
                <div>
                    <h2>Daftar Laporan Insiden</h2>
                    <p>Periksa informasi laporan dan perbarui status penanganannya.</p>
                </div>

                <span class="staff-report-count">
                    {{ $reports->count() }} laporan
                </span>
            </div>

            @if (session('success'))
                <div class="report-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="staff-error-alert">
                    <strong>Periksa kembali data:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @forelse ($reports as $report)
                <article class="staff-report-card">
                    <div class="staff-report-card-header">
                        <div>
                            <span class="staff-report-label">LAPORAN #{{ $report->id }}</span>
                            <h3>{{ $report->title }}</h3>
                        </div>

                        <span class="report-status status-{{ $report->status }}">
                            {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                        </span>
                    </div>

                    <div class="staff-reporter-info">
                        <div>
                            <span class="staff-info-label">Pelapor</span>
                            <strong>{{ $report->user->name }}</strong>
                        </div>
                        <div>
                            <span class="staff-info-label">Email</span>
                            <span>{{ $report->user->email }}</span>
                        </div>
                        <div>
                            <span class="staff-info-label">Kategori</span>
                            <span>{{ ucfirst(str_replace('_', ' ', $report->category)) }}</span>
                        </div>
                    </div>

                    <div class="staff-report-description">
                        <span class="staff-info-label">Deskripsi Laporan</span>
                        <p>{{ $report->description }}</p>
                    </div>

                    <div class="staff-resolution-note">
                        <span class="staff-info-label">Catatan Penanganan Saat Ini</span>
                        <p>{{ $report->resolution ?? 'Belum ada catatan.' }}</p>
                    </div>

                    <form
                        class="staff-handling-form"
                        method="POST"
                        action="{{ route('petugas.reports.update', $report) }}"
                    >
                        @csrf
                        @method('PATCH')

                        <h4>Perbarui Penanganan</h4>

                        <div class="staff-form-grid">
                            <div class="staff-form-group">
                                <label for="status-{{ $report->id }}">Status Laporan</label>
                                <select
                                    id="status-{{ $report->id }}"
                                    name="status"
                                    required
                                >
                                    <option value="diproses" @selected($report->status === 'diproses')>
                                        Diproses
                                    </option>
                                    <option value="selesai" @selected($report->status === 'selesai')>
                                        Selesai
                                    </option>
                                    <option value="ditolak" @selected($report->status === 'ditolak')>
                                        Ditolak
                                    </option>
                                </select>
                            </div>

                            <div class="staff-form-group staff-resolution-field">
                                <label for="resolution-{{ $report->id }}">Catatan Penanganan</label>
                                <textarea
                                    id="resolution-{{ $report->id }}"
                                    name="resolution"
                                    rows="3"
                                    placeholder="Tuliskan tindak lanjut atau alasan penolakan..."
                                >{{ $report->resolution }}</textarea>
                            </div>
                        </div>

                        <div class="staff-form-actions">
                            <button type="submit" class="staff-save-button">
                                Simpan Penanganan
                            </button>
                        </div>
                    </form>
                </article>
            @empty
                <div class="report-empty">
                    <h3>Belum ada laporan masuk</h3>
                    <p>Laporan baru dari mahasiswa akan muncul di halaman ini.</p>
                </div>
            @endforelse
        </section>
    </main>

</body>
</html>