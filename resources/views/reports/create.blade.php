<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Buat Laporan Insiden</title>
</head>
<body class="report-page">

    <main class="report-container">
        <header class="report-page-header">
            <div>
                <p class="report-eyebrow">PELAPOR</p>
                <h1>Buat Laporan Insiden</h1>
                <p class="report-subtitle">
                    Sampaikan detail insiden keamanan digital yang ingin dilaporkan.
                </p>
            </div>

            <a class="report-back-link" href="{{ route('reports.index') }}">
                Kembali ke Laporan Saya
            </a>
        </header>

        @if ($errors->any())
            <div class="report-error">
                <strong>Periksa kembali data laporan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="report-card">
            <div class="report-card-heading">
                <h2>Informasi Insiden</h2>
                <p>Isi semua kolom berikut dengan informasi yang sesuai.</p>
            </div>

            <form class="report-form" method="POST" action="{{ route('reports.store') }}">
                @csrf

                <div class="report-field">
                    <label for="title">Judul Insiden</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        maxlength="150"
                        placeholder="Contoh: Akun email mengalami akses tidak dikenal"
                        required
                    >
                </div>

                <div class="report-field">
                    <label for="category">Kategori Insiden</label>
                    <select id="category" name="category" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="akun_diretas">Akun Diretas</option>
                        <option value="phishing">Phishing</option>
                        <option value="kebocoran_data">Kebocoran Data</option>
                        <option value="akses_tanpa_izin">Akses Tanpa Izin</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="report-field">
                    <label for="description">Deskripsi Insiden</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="6"
                        placeholder="Jelaskan apa yang terjadi, kapan insiden diketahui, dan informasi terkait lainnya..."
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <div class="report-form-footer">
                    <p>Pastikan informasi yang dikirim sudah benar.</p>
                    <button class="report-submit-button" type="submit">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </section>
    </main>

</body>
</html>