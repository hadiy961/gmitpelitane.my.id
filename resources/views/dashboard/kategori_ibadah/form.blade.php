<div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $kategori->nama ?? '') }}">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="usia_target" class="form-label">Usia Target</label>
    <input type="text" name="usia_target" id="usia_target" class="form-control @error('usia_target') is-invalid @enderror" value="{{ old('usia_target', $kategori->usia_target ?? '') }}">
    @error('usia_target')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="durasi" class="form-label">Durasi (menit)</label>
    <input type="number" name="durasi" id="durasi" class="form-control @error('durasi') is-invalid @enderror" value="{{ old('durasi', $kategori->durasi ?? 90) }}">
    @error('durasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="foto" class="form-label">Foto (opsional)</label>
    <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror

    @if(!empty($kategori->foto))
        <img src="{{ asset('storage/' . $kategori->foto) }}" alt="foto" class="img-thumbnail mt-2" style="height: 150px; object-fit: cover;">
    @endif
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_aktif" id="is_aktif" class="form-check-input" {{ old('is_aktif', $kategori->is_aktif ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_aktif">Aktif</label>
</div>
