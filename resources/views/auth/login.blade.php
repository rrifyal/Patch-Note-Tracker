<x-guest-layout>
    <h1 class="h4 mb-1">Masuk</h1>
    <p class="text-muted small mb-4">Silakan login untuk mengelola patch note.</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="form-check mb-3">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label small">Ingat saya</label>
        </div>

        <div class="d-flex align-items-center justify-content-between">
            @if (Route::has('password.request'))
                <a class="small" href="{{ route('password.request') }}">Lupa password?</a>
            @endif

            <x-primary-button>Masuk</x-primary-button>
        </div>
    </form>

    <hr class="my-4">

    <p class="small text-muted mb-0">
        Belum punya akun? <a href="{{ route('register') }}">Register di sini</a>.
    </p>
</x-guest-layout>
