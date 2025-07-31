<!-- User Selection for Admin -->
@if(auth()->user()->hasRole('admin') && isset($users))
<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="ti ti-user-check me-2"></i>Pilih Pendaftar</h5>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="user_id" class="form-label">Pilih User Pendaftar</label>
            <select name="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id', $item->user_id ?? '') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="text-muted">User yang dipilih akan menjadi penanggung jawab pendaftaran ini</small>
        </div>
    </div>
</div>
@endif

<!-- Informasi Mempelai Pria -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="ti ti-user me-2"></i>Informasi Mempelai Pria</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="nama_laki_laki" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_laki_laki" class="form-control @error('nama_laki_laki') is-invalid @enderror"
                        value="{{ old('nama_laki_laki', $item->nama_laki_laki ?? '') }}">
                    @error('nama_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="tempat_lahir_laki_laki" class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir_laki_laki" class="form-control @error('tempat_lahir_laki_laki') is-invalid @enderror"
                        value="{{ old('tempat_lahir_laki_laki', $item->tempat_lahir_laki_laki ?? '') }}">
                    @error('tempat_lahir_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="tanggal_lahir_laki_laki" class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir_laki_laki" class="form-control @error('tanggal_lahir_laki_laki') is-invalid @enderror"
                        value="{{ old('tanggal_lahir_laki_laki', isset($item) ? $item->tanggal_lahir_laki_laki->format('Y-m-d') : '') }}">
                    @error('tanggal_lahir_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="tempat_sidi_laki_laki" class="form-label">Tempat Sidi</label>
                    <input type="text" name="tempat_sidi_laki_laki" class="form-control @error('tempat_sidi_laki_laki') is-invalid @enderror"
                        value="{{ old('tempat_sidi_laki_laki', $item->tempat_sidi_laki_laki ?? '') }}">
                    @error('tempat_sidi_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="tanggal_sidi_laki_laki" class="form-label">Tanggal Sidi</label>
                    <input type="date" name="tanggal_sidi_laki_laki" class="form-control @error('tanggal_sidi_laki_laki') is-invalid @enderror"
                        value="{{ old('tanggal_sidi_laki_laki', isset($item) ? $item->tanggal_sidi_laki_laki->format('Y-m-d') : '') }}">
                    @error('tanggal_sidi_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <!-- Kontak Mempelai Pria -->
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="email_laki_laki" class="form-label">Email</label>
                    <input type="email" name="email_laki_laki" class="form-control @error('email_laki_laki') is-invalid @enderror"
                        value="{{ old('email_laki_laki', $item->email_laki_laki ?? '') }}" placeholder="contoh@email.com">
                    @error('email_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="no_hp_laki_laki" class="form-label">No HP</label>
                    <input type="text" name="no_hp_laki_laki" class="form-control @error('no_hp_laki_laki') is-invalid @enderror"
                        value="{{ old('no_hp_laki_laki', $item->no_hp_laki_laki ?? '') }}" placeholder="081234567890">
                    @error('no_hp_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Mempelai Wanita -->
<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="ti ti-user-heart me-2"></i>Informasi Mempelai Wanita</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="nama_perempuan" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_perempuan" class="form-control @error('nama_perempuan') is-invalid @enderror"
                        value="{{ old('nama_perempuan', $item->nama_perempuan ?? '') }}">
                    @error('nama_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="tempat_lahir_perempuan" class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir_perempuan" class="form-control @error('tempat_lahir_perempuan') is-invalid @enderror"
                        value="{{ old('tempat_lahir_perempuan', $item->tempat_lahir_perempuan ?? '') }}">
                    @error('tempat_lahir_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="tanggal_lahir_perempuan" class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir_perempuan" class="form-control @error('tanggal_lahir_perempuan') is-invalid @enderror"
                        value="{{ old('tanggal_lahir_perempuan', isset($item) ? $item->tanggal_lahir_perempuan->format('Y-m-d') : '') }}">
                    @error('tanggal_lahir_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="tempat_sidi_perempuan" class="form-label">Tempat Sidi</label>
                    <input type="text" name="tempat_sidi_perempuan" class="form-control @error('tempat_sidi_perempuan') is-invalid @enderror"
                        value="{{ old('tempat_sidi_perempuan', $item->tempat_sidi_perempuan ?? '') }}">
                    @error('tempat_sidi_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="tanggal_sidi_perempuan" class="form-label">Tanggal Sidi</label>
                    <input type="date" name="tanggal_sidi_perempuan" class="form-control @error('tanggal_sidi_perempuan') is-invalid @enderror"
                        value="{{ old('tanggal_sidi_perempuan', isset($item) ? $item->tanggal_sidi_perempuan->format('Y-m-d') : '') }}">
                    @error('tanggal_sidi_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <!-- Kontak Mempelai Wanita -->
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="email_perempuan" class="form-label">Email</label>
                    <input type="email" name="email_perempuan" class="form-control @error('email_perempuan') is-invalid @enderror"
                        value="{{ old('email_perempuan', $item->email_perempuan ?? '') }}" placeholder="contoh@email.com">
                    @error('email_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="no_hp_perempuan" class="form-label">No HP</label>
                    <input type="text" name="no_hp_perempuan" class="form-control @error('no_hp_perempuan') is-invalid @enderror"
                        value="{{ old('no_hp_perempuan', $item->no_hp_perempuan ?? '') }}" placeholder="081234567890">
                    @error('no_hp_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Lainnya -->
<div class="card mb-4 border-success">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="ti ti-calendar me-2"></i>📅 Jadwal & Tempat Pernikahan</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="tanggal_pernikahan" class="form-label">Tanggal Pernikahan</label>
                    <input type="date" name="tanggal_pernikahan" class="form-control @error('tanggal_pernikahan') is-invalid @enderror"
                        value="{{ old('tanggal_pernikahan', isset($item) ? $item->tanggal_pernikahan?->format('Y-m-d') : '') }}">
                    @error('tanggal_pernikahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="tempat_pernikahan" class="form-label">Tempat Pernikahan</label>
                    <input type="text" name="tempat_pernikahan" class="form-control @error('tempat_pernikahan') is-invalid @enderror"
                        value="{{ old('tempat_pernikahan', $item->tempat_pernikahan ?? '') }}">
                    @error('tempat_pernikahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $item->alamat ?? '') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Penanggung Jawab & Dokumen -->
<div class="card mb-4 border-warning">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="ti ti-user-shield me-2"></i>📞 Penanggung Jawab & Dokumen</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="nama_saksi" class="form-label">Nama Penanggung Jawab/Saksi</label>
                    <input type="text" name="nama_saksi" class="form-control @error('nama_saksi') is-invalid @enderror"
                        value="{{ old('nama_saksi', $item->nama_saksi ?? '') }}">
                    @error('nama_saksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="no_hp" class="form-label">No HP Penanggung Jawab</label>
                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                        value="{{ old('no_hp', $item->no_hp ?? (auth()->user()->phone ?? '')) }}" placeholder="081234567890">
                    @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Nomor handphone yang dapat dihubungi untuk koordinasi pernikahan</small>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="dokumen_pdf" class="form-label">Upload Dokumen Pendukung</label>
            <input type="file" name="dokumen_pdf" class="form-control @error('dokumen_pdf') is-invalid @enderror" accept="image/*,.pdf,.doc,.docx">
            @error('dokumen_pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="text-muted">Format yang diterima: JPG, PNG, PDF, DOC, DOCX. Maksimal 2MB.</small>
            @if(isset($item) && $item->dokumen_pdf_path)
                <div class="mt-2">
                    <small class="text-success">
                        <i class="ti ti-file-check"></i> File sudah terupload: 
                        <a href="{{ asset('storage/' . $item->dokumen_pdf_path) }}" target="_blank" class="text-decoration-none">
                            Lihat Dokumen
                        </a>
                    </small>
                </div>
            @endif
        </div>
    </div>
</div>
