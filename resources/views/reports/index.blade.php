<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Laporan Saya</title>
</head>
<body class="report-page">

    <main class="report-container">

        <header class="report-page-header">
            <div>
                <p class="report-eyebrow">PORTAL PELAPOR</p>
                <h1>Laporan Insiden Saya</h1>
                <p class="report-subtitle">
                    Pantau laporan yang sudah Anda kirim dan status penanganannya.
                </p>
            </div>

            <a href="{{ route('reports.create') }}" class="report-primary-link">
                + Buat Laporan Baru
            </a>
        </header>

        @if (session('success'))
            <div class="report-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        <section class="report-list">

            @forelse ($reports as $report)

                <article class="report-item">

                    <div class="report-item-top">
                        <div class="report-item-title">
                            <span class="report-item-label">LAPORAN INSIDEN</span>
                            <h2>{{ $report->title }}</h2>
                        </div>

                        <span class="report-status status-{{ $report->status }}">
                            {{ ucfirst($report->status) }}
                        </span>
                    </div>

                    <div class="report-item-meta">
                        <span>
                            <strong>Kategori</strong>
                            {{ ucfirst(str_replace('_', ' ', $report->category)) }}
                        </span>

                        <span>
                            <strong>Tanggal</strong>
                            {{ $report->created_at->format('d-m-Y H:i') }}
                        </span>
                    </div>

                    <div class="report-item-description">
                        <h3>Deskripsi Insiden</h3>
                        <p>{{ $report->description }}</p>
                    </div>

                </article>

            @empty

                <div class="report-empty">
                    <div class="report-empty-icon">▤</div>
                    <h2>Belum Ada Laporan</h2>
                    <p>
                        Anda belum mengirim laporan insiden.
                        Buat laporan pertama untuk memulai.
                    </p>

                    <a href="{{ route('reports.create') }}" class="report-primary-link">
                        + Buat Laporan Baru
                    </a>
                </div>

            @endforelse

        </section>

    </main>

</body>
</html>