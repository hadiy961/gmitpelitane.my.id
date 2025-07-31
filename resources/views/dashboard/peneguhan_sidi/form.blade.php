<div class="row">
    <!-- Pilihan User untuk Admin -->
    @if(isset($users))
    <div class="col-md-12 mb-3">
        <label for="user_id" class="form-label">Pilih User <span class="text-danger">*</span></label>
        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
            <option value="">-- Pilih User --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                        data-name="{{ $user->name }}"
                        data-phone="{{ $user->phone }}"
                        data-birth-date="{{ $user->birth_date ? $user->birth_date->format('Y-m-d') : '' }}"
                        data-birth-place="{{ $user->birth_place }}"
                        data-gender="{{ $user->gender }}"
                        {{ old('user_id', $item->user_id ?? '') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
        @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="text-muted">Pilih user yang akan didaftarkan untuk peneguhan sidi.</small>
    </div>
    @endif

    <div class="col-md-6 mb-3">
        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
            value="{{ old('nama_lengkap', $item->nama_lengkap ?? '') }}" readonly>
        @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror"
            value="{{ old('tempat_lahir', $item->tempat_lahir ?? '') }}" readonly>
        @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
            value="{{ old('tanggal_lahir', isset($item) && $item->tanggal_lahir ? $item->tanggal_lahir->format('Y-m-d') : '') }}" readonly>
        @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
        <select id="jenis_kelamin_display" class="form-select @error('jenis_kelamin') is-invalid @enderror" disabled style="background-color: #e9ecef;">
            <option value="">-- Pilih --</option>
            <option value="L" {{ old('jenis_kelamin', $item->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('jenis_kelamin', $item->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
        <input type="hidden" name="jenis_kelamin" id="jenis_kelamin" value="{{ old('jenis_kelamin', $item->jenis_kelamin ?? '') }}">
        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="nama_ayah" class="form-label">Nama Ayah</label>
        <input type="text" name="nama_ayah" class="form-control @error('nama_ayah') is-invalid @enderror"
            value="{{ old('nama_ayah', $item->nama_ayah ?? '') }}">
        @error('nama_ayah') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="nama_ibu" class="form-label">Nama Ibu</label>
        <input type="text" name="nama_ibu" class="form-control @error('nama_ibu') is-invalid @enderror"
            value="{{ old('nama_ibu', $item->nama_ibu ?? '') }}">
        @error('nama_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="no_hp" class="form-label">No. HP (Opsional)</label>
        <input type="text" name="no_hp" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
            value="{{ old('no_hp', $item->no_hp ?? '') }}" placeholder="contoh: 0812345678" readonly>
        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tempat_baptis" class="form-label">Tempat Baptis</label>
        <input type="text" name="tempat_baptis" class="form-control @error('tempat_baptis') is-invalid @enderror"
            value="{{ old('tempat_baptis', $item->tempat_baptis ?? '') }}">
        @error('tempat_baptis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tanggal_baptis" class="form-label">Tanggal Baptis</label>
        <input type="date" name="tanggal_baptis" class="form-control @error('tanggal_baptis') is-invalid @enderror"
            value="{{ old('tanggal_baptis', isset($item) && $item->tanggal_baptis ? $item->tanggal_baptis->format('Y-m-d') : '') }}">
        @error('tanggal_baptis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label for="dokumen_pdf" class="form-label">Unggah Dokumen PDF (jika ada)</label>
        <input type="file" name="dokumen_pdf" accept=".pdf" class="form-control @error('dokumen_pdf') is-invalid @enderror">
        @error('dokumen_pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror

        @if (!empty($item->dokumen_pdf_path ?? ''))
            <small class="d-block mt-1">
                <a href="{{ asset('storage/' . $item->dokumen_pdf_path) }}" target="_blank">Lihat Dokumen Sebelumnya</a>
            </small>
        @endif
    </div>
</div>

@if(isset($users))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('user_id');
    const namaLengkap = document.getElementById('nama_lengkap');
    const tempatLahir = document.getElementById('tempat_lahir');
    const tanggalLahir = document.getElementById('tanggal_lahir');
    const jenisKelamin = document.getElementById('jenis_kelamin'); // Hidden input
    const jenisKelaminDisplay = document.getElementById('jenis_kelamin_display'); // Display select
    const noHp = document.getElementById('no_hp');

    userSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];

        if (this.value) {
            // Isi form dengan data user
            namaLengkap.value = selectedOption.getAttribute('data-name') || '';
            tempatLahir.value = selectedOption.getAttribute('data-birth-place') || '';
            tanggalLahir.value = selectedOption.getAttribute('data-birth-date') || '';

            // Update both hidden input and display select
            const genderValue = selectedOption.getAttribute('data-gender') || '';
            jenisKelamin.value = genderValue;
            jenisKelaminDisplay.value = genderValue;

            noHp.value = selectedOption.getAttribute('data-phone') || '';
        } else {
            // Kosongkan form jika tidak ada user dipilih
            namaLengkap.value = '';
            tempatLahir.value = '';
            tanggalLahir.value = '';
            jenisKelamin.value = '';
            jenisKelaminDisplay.value = '';
            noHp.value = '';
        }
    });

    // Trigger change event untuk mengisi data saat halaman dimuat jika ada user yang sudah dipilih
    if (userSelect.value) {
        userSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endif
