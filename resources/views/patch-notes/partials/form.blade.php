<div class="row">
    <div class="col-md-4 mb-3">
        <label for="versi" class="form-label">Versi <span class="text-danger">*</span></label>
        <input type="text" name="versi" id="versi" class="form-control @error('versi') is-invalid @enderror"
               value="{{ old('versi', $patchNote?->versi) }}" placeholder="Contoh: 1.9.20" required>
        @error('versi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="tanggal_rilis" class="form-label">Tanggal Rilis <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_rilis" id="tanggal_rilis"
               class="form-control @error('tanggal_rilis') is-invalid @enderror"
               value="{{ old('tanggal_rilis', $patchNote?->tanggal_rilis?->format('Y-m-d')) }}" required>
        @error('tanggal_rilis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
    <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror"
           value="{{ old('judul', $patchNote?->judul) }}" placeholder="Contoh: Penyesuaian Hero Assassin" required>
    @error('judul')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="ringkasan" class="form-label">Ringkasan</label>
    <textarea name="ringkasan" id="ringkasan" rows="4"
              class="form-control @error('ringkasan') is-invalid @enderror"
              placeholder="Ringkasan singkat isi patch ini (opsional).">{{ old('ringkasan', $patchNote?->ringkasan) }}</textarea>
    @error('ringkasan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
