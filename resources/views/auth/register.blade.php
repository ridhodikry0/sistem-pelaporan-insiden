<x-guest-layout>
    <div class="auth-heading">
        <h1>Buat Akun Baru</h1>
        <p>Daftar untuk menggunakan sistem Keamanan Digital.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf

        <div class="auth-field">
            <x-input-label for="name" :value="__('Nama Lengkap')" />

            <x-text-input
                id="name"
                class="auth-input"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error :messages="$errors->get('name')" class="auth-error" />
        </div>

        <div class="auth-field">
            <x-input-label for="email" :value="__('Email')" />

            <x-text-input
                id="email"
                class="auth-input"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />

            <x-input-error :messages="$errors->get('email')" class="auth-error" />
        </div>

        <div class="auth-field">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input
                id="password"
                class="auth-input"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password')" class="auth-error" />
        </div>

        <div class="auth-field">
            <x-input-label
                for="password_confirmation"
                :value="__('Konfirmasi Password')"
            />

            <x-text-input
                id="password_confirmation"
                class="auth-input"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="auth-error"
            />
        </div>

        <x-primary-button class="auth-button">
            Daftar Sekarang
        </x-primary-button>

        <p class="auth-switch">
            Sudah punya akun?
            <a class="auth-link" href="{{ route('login') }}">Masuk</a>
        </p>
    </form>
</x-guest-layout>