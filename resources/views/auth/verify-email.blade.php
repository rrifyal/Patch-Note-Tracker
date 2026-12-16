<x-guest-layout>
    <h1 class="h4 mb-1">Verifikasi Email</h1>
    <p class="text-muted small mb-4">
        Terima kasih sudah mendaftar! Sebelum mulai, verifikasi email kamu lewat link yang sudah kami kirim.
        Kalau tidak menerima email, kami bisa mengirim ulang.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success py-2 small">
            Link verifikasi baru sudah dikirim ke email yang kamu daftarkan.
        </div>
    @endif

    <div class="d-flex align-items-center justify-content-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Kirim Ulang Email Verifikasi</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-muted small p-0">Logout</button>
        </form>
    </div>
</x-guest-layout>
