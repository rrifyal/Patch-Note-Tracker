<x-guest-layout>
    <h1 class="h4 mb-1">Konfirmasi Password</h1>
    <p class="text-muted small mb-4">
        Ini area aman. Silakan konfirmasi password kamu sebelum melanjutkan.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="d-flex justify-content-end">
            <x-primary-button>Konfirmasi</x-primary-button>
        </div>
    </form>
</x-guest-layout>
