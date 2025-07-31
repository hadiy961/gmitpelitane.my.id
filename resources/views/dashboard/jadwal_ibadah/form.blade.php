<div class="mb-3">
    <label for="jenis_ibadah_id" class="form-label">Kategori Ibadah</label>
    <select name="jenis_ibadah_id" id="jenis_ibadah_id" class="form-select @error('jenis_ibadah_id') is-invalid @enderror" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach($jenis_ibadah as $id => $nama)
            <option value="{{ $id }}" {{ old('jenis_ibadah_id', $item->jenis_ibadah_id ?? '') == $id ? 'selected' : '' }}>
                {{ $nama }}
            </option>
        @endforeach
    </select>
    @error('jenis_ibadah_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" value="{{ old('tanggal', $item->tanggal ?? '') }}" class="form-control @error('tanggal') is-invalid @enderror">
        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="jam" class="form-label">Jam</label>
       <input type="time" name="jam" value="{{ old('jam', isset($item->jam) ? \Illuminate\Support\Carbon::parse($item->jam)->format('H:i') : '') }}" class="form-control @error('jam') is-invalid @enderror">

        @error('jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>


<div class="mb-3">
    <label for="tempat" class="form-label">Tempat</label>
    <input type="text" name="tempat" value="{{ old('tempat', $item->tempat ?? '') }}" class="form-control @error('tempat') is-invalid @enderror">
    @error('tempat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="bahasa" class="form-label">Bahasa</label>
        <input type="text" name="bahasa" value="{{ old('bahasa', $item->bahasa ?? '') }}" class="form-control @error('bahasa') is-invalid @enderror">
        @error('bahasa') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="pendeta" class="form-label">Pendeta</label>
        <input type="text" name="pendeta" value="{{ old('pendeta', $item->pendeta ?? '') }}" class="form-control @error('pendeta') is-invalid @enderror">
        @error('pendeta') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="tema" class="form-label">Tema</label>
    <input type="text" name="tema" value="{{ old('tema', $item->tema ?? '') }}" class="form-control @error('tema') is-invalid @enderror">
    @error('tema') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="liturgis" class="form-label">Liturgis</label>
    <textarea name="liturgis" rows="4" class="form-control @error('liturgis') is-invalid @enderror">{{ old('liturgis', $item->liturgis ?? '') }}</textarea>
    @error('liturgis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <textarea name="keterangan" rows="2" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $item->keterangan ?? '') }}</textarea>
    @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="is_aktif" class="form-label">Status Aktif</label>
    <select name="is_aktif" class="form-select @error('is_aktif') is-invalid @enderror">
        <option value="1" {{ old('is_aktif', $item->is_aktif ?? 1) == 1 ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('is_aktif', $item->is_aktif ?? 1) == 0 ? 'selected' : '' }}>Nonaktif</option>
    </select>
    @error('is_aktif') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
