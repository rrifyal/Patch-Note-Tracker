<div class="row">
    <div class="col-md-4 mb-3">
        <label for="tipe" class="form-label">Tipe Perubahan <span class="text-danger">*</span></label>
        <select name="tipe" id="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
            @foreach (\App\Models\GameChange::TIPE_LIST as $tipeItem)
                <option value="{{ $tipeItem }}" @selected(old('tipe', $change?->tipe) === $tipeItem)>
                    {{ \App\Models\GameChange::label($tipeItem) }}
                </option>
            @endforeach
        </select>
        @error('tipe')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8 mb-3">
        <label for="target" class="form-label">Target</label>
        <input type="text" name="target" id="target" class="form-control @error('target') is-invalid @enderror"
               value="{{ old('target', $change?->target) }}" placeholder="Contoh: Ling, Raze, Item Antique Cuirass">
        <div class="form-text">Opsional. Nama karakter, item, atau fitur yang terkena perubahan.</div>
        @error('target')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
    <textarea name="deskripsi" id="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror"
              placeholder="Jelaskan detail perubahannya..." required>{{ old('deskripsi', $change?->deskripsi) }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
