<div class="mb-3">
    <label for="nama" class="form-label">Nama Game <span class="text-danger">*</span></label>
    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $game?->nama) }}" required>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="genre" class="form-label">Genre</label>
        <input type="text" name="genre" id="genre" class="form-control @error('genre') is-invalid @enderror"
               value="{{ old('genre', $game?->genre) }}" placeholder="Contoh: MOBA, FPS, Action RPG">
        @error('genre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="developer" class="form-label">Developer</label>
        <input type="text" name="developer" id="developer" class="form-control @error('developer') is-invalid @enderror"
               value="{{ old('developer', $game?->developer) }}" placeholder="Contoh: Moonton">
        @error('developer')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">URL Gambar Cover</label>
    <input type="text" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror"
           value="{{ old('gambar', $game?->gambar) }}" placeholder="https://contoh.com/cover.jpg">
    <div class="form-text">
        Opsional. Tempel URL gambar langsung (berakhiran .jpg / .png / .webp / .gif).
        Link halaman Google Images atau website biasa tidak akan tampil sebagai gambar.
    </div>
    @error('gambar')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
