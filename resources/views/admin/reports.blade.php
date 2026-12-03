<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Seluruh Laporan</title>
</head>
<body class="all-reports-page">

    <main class="all-reports-container">
        <header class="all-reports-header">
            <div>
                <span class="all-reports-eyebrow">ADMINISTRATOR</span>
                <h1>Seluruh Laporan Insiden</h1>
                <p>Pantau laporan insiden yang masuk dan status penanganannya.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="all-reports-back">
                Kembali ke Dashboard
            </a>
        </header>

        <section class="all-reports-list">
            @forelse ($reports as $report)
                <article class="all-report-card">
                    <div class="all-report-top">
                        <div>
                            <span class="all-report-label">LAPORAN INSIDEN</span>
                            <h2>{{ $report->title }}</h2>
                        </div>

                        <span class="all-report-status status-{{ \Illuminate\Support\Str::slug($report->status) }}">
                            {{ $report->status }}
                        </span>
                    </div>

                    <div class="all-report-meta">
                        <div>
                            <span>Pelapor</span>
                            <strong>{{ $report->user->name }}</strong>
                        </div>

                        <div>
                            <span>Kategori</span>
                            <strong>{{ $report->category }}</strong>
                        </div>

                        <div>
                            <span>Petugas</span>
                            <strong>{{ $report->handler?->name ?? 'Belum ditangani' }}</strong>
                        </div>

                        <div>
                            <span>Tanggal laporan</span>
                            <strong>{{ $report->created_at->format('d-m-Y H:i') }}</strong>
                        </div>
                    </div>

                    <div class="all-report-section">
                        <h3>Deskripsi</h3>
                        <p>{{ $report->description }}</p>
                    </div>

                    <div class="all-report-resolution">
                        <h3>Catatan Penanganan</h3>
                        <p>{{ $report->resolution ?? 'Belum ada catatan.' }}</p>
                    </div>
                </article>
            @empty
                <div class="all-reports-empty">
                    <div class="all-reports-empty-icon">▤</div>
                    <h2>Belum ada laporan insiden</h2>
                    <p>Laporan yang masuk akan ditampilkan di halaman ini.</p>
                </div>
            @endforelse
        </section>
    </main>

</body>
</html>