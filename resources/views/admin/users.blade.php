<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Manajemen Pengguna</title>
</head>
<body class="report-page">

    <main class="report-container">

        <header class="staff-page-header">
            <div>
                <p class="staff-eyebrow">PANEL ADMINISTRATOR</p>
                <h1>Manajemen Pengguna</h1>
                <p class="staff-welcome">
                    Kelola akun pengguna dan atur hak akses sistem keamanan digital.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="report-back-link">
                Kembali ke Dashboard
            </a>
        </header>

        @if (session('success'))
            <div class="report-success">
                ✓ {{ session('success') }}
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

        <section class="user-management-card">
            <div class="user-management-heading">
                <div class="user-heading-icon">+</div>
                <div>
                    <h2>Buat Akun Pengguna</h2>
                    <p>Tambahkan pengguna baru ke dalam sistem.</p>
                </div>
            </div>

            <form class="user-create-form" method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="user-form-grid">
                    <div class="staff-form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <div class="staff-form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                        >
                    </div>

                    <div class="staff-form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Buat password"
                            required
                        >
                    </div>

                    <div class="staff-form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                        >
                    </div>

                    <div class="staff-form-group user-role-field">
                        <label for="role">Level Akses</label>
                        <select id="role" name="role" required>
                            <option value="pelapor" @selected(old('role') === 'pelapor')>
                                Pelapor
                            </option>
                            <option value="petugas" @selected(old('role') === 'petugas')>
                                Petugas Keamanan
                            </option>
                        </select>
                    </div>
                </div>

                <div class="user-create-footer">
                    <p>Pastikan level akses sesuai dengan tugas pengguna.</p>
                    <button type="submit" class="staff-save-button">
                        Buat Akun Pengguna
                    </button>
                </div>
            </form>
        </section>

        <section class="user-management-card">
            <div class="user-management-heading">
                <div class="user-heading-icon">▤</div>
                <div>
                    <h2>Daftar Pengguna</h2>
                    <p>Periksa akun yang terdaftar dan ubah hak aksesnya.</p>
                </div>
            </div>

            <div class="user-table-wrapper">
                <table class="user-management-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Hak Akses</th>
                            <th>Ubah Hak Akses</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="user-name-cell">
                                        <span class="user-avatar">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                        <strong>{{ $user->name }}</strong>
                                    </div>
                                </td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    <span class="user-role-badge role-{{ $user->role }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                <td>
                                    @if ($user->id !== auth()->id())
                                        <form
                                            class="user-role-form"
                                            method="POST"
                                            action="{{ route('admin.users.update-role', $user) }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <select name="role" required>
                                                <option
                                                    value="pelapor"
                                                    @selected($user->role === 'pelapor')
                                                >
                                                    Pelapor
                                                </option>

                                                <option
                                                    value="petugas"
                                                    @selected($user->role === 'petugas')
                                                >
                                                    Petugas
                                                </option>

                                                <option
                                                    value="admin"
                                                    @selected($user->role === 'admin')
                                                >
                                                    Admin
                                                </option>
                                            </select>

                                            <button type="submit" class="user-update-button">
                                                Simpan
                                            </button>
                                        </form>
                                    @else
                                        <span class="user-active-admin">
                                            Admin aktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="user-table-empty">
                                    Belum ada pengguna terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

</body>
</html>