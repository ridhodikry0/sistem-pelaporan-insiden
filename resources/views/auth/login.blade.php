<x-guest-layout>
    <div class="auth-heading">
        <h1>Selamat Datang</h1>
        <p>Masuk untuk melanjutkan ke Keamanan Digital.</p>
    </div>

    <x-auth-session-status
        class="auth-session-status"
        :status="session('status')"
    />

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <div class="auth-field">
            <x-input-label for="email" :value="__('Email')" />

            <x-text-input
                id="email"
                class="auth-input"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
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
                autocomplete="current-password"
            />

            <x-input-error :messages="$errors->get('password')" class="auth-error" />
        </div>

        <div class="auth-options">
            <label for="remember_me" class="auth-remember">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                >
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <x-primary-button class="auth-button">
            Masuk
        </x-primary-button>

        <p class="auth-switch">
            Belum punya akun?
            <a class="auth-link" href="{{ route('register') }}">Daftar</a>
        </p>
    </form>
</x-guest-layout>