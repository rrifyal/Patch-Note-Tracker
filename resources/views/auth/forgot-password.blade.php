<x-guest-layout>
    <h1 class="h4 mb-1">Lupa Password</h1>
    <p class="text-muted small mb-4">
        Masukkan email akun kamu, kami akan mengirim link untuk membuat password baru.
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="d-flex justify-content-end">
            <x-primary-button>Kirim Link Reset</x-primary-button>
        </div>
    </form>
</x-guest-layout>
