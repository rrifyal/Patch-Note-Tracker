<section>
    <h2 class="h5 text-danger">Hapus Akun</h2>
    <p class="text-muted small">
        Setelah akun dihapus, semua data terkait akan hilang permanen. Masukkan password untuk konfirmasi.
    </p>

    <form method="post" action="{{ route('profile.destroy') }}"
          onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?')">
        @csrf
        @method('delete')

        <div class="mb-3">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" name="password" type="password" placeholder="Password" />
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
        </div>

        <x-danger-button>Hapus Akun</x-danger-button>
    </form>
</section>
