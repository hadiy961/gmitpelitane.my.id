@php
    $jenis = $jenis ?? old('jenis_administrasi');
@endphp

{{-- Alert untuk errors umum --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h6 class="alert-heading">
            <i class="ri-error-warning-line me-1"></i>Terdapat kesalahan pada form:
        </h6>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Tanggal --}}
@if(in_array($jenis, ['kolekta', 'natsar', 'rayon', 'syukuran', 'lelang']))
    <div class="mb-3">
        <label for="tanggal" class="form-label">
            Tanggal <span class="text-danger">*</span>
        </label>
        <input type="date"
               id="tanggal"
               name="tanggal"
               class="form-control @error('tanggal') is-invalid @enderror"
               value="{{ old('tanggal', isset($data) ? $data->tanggal?->format('Y-m-d') : '') }}"
               max="{{ date('Y-m-d') }}"
               required>
        @error('tanggal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Pilih tanggal transaksi (tidak boleh lebih dari hari ini)</div>
    </div>
@endif

{{-- Jumlah --}}
@if(in_array($jenis, ['kolekta', 'natsar', 'rayon', 'syukuran', 'lelang']))
    <div class="mb-3">
        <label for="jumlah" class="form-label">
            Jumlah (Rp) <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number"
                   id="jumlah"
                   step="1"
                   min="0"
                   name="jumlah"
                   class="form-control @error('jumlah') is-invalid @enderror"
                   value="{{ old('jumlah', $data->jumlah ?? '') }}"
                   placeholder="0"
                   required>
        </div>
        @error('jumlah')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Masukkan jumlah dalam rupiah (tanpa tanda koma atau titik)</div>
    </div>
@endif

{{-- Rayon --}}
@if(in_array($jenis, ['rayon', 'syukuran', 'lelang']))
    <div class="mb-3">
        <label for="rayon" class="form-label">Rayon</label>
        <input type="text"
               id="rayon"
               name="rayon"
               class="form-control @error('rayon') is-invalid @enderror"
               value="{{ old('rayon', $data->rayon ?? '') }}"
               placeholder="Masukkan nama rayon">
        @error('rayon')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

{{-- Tempat (khusus syukuran) --}}
@if($jenis === 'syukuran')
    <div class="mb-3">
        <label for="tempat" class="form-label">Tempat</label>
        <input type="text"
               id="tempat"
               name="tempat"
               class="form-control @error('tempat') is-invalid @enderror"
               value="{{ old('tempat', $data->tempat ?? '') }}"
               placeholder="Masukkan lokasi syukuran">
        @error('tempat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

{{-- Nama Barang & Penjawab (khusus lelang) --}}
@if($jenis === 'lelang')
    <div class="mb-3">
        <label for="nama_barang" class="form-label">Nama Barang</label>
        <input type="text"
               id="nama_barang"
               name="nama_barang"
               class="form-control @error('nama_barang') is-invalid @enderror"
               value="{{ old('nama_barang', $data->nama_barang ?? '') }}"
               placeholder="Masukkan nama barang yang dilelang">
        @error('nama_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nama_penjawab" class="form-label">Penanggung Jawab</label>
        <input type="text"
               id="nama_penjawab"
               name="nama_penjawab"
               class="form-control @error('nama_penjawab') is-invalid @enderror"
               value="{{ old('nama_penjawab', $data->nama_penjawab ?? '') }}"
               placeholder="Masukkan nama penanggung jawab">
        @error('nama_penjawab')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

{{-- Keterangan --}}
<div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <textarea id="keterangan"
              name="keterangan"
              class="form-control @error('keterangan') is-invalid @enderror"
              rows="3"
              placeholder="Masukkan keterangan tambahan (opsional)">{{ old('keterangan', $data->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Maksimal 1000 karakter</div>
</div>

{{-- Tombol Submit --}}
<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-success">
        <i class="ri-save-line me-1"></i>{{ $submit }}
    </button>
    <a href="{{ route('dashboard.keuangan.index') }}" class="btn btn-secondary">
        <i class="ri-arrow-left-line me-1"></i>Kembali
    </a>
</div>
